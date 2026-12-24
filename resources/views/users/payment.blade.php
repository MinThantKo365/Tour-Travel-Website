@extends('users.layout')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header text-white text-center" style="background: #14213D">
                        <h4 class="mb-0">Secure Payment</h4>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="mb-3">
                            <p class="fw-semibold">Booking ID: #{{ $booking->id }}</p>
                            <p class="fw-semibold">
                                Total Amount:
                                <span id="price-mmk">{{ number_format($booking->total_price, 0) }} MMK</span> |
                                <span id="price-usd">{{ number_format($booking->total_price * 0.00047615209, 2) }}
                                    USD</span> |
                                <span id="price-eur">{{ number_format($booking->total_price * 0.00041144392, 0) }}
                                    EUR</span>
                            </p>
                        </div>
                        <form id="payment-form" action="{{ route('payment_process', $booking->id) }}" method="POST">
                            @csrf

                            <!-- Currency -->
                            <div class="mb-3">
                                <label for="currency" class="form-label">Currency</label>
                                <select name="currency" id="currency" class="form-select">
                                    <option value="mmk" selected>MMK</option>
                                    <option value="usd">USD</option>
                                    <option value="eur">EUR</option>
                                </select>
                            </div>

                            <!-- Card Element -->
                            <div class="mb-3">
                                <label class="form-label">Card Details</label>
                                <div id="card-element" class="form-control p-2"></div>
                                <div id="card-errors" class="text-danger mt-2"></div>
                            </div>

                            <!-- Pay Button -->
                            <button id="payBtn" class="btn btn-primary w-100 py-2">
                                Pay {{ number_format($booking->total_price, 0) }} MMK
                            </button>
                        </form>
                    </div>
                    <div class="card-footer text-muted text-center small">
                        Secure payment powered by Stripe
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://js.stripe.com/v3/"></script>

    <script>
        const currencySelect = document.getElementById('currency');
        const payBtn = document.getElementById('payBtn');

        const priceMMK = {{ $booking->total_price }};
        const priceUSD = (priceMMK * 0.00047615209).toFixed(2); // approximate conversion
        const priceEUR = (priceMMK * 0.00041144392).toFixed(2);

        currencySelect.addEventListener('change', function() {
            const selected = this.value;
            let display = '';

            if (selected === 'usd') display = `$${priceUSD} USD`;
            else if (selected === 'eur') display = `${priceEUR} EUR`;
            else display = `${priceMMK.toLocaleString()} MMK`;

            payBtn.textContent = `Pay ${display}`;
        });

        const stripe = Stripe('{{ env('STRIPE_KEY') }}');
        const elements = stripe.elements();
        const card = elements.create('card', {
            style: {
                base: {
                    fontSize: '16px',
                    color: '#32325d',
                    '::placeholder': {
                        color: '#a0aec0'
                    },
                },
                invalid: {
                    color: '#fa755a'
                }
            }
        });
        card.mount('#card-element');

        card.on('change', function(event) {
            const displayError = document.getElementById('card-errors');
            displayError.textContent = event.error ? event.error.message : '';
        });

        const form = document.getElementById('payment-form');
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const {
                token,
                error
            } = await stripe.createToken(card);

            if (error) {
                document.getElementById('card-errors').textContent = error.message;
            } else {
                const hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                form.appendChild(hiddenInput);

                form.submit();
            }
        });
    </script>
@endsection
