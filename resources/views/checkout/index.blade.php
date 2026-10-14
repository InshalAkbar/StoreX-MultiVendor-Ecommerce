@extends('layouts.app')

@section('title', 'Checkout — StoreX')

@section('content')

<section class="storex-checkout">

    <div class="container">

        <div class="checkout-header">

            <div>

                <span class="section-label">SECURE CHECKOUT</span>

                <h1 class="checkout-title">
                    Almost <span>there.</span>
                </h1>

                <p class="checkout-description">
                    Complete your order in just a few steps.
                </p>

            </div>


            <div class="checkout-steps">

                <div class="checkout-step checkout-step-done">
                    <span class="checkout-step-number">✓</span>
                    <span class="checkout-step-label">Cart</span>
                </div>

                <div class="checkout-step-line"></div>

                <div class="checkout-step checkout-step-active">
                    <span class="checkout-step-number">2</span>
                    <span class="checkout-step-label">Checkout</span>
                </div>

                <div class="checkout-step-line"></div>

                <div class="checkout-step">
                    <span class="checkout-step-number">3</span>
                    <span class="checkout-step-label">Complete</span>
                </div>

            </div>

        </div>


        @if(session('error'))
            <div style="margin-bottom: 20px; padding: 14px 18px; border-radius: 10px; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; font-size: 0.9rem;">
                ✕ {{ session('error') }}
            </div>
        @endif


        <div class="row g-5">

            <div class="col-lg-7">

                <form class="checkout-form" id="checkoutForm" method="POST" action="{{ route('checkout.store') }}">

                    @csrf


                    <div class="checkout-block">

                        <div class="checkout-block-header">

                            <span class="checkout-block-number">01</span>

                            <div>

                                <h2 class="checkout-block-title">
                                    Shipping Information
                                </h2>

                                <p class="checkout-block-subtitle">
                                    Where should we deliver your order?
                                </p>

                            </div>

                        </div>


                        <div class="row g-3">

                            <div class="col-md-6">

                                <div class="checkout-field">

                                    <label for="first_name">First Name</label>

                                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name', explode(' ', auth()->user()->name)[0] ?? '') }}" placeholder="John" required>

                                    @error('first_name')
                                        <small style="color: #fca5a5;">{{ $message }}</small>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="checkout-field">

                                    <label for="last_name">Last Name</label>

                                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', explode(' ', auth()->user()->name)[1] ?? '') }}" placeholder="Doe" required>

                                    @error('last_name')
                                        <small style="color: #fca5a5;">{{ $message }}</small>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="checkout-field">

                                    <label for="email">Email Address</label>

                                    <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" placeholder="john@example.com" required>

                                    @error('email')
                                        <small style="color: #fca5a5;">{{ $message }}</small>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="checkout-field">

                                    <label for="phone">Phone Number</label>

                                    <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="+1 (555) 000-0000" required>

                                    @error('phone')
                                        <small style="color: #fca5a5;">{{ $message }}</small>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-12">

                                <div class="checkout-field">

                                    <label for="address">Street Address</label>

                                    <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="123 Main Street, Apt 4B" required>

                                    @error('address')
                                        <small style="color: #fca5a5;">{{ $message }}</small>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-4">

                                <div class="checkout-field">

                                    <label for="city">City</label>

                                    <input type="text" id="city" name="city" value="{{ old('city') }}" placeholder="New York" required>

                                </div>

                            </div>


                            <div class="col-md-4">

                                <div class="checkout-field">

                                    <label for="state">State</label>

                                    <input type="text" id="state" name="state" value="{{ old('state') }}" placeholder="NY" required>

                                </div>

                            </div>


                            <div class="col-md-4">

                                <div class="checkout-field">

                                    <label for="zip">ZIP Code</label>

                                    <input type="text" id="zip" name="zip" value="{{ old('zip') }}" placeholder="10001" required>

                                </div>

                            </div>


                            <div class="col-12">

                                <div class="checkout-field">

                                    <label for="country">Country</label>

                                    <select id="country" name="country" required>

                                        <option value="">Select country</option>
                                        <option value="United States" {{ old('country') == 'United States' ? 'selected' : '' }}>United States</option>
                                        <option value="United Kingdom" {{ old('country') == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                        <option value="Canada" {{ old('country') == 'Canada' ? 'selected' : '' }}>Canada</option>
                                        <option value="Australia" {{ old('country') == 'Australia' ? 'selected' : '' }}>Australia</option>
                                        <option value="Pakistan" {{ old('country') == 'Pakistan' ? 'selected' : '' }}>Pakistan</option>
                                        <option value="India" {{ old('country') == 'India' ? 'selected' : '' }}>India</option>

                                    </select>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="checkout-block">

                        <div class="checkout-block-header">

                            <span class="checkout-block-number">02</span>

                            <div>

                                <h2 class="checkout-block-title">
                                    Payment Method
                                </h2>

                                <p class="checkout-block-subtitle">
                                    All transactions are secure and encrypted.
                                </p>

                            </div>

                        </div>


                        <div class="payment-methods">

                            <label class="payment-method payment-method-active">

                                <input type="radio" name="payment_method" value="card" checked>

                                <div class="payment-method-content">

                                    <div class="payment-method-icon">💳</div>

                                    <div class="payment-method-info">

                                        <strong>Credit / Debit Card</strong>
                                        <small>Visa, Mastercard, Amex</small>

                                    </div>

                                </div>

                                <span class="payment-method-check">✓</span>

                            </label>


                            <label class="payment-method">

                                <input type="radio" name="payment_method" value="paypal">

                                <div class="payment-method-content">

                                    <div class="payment-method-icon">🅿️</div>

                                    <div class="payment-method-info">

                                        <strong>PayPal</strong>
                                        <small>Pay with your PayPal account</small>

                                    </div>

                                </div>

                                <span class="payment-method-check">✓</span>

                            </label>


                            <label class="payment-method">

                                <input type="radio" name="payment_method" value="cod">

                                <div class="payment-method-content">

                                    <div class="payment-method-icon">💵</div>

                                    <div class="payment-method-info">

                                        <strong>Cash on Delivery</strong>
                                        <small>Pay when your order arrives</small>

                                    </div>

                                </div>

                                <span class="payment-method-check">✓</span>

                            </label>

                        </div>


                        <div class="card-fields" id="cardFields">

                            <div class="checkout-field">

                                <label for="cardNumber">Card Number</label>

                                <input type="text" id="cardNumber" placeholder="0000 0000 0000 0000" maxlength="19">

                            </div>


                            <div class="row g-3">

                                <div class="col-md-6">

                                    <div class="checkout-field">

                                        <label for="cardExpiry">Expiry Date</label>
                                        <input type="text" id="cardExpiry" placeholder="MM / YY" maxlength="7">

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="checkout-field">

                                        <label for="cardCvc">CVC</label>
                                        <input type="text" id="cardCvc" placeholder="123" maxlength="4">

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="checkout-block">

                        <div class="checkout-block-header">

                            <span class="checkout-block-number">03</span>

                            <div>

                                <h2 class="checkout-block-title">
                                    Order Notes
                                </h2>

                                <p class="checkout-block-subtitle">
                                    Optional — anything we should know?
                                </p>

                            </div>

                        </div>


                        <div class="checkout-field">

                            <textarea id="notes" name="notes" rows="4" placeholder="Special delivery instructions, gift message, etc."></textarea>

                        </div>

                    </div>

                </form>

            </div>


            <div class="col-lg-5">

                <div class="checkout-summary">

                    <h2 class="checkout-summary-title">
                        Order Summary
                    </h2>


                    <div class="checkout-summary-items">

                        @foreach($cartItems as $item)

                            @if($item->product)

                                <div class="checkout-summary-item">

                                    <div class="checkout-summary-image">

                                        <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}">

                                        <span class="checkout-summary-qty">{{ $item->quantity }}</span>

                                    </div>

                                    <div class="checkout-summary-info">

                                        <strong>{{ $item->product->name }}</strong>
                                        <small>{{ strtoupper($item->product->category->name ?? 'Product') }}</small>

                                    </div>

                                    <span class="checkout-summary-price">
                                        ${{ number_format($item->product->price * $item->quantity, 2) }}
                                    </span>

                                </div>

                            @endif

                        @endforeach

                    </div>


                    <div class="checkout-summary-rows">

                        <div class="checkout-summary-row">
                            <span>Subtotal</span>
                            <strong>${{ number_format($subtotal, 2) }}</strong>
                        </div>

                        <div class="checkout-summary-row">
                            <span>Shipping</span>
                            <strong class="checkout-free">Free</strong>
                        </div>

                        <div class="checkout-summary-row">
                            <span>Tax</span>
                            <strong>${{ number_format($tax, 2) }}</strong>
                        </div>

                    </div>


                    <div class="checkout-summary-total">

                        <span>Total</span>
                        <strong>${{ number_format($total, 2) }}</strong>

                    </div>


                    <button
                        type="submit"
                        form="checkoutForm"
                        class="checkout-place-order"
                        id="placeOrderBtn"
                    >
                        Place Order
                        <span>→</span>
                    </button>


                    <div class="checkout-trust">

                        <div class="checkout-trust-item">🔒 Secure SSL encryption</div>
                        <div class="checkout-trust-item">↩ 30-day returns</div>
                        <div class="checkout-trust-item">✉ Order confirmation email</div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection