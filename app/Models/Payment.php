<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'ticket_type_id',
        'ticket_id',
        'checkout_request_id',
        'merchant_request_id',
        'amount',
        'status',
        'result_code',
        'result_description',
        'mpesa_receipt_number',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    // Customer who initiated payment.
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Ticket type being purchased.
    public function ticketType()
    {
        return $this->belongsTo(TicketType::class);
    }
    
    // Generated ticket after successful payment.
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
    
    // Payment has been completed.
    public function isPaid(): bool
    {
        return $this->status == 'paid';
    }

    // Payment has failed.
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    //Payment is awaiting callback.
    public function isPending(): bool
    {
        return $this->status == 'pending';
    }
}