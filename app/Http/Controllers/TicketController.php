<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\Customer;
use App\Models\TicketType;
use App\Models\Payment;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; 

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $event = Event::where('status', 'active')
            ->with('ticketTypes')
            ->first();

        // Ensure we pass an iterable (collection) to the view even when there's
        // no active event to avoid foreach() null errors in the Blade template.
        $ticketTypes = $event?->ticketTypes ?? collect();
        $ticketsSold = Ticket::whereIn('ticket_type_id', $event->ticketTypes->pluck('id'))->count();

        // remaining capacity
        $remainingCapacity = max(0, $event->capacity - $ticketsSold);
        $atCapacity = false;

        if($remainingCapacity == 0){
            $atCapacity = true;
        }

        return view('registration', compact('ticketTypes', 'atCapacity'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $event = Event::where('status', 'active')
            ->with('ticketTypes')
            ->first();

        $ticketsSold = Ticket::whereIn('ticket_type_id', $event->ticketTypes->pluck('id'))->count();

        // remaining capacity
        $remainingCapacity = max(0, $event->capacity - $ticketsSold);
        $atCapacity = false;

        // Provide an empty collection if no event is active to keep views safe.
        $ticketTypes = $event?->ticketTypes ?? collect();

        return view('ticket', compact('ticketTypes'));
    }


    private function accessToken()
    {
        $consumerKey = config('services.mpesa.consumer_key');
        $consumerSecret = config('services.mpesa.consumer_secret');

        try {

            return Cache::remember('mpesa_access_token', 3500, function () use ($consumerKey, $consumerSecret) {

                $response = Http::withOptions([
                        'verify' => storage_path('certs/cacert.pem'),
                    ])
                    ->withBasicAuth($consumerKey, $consumerSecret)
                    ->get('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');

                if (!$response->successful()) {
                    throw new \Exception(
                        'Failed to obtain M-Pesa access token: ' .
                        $response->body()
                    );
                }

                $data = $response->json();

                if (!isset($data['access_token'])) {
                    throw new \Exception('Access token missing from response');
                }

                return $data['access_token'];
            });

        } catch (\Exception $e) {

            Log::error('Acces Token Error', [
                'message' => $e->getMessage(),
                'response' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    private function formatPhoneNumber(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        } elseif (str_starts_with($phone, '7') || str_starts_with($phone, '1')) {
            $phone = '254' . $phone;
        }

        return $phone;
    }


    public function stkPush(string $phoneNumber, int $amount)
    {
        try {

            $phoneNumber = $this->formatPhoneNumber($phoneNumber);

            $timestamp = now()->format('YmdHis');

            $password = base64_encode(
                config('services.mpesa.shortcode') .
                config('services.mpesa.passkey') .
                $timestamp
            );

            $token = $this->accessToken();

            Log::info('MPESA TOKEN', [
                'token_exists' => !empty($token),
                'token_length' => strlen($token),
            ]);

            Log::info('STK DEBUG', [
                'shortcode' => config('services.mpesa.shortcode'),
                'callback_url' => config('services.mpesa.callback_url'),
                'phone' => $phoneNumber,
                'password_length' => strlen($password),
                'token_length' => strlen($token),
            ]);

            $response = Http::withOptions([
                'verify' => storage_path('certs/cacert.pem'),
            ])
            ->withToken($token)
            ->post('https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest', [
                'Password' => $password,
                'BusinessShortCode' => config('services.mpesa.shortcode'),
                'Timestamp' => $timestamp,
                'Amount' => '1',
                'PartyA' => '254115086568',
                'PartyB' => config('services.mpesa.shortcode'),
                'TransactionType' => 'CustomerPayBillOnline',
                'PhoneNumber' => '254115086568',
                'AccountReference' => 'Ticket Purchase',
                'TransactionDesc' => 'Event Ticket Purchase',
                'CallBackURL' => config('services.mpesa.callback_url')
            ]);

            if (!$response->successful()) {

                Log::error('STK Push Failed', [
                    'response' => $response->body()
                ]);

                throw new \Exception('Failed to initiate STK Push');
            }

            return $response->json();

        } catch (\Exception $e) {

            Log::error('STK General Error', [
                'message' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'surname'        => 'required|string|max:255',
            'email'          => 'required|email|max:255',
            'number'         => 'required|string',
            'address'        => 'required|string',
            'ticket_type_id' => 'required|integer|exists:ticket_types,id',
        ]);

        try {
            $ticketType = TicketType::findOrFail($validated['ticket_type_id']);
            $amount = (int) $ticketType->price;   // never trust the client for price

            $customer = Customer::create(collect($validated)->except('ticket_type_id')->all());

            $response = $this->stkPush($customer->number, $amount);

            if (($response['ResponseCode'] ?? null) !== '0') {
                return response()->json([
                    'success' => false,
                    'message' => $response['ResponseDescription'] ?? 'Failed to initiate payment',
                ], 400);
            }

            Payment::create([
                'customer_id'         => $customer->id,
                'ticket_type_id'      => $ticketType->id,
                'checkout_request_id' => $response['CheckoutRequestID'],
                'merchant_request_id' => $response['MerchantRequestID'],
                'amount'              => $amount,
                'status'              => 'pending',
            ]);

            return response()->json([
                'success'             => true,
                'message'             => 'STK Push sent successfully',
                'checkout_request_id' => $response['CheckoutRequestID'],
            ]);

        } catch (\Exception $e) {
            Log::error('Ticket Purchase Error', ['message' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to process request',
            ], 500);
        }
    }

    public function callback(Request $request)
    {
        Log::info('M-Pesa Callback Received', $request->all());

        $callback          = $request->input('Body.stkCallback', []);
        $checkoutRequestID = $callback['CheckoutRequestID'] ?? null;
        $resultCode        = $callback['ResultCode'] ?? null;
        $resultDesc        = $callback['ResultDesc'] ?? null;

        if ($checkoutRequestID !== null) {
            DB::transaction(function () use ($checkoutRequestID, $resultCode, $resultDesc, $callback) {

                $payment = Payment::where('checkout_request_id', $checkoutRequestID)
                    ->lockForUpdate()
                    ->first();

                // Unknown payment, or already processed (Safaricom may retry)
                if (!$payment || $payment->status !== 'pending') {
                    return;
                }

                if ((int) $resultCode === 0) {
                    $receipt = collect($callback['CallbackMetadata']['Item'] ?? [])
                        ->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;

                    $ticket = Ticket::create([
                        'customer_id'    => $payment->customer_id,
                        'ticket_type_id' => $payment->ticket_type_id,
                    ]);

                    $payment->update([
                        'status'               => 'paid',
                        'ticket_id'            => $ticket->id,
                        'result_code'          => $resultCode,
                        'result_description'   => $resultDesc,
                        'mpesa_receipt_number' => $receipt,
                        'paid_at'              => now(),
                    ]);
                } else {
                    $payment->update([
                        'status'             => 'failed',
                        'result_code'        => $resultCode,
                        'result_description' => $resultDesc,
                    ]);
                }
            });
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    public function paymentStatus(string $checkoutRequestId)
    {
        $payment = Payment::where('checkout_request_id', $checkoutRequestId)->firstOrFail();

        $paid = $payment->status === 'paid' && $payment->ticket_id;

        return response()->json([
            'status'       => $payment->status,   // pending | paid | failed
            'message'      => $payment->result_description,
            'ticket_url'   => $paid ? url('/ticket/' . $payment->ticket_id) : null,
            'download_url' => $paid ? url('/ticket/' . $payment->ticket_id) . '?download=1' : null,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Ticket $ticket)
    {
        $event = Event::where('status', 'active')
            ->with('ticketTypes')
            ->first();

        $ticketTypes = $event?->ticketTypes ?? collect();

        //get the details of a ticket.
        $customerTicket = Ticket::where('id', $ticket->id)
            ->with('ticketType', 'customer')->first();

        $qrUrl = url('/ticket/' . $ticket->id);
        $qrCodeApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&margin=1&format=svg&data=' . urlencode($qrUrl);
        $qrCodeImage = '';

        try {
            $svgContent = file_get_contents($qrCodeApiUrl);
            $qrCodeImage = 'data:image/svg+xml;base64,' . base64_encode($svgContent);
        } catch (\Exception $e) {
            // Silently fail if API is unreachable
        }

        // Handle PDF download if requested
        if ($request->has('download')) {
            $pdf = Pdf::loadView('ticket_pdf', compact('ticketTypes', 'customerTicket', 'qrCodeImage'));
            return $pdf->download('ticket_#' . $ticket->id . '.pdf');
        }

        return view('ticket_pdf', compact('ticketTypes', 'customerTicket', 'qrCodeImage'));
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}
