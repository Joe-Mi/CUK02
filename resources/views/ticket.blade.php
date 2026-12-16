<x-layout>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/ticket.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
            integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush

    <div class="ticket-header">
        <div class="overlay">
            <h1 class="header-title">Ticket Registration</h1>
            <p class="header-subtitle">Secure your spot at the conference</p>
        </div>
    </div>
    <div id="ticket-result-section">
    </div>

    <div class="form-container">
        <!-- Progress Bar -->
        <div class="progress-bar">
            <div class="step active" id="step1-indicator">
                <div class="step-num">1</div>
                <div class="step-label">Personal Details</div>
            </div>
            <div class="step" id="step2-indicator">
                <div class="step-num">2</div>
                <div class="step-label">Ticket Type</div>
            </div>
            <div class="step" id="step3-indicator">
                <div class="step-num">3</div>
                <div class="step-label">Review</div>
            </div>
            <div class="step" id="step4-indicator">
                <div class="step-num">4</div>
                <div class="step-label">Payment</div>
            </div>
        </div>

        <form id="multi-stage-form" action="{{ url('/ticket/store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Phase 1: Personal Details & Address -->
            <div class="form-phase active" id="phase1">
                <h2><i class="fas "></i> Personal Details</h2>
                <div class="form-group row">
                    <div class="col">
                        <label for="name">First Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" required placeholder="e.g. Jane">
                    </div>
                    <div class="col">
                        <label for="surname">Surname <span class="required">*</span></label>
                        <input type="text" id="surname" name="surname" required placeholder="e.g. Doe">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="jane.doe@example.com">
                    </div>
                    <div class="col">
                        <label for="local_number">Phone Number <span class="required">*</span></label>
                        <div class="phone-input-group">
                            <select id="country_code" required>
                                <option value="+254">+254 (Kenya)</option>
                                <option value="+256">+256 (Uganda)</option>
                                <option value="+255">+255 (Tanzania)</option>
                                <option value="+250">+250 (Rwanda)</option>
                                <option value="+257">+257 (Burundi)</option>
                                <option value="+243">+243 (DRC)</option>
                                <option value="+251">+251 (Ethiopia)</option>
                                <option value="+211">+211 (South Sudan)</option>
                                <option value="+252">+252 (Somalia)</option>
                                <option value="+27">+27 (South Africa)</option>
                                <option value="+234">+234 (Nigeria)</option>
                                <option value="+233">+233 (Ghana)</option>
                                <option value="+20">+20 (Egypt)</option>
                                <option value="+1">+1 (US/Canada)</option>
                                <option value="+44">+44 (UK)</option>
                                <option value="+61">+61 (Australia)</option>
                                <option value="+91">+91 (India)</option>
                                <option value="+971">+971 (UAE)</option>
                            </select>
                            <input type="tel" id="local_number" required placeholder="700 000000">
                            <input type="hidden" id="number" name="number">
                        </div>
                    </div>
                </div>

                <h2 style="margin-top: 30px;"><i class="fas "></i> Address Information</h2>
                <div class="form-group">
                    <label for="country">Country <span class="required">*</span></label>
                    <select id="country" name="country" required>
                        <option value="">-- Select a Country --</option>

                        <option value="Kenya">Kenya</option>
                        <option value="Uganda">Uganda</option>
                        <option value="Tanzania">Tanzania</option>
                        <option value="Rwanda">Rwanda</option>
                        <option value="Burundi">Burundi</option>
                        <option value="Democratic Republic of Congo">Democratic Republic of Congo</option>
                        <option value="Ethiopia">Ethiopia</option>
                        <option value="South Sudan">South Sudan</option>
                        <option value="Somalia">Somalia</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="address">Full Physical Address <span class="required">*</span></label>
                    <textarea id="address" name="address" rows="3" required placeholder="Nairobi, Kenya"></textarea>
                </div>

                <div class="btn-group right">
                    <button type="button" class="btn btn-next" onclick="nextPhase(1)">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Phase 2: Ticket Type Selection -->
            <div class="form-phase" id="phase2">
                <h2><i class="fas fa-ticket-alt"></i> Select Ticket Type</h2>
                <div class="ticket-selection">
                    @if(isset($ticketTypes) && count($ticketTypes) > 0)
                        @foreach($ticketTypes as $type)
                            <label class="ticket-option">
                                <input type="radio" name="ticket_type_id" value="{{ $type->id }}" required {{ request('type') == $type->id ? 'checked' : '' }}>
                                <div class="ticket-card">
                                    <h3>{{ $type->type }}</h3>
                                    <div class="ticket-price">KES {{ number_format($type->price) }}</div>
                                </div>
                            </label>
                        @endforeach
                    @else
                        <label class="ticket-option">
                            <input type="radio" name="ticket_type_id" value="1" required>
                            <div class="ticket-card">
                                <h3>Un-available</h3>
                                <div class="ticket-price">KES 0</div>
                            </div>
                        </label>
                    @endif
                </div>
                <div class="btn-group space-between">
                    <button type="button" class="btn btn-prev" onclick="prevPhase(2)"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button type="button" class="btn btn-next" onclick="nextPhase(2)">Next <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Phase 3: Review & Verify Information -->
            <div class="form-phase" id="phase3">
                <h2><i class="fas fa-check-double"></i> Verify Your Information </h2>
                <p style="color: var(--text-muted); margin-top: -15px; margin-bottom: 25px;">Please review the details below before proceeding to payment.</p>
                
                <div class="review-section">
                    <div class="review-group">
                        <h3><i class="fas fa-user-circle"></i> Personal Details</h3>
                        <div class="review-item">
                            <p><strong>First Name</strong> <span id="review-name"></span></p>
                            <p><strong>Surname</strong> <span id="review-surname"></span></p>
                        </div>
                        <div class="review-item">
                            <p><strong>Email</strong> <span id="review-email"></span></p>
                            <p><strong>Phone Number</strong> <span id="review-number"></span></p>
                        </div>
                    </div>

                    <div class="review-group">
                        <h3><i class="fas fa-map-marker-alt"></i> Address Information</h3>
                        <div class="review-item">
                            <p><strong>Country</strong> <span id="review-country"></span></p>
                            <p><strong>Physical Address</strong> <span id="review-address"></span></p>
                        </div>
                    </div>

                    <div class="review-group">
                        <h3><i class="fas fa-ticket-alt"></i> Ticket Selection</h3>
                        <div class="review-item">
                            <p><strong>Ticket Type</strong> <span id="review-ticket-type"></span></p>
                            <p><strong>Price</strong> <span id="review-ticket-price"></span></p>
                        </div>
                    </div>
                </div>

                <div class="btn-group space-between">
                    <button type="button" class="btn btn-prev" onclick="prevPhase(3)"><i class="fas fa-arrow-left"></i>
                        Previous</button>
                    <button type="button" class="btn btn-next" onclick="nextPhase(3)">Proceed to Payment <i
                            class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Phase 4: M-Pesa Payment + Ticket -->
            <div class="form-phase" id="phase4">

                {{-- State: ready --}}
                <div class="pay-state" id="state-ready">
                    <h2><i class="fas fa-mobile-alt"></i> Pay with M-PESA</h2>
                    <p>An M-PESA prompt will be sent to <strong id="pay-phone"></strong>.</p>
                    <p>Amount: <strong id="pay-amount"></strong></p>

                    <div class="btn-group space-between">
                        <button type="button" class="btn btn-prev" onclick="prevPhase(4)">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="btn btn-submit" id="pay-btn">
                            <i class="fas fa-paper-plane"></i> Send M-PESA Prompt
                        </button>
                    </div>
                </div>

                {{-- State: waiting --}}
                <div class="pay-state" id="state-waiting" style="display:none; text-align:center;">
                    <div class="spinner"></div>
                    <h2>Waiting for payment…</h2>
                    <p>Check your phone and enter your M-PESA PIN.<br>Please don't close or refresh this page.</p>
                </div>

                {{-- State: failed --}}
                <div class="pay-state" id="state-failed" style="display:none; text-align:center;">
                    <h2><i class="fas fa-times-circle"></i> Payment not completed</h2>
                    <p id="failed-message"></p>
                    <button type="button" class="btn btn-submit" id="retry-btn">Try again</button>
                </div>

                {{-- State: success --}}
                <div class="pay-state" id="state-success" style="display:none;">
                    <h2><i class="fas fa-check-circle"></i> Payment received. Here's your ticket!</h2>
                    <iframe id="ticket-frame" style="width:100%; height:600px; border:0;"></iframe>
                    <div class="btn-group right">
                        <a class="btn btn-submit" id="download-link" href="#">
                            <i class="fas fa-download"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>


    <script>
        const STATUS_URL = "{{ url('/ticket/payment-status') }}";
        const form = document.getElementById('multi-stage-form');
        let pollTimer = null;

        function validatePhase(phaseNum) {
            const phase = document.getElementById('phase' + phaseNum);
            const inputs = phase.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (input.type === 'radio') {
                    const radioGroup = phase.querySelectorAll(`input[name="${input.name}"]`);
                    let isChecked = Array.from(radioGroup).some(radio => radio.checked);
                    if (!isChecked) {
                        isValid = false;
                        // Add some highlight to the group
                        phase.querySelector('.ticket-selection').classList.add('error-shake');
                        setTimeout(() => phase.querySelector('.ticket-selection').classList.remove('error-shake'), 500);
                    }
                } else if (!input.value.trim()) {
                    input.classList.add('error');
                    isValid = false;
                } else {
                    input.classList.remove('error');

                    if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
                        input.classList.add('error');
                        isValid = false;
                    }
                }
            });

            return isValid;
        }

        // Add event listeners to remove error class on input
        document.querySelectorAll('input, select, textarea').forEach(element => {
            element.addEventListener('input', function () {
                this.classList.remove('error');
            });
        });

        // ---------- Phone number handling ----------
        // Returns digits only, e.g. "254700000000"
        function buildPhone() {
            const code = document.getElementById('country_code').value.replace(/\D/g, '');
            let local = document.getElementById('local_number').value.replace(/\D/g, '');
            if (local.startsWith(code)) local = local.slice(code.length); // user typed 2547...
            local = local.replace(/^0+/, '');                              // strip leading 0
            return code + local;
        }

        function updateHiddenNumber() {
            const hiddenNumber = document.getElementById('number');
            if (hiddenNumber) hiddenNumber.value = buildPhone();
        }

        const localNumberInput = document.getElementById('local_number');
        if (localNumberInput) {
            localNumberInput.addEventListener('input', updateHiddenNumber);
            document.getElementById('country_code').addEventListener('change', updateHiddenNumber);
        }

        // ---------- Phase navigation ----------
        function nextPhase(currentPhase) {
            if (currentPhase === 1) {
                updateHiddenNumber();
            }
            if (!validatePhase(currentPhase)) return;

            // Populate review section when moving to phase 3
            if (currentPhase === 2) {
                document.getElementById('review-name').textContent = document.getElementById('name').value;
                document.getElementById('review-surname').textContent = document.getElementById('surname').value;
                document.getElementById('review-email').textContent = document.getElementById('email').value;
                document.getElementById('review-number').textContent = '+' + buildPhone();
                document.getElementById('review-country').textContent = document.getElementById('country').value;
                document.getElementById('review-address').textContent = document.getElementById('address').value || 'Not provided';

                const selectedTicket = document.querySelector('input[name="ticket_type_id"]:checked');
                const ticketText = selectedTicket ? selectedTicket.closest('.ticket-option').querySelector('h3').textContent : '';
                const ticketPrice = selectedTicket ? selectedTicket.closest('.ticket-option').querySelector('.ticket-price').textContent : '';

                document.getElementById('review-ticket-type').textContent = ticketText;
                document.getElementById('review-ticket-price').textContent = ticketPrice;
            }

            document.getElementById('phase' + currentPhase).classList.remove('active');
            document.getElementById('step' + currentPhase + '-indicator').classList.remove('active');
            document.getElementById('step' + currentPhase + '-indicator').classList.add('completed');

            const next = currentPhase + 1;
            document.getElementById('phase' + next).classList.add('active');
            document.getElementById('step' + next + '-indicator').classList.add('active');

            // Entering the payment phase
            if (next === 4) {
                preparePaymentPhase();
            }
        }

        function prevPhase(currentPhase) {
            clearInterval(pollTimer);

            document.getElementById('phase' + currentPhase).classList.remove('active');
            document.getElementById('step' + currentPhase + '-indicator').classList.remove('active');

            const prev = currentPhase - 1;
            document.getElementById('phase' + prev).classList.add('active');
            document.getElementById('step' + prev + '-indicator').classList.remove('completed');
            document.getElementById('step' + prev + '-indicator').classList.add('active');
        }

        // ---------- M-Pesa payment (phase 4) ----------
        function showState(name, message = '') {
            document.querySelectorAll('#phase4 .pay-state').forEach(el => el.style.display = 'none');
            document.getElementById('state-' + name).style.display = 'block';
            if (name === 'failed') {
                document.getElementById('failed-message').textContent = message;
            }
        }

        function preparePaymentPhase() {
            updateHiddenNumber();
            document.getElementById('pay-phone').textContent = '+' + buildPhone();

            const selected = document.querySelector('input[name="ticket_type_id"]:checked');
            if (selected) {
                document.getElementById('pay-amount').textContent =
                    selected.closest('.ticket-option').querySelector('.ticket-price').textContent;
            }

            const payBtn = document.getElementById('pay-btn');
            payBtn.disabled = false;
            showState('ready');
        }

        function showTicket(data) {
            document.getElementById('ticket-frame').src = data.ticket_url;
            document.getElementById('download-link').href = data.download_url;
            document.getElementById('step4-indicator').classList.add('completed');
            showState('success');
        }

        function pollStatus(checkoutRequestId) {
            const startedAt = Date.now();
            let inFlight = false;
            clearInterval(pollTimer);

            pollTimer = setInterval(async () => {
                if (inFlight) return;
                inFlight = true;

                try {
                    const res = await fetch(`${STATUS_URL}/${checkoutRequestId}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    if (data.status === 'paid' && data.ticket_url) {
                        clearInterval(pollTimer);
                        showTicket(data);
                        return;
                    }
                    if (data.status === 'failed') {
                        clearInterval(pollTimer);
                        showState('failed', data.message || 'The payment was cancelled or failed.');
                        return;
                    }
                } catch (e) {
                    // network blip: keep polling
                } finally {
                    inFlight = false;
                }

                if (Date.now() - startedAt > 120000) { // 2 min timeout
                    clearInterval(pollTimer);
                    showState('failed', 'We did not receive a payment confirmation. If money was deducted, please contact support with your M-PESA message.');
                }
            }, 3000);
        }

        async function startPayment() {
            const payBtn = document.getElementById('pay-btn');
            payBtn.disabled = true;
            updateHiddenNumber();
            showState('waiting');

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form), // includes the @csrf token
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                let data = {};
                try { data = await res.json(); } catch (_) { /* non-JSON response */ }

                if (res.status === 422 && data.errors) {
                    const msgs = Object.values(data.errors).flat().join(' ');
                    throw new Error('Please check your details: ' + msgs);
                }
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Could not start the payment.');
                }

                pollStatus(data.checkout_request_id);

            } catch (err) {
                console.error(err);
                showState('failed', err.message || 'A network error occurred.');
            } finally {
                payBtn.disabled = false;
            }
        }

        document.getElementById('pay-btn').addEventListener('click', startPayment);
        document.getElementById('retry-btn').addEventListener('click', preparePaymentPhase);

        // The form is submitted via fetch (startPayment), so block the native submit
        // (e.g. pressing Enter inside an input).
        form.addEventListener('submit', function (e) {
            e.preventDefault();
        });
    </script>
</x-layout>