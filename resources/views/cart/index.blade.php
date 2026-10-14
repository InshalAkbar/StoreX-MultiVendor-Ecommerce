@extends('layouts.app')

@section('title', 'Cart — StoreX')

@section('content')

<section class="storex-cart">

    <div class="container">

        <div class="cart-header">

            <div>

                <span class="section-label">YOUR BAG</span>

                <h1 class="cart-title">
                    Shopping <span>cart.</span>
                </h1>

                <p class="cart-description">
                    Review your selected items before checkout.
                </p>

            </div>

            <a href="{{ route('shop') }}" class="cart-continue-link">
                ← Continue Shopping
            </a>

        </div>


        @if($cartItems->isEmpty())

            <div class="cart-empty">

                <div class="cart-empty-icon">🛒</div>

                <h2>Your cart is empty</h2>

                <p>Looks like you haven't added anything yet.</p>

                <a href="{{ route('shop') }}" class="btn-storex">
                    Start Shopping
                    <span>→</span>
                </a>

            </div>

        @else

            <div class="row g-5">

                <div class="col-lg-8">

                    <div class="cart-items">

                        @foreach($cartItems as $item)

                            @if($item->product)

                                <div class="cart-item" data-cart-id="{{ $item->id }}">

                                    <div class="cart-item-image">

                                        <img
                                            src="{{ asset($item->product->image) }}"
                                            alt="{{ $item->product->name }}"
                                        >

                                    </div>

                                    <div class="cart-item-info">

                                        <span class="cart-item-category">
                                            {{ strtoupper($item->product->category->name ?? 'Product') }}
                                        </span>

                                        <h3>{{ $item->product->name }}</h3>

                                        <p class="cart-item-vendor">
                                            Sold by {{ $item->product->vendor->store_name ?? 'StoreX' }}
                                        </p>

                                        <div class="cart-item-controls">

                                            <div class="cart-quantity">

                                                <button
                                                    type="button"
                                                    class="cart-qty-minus"
                                                    data-cart-id="{{ $item->id }}"
                                                >
                                                    −
                                                </button>

                                                <span
                                                    class="cart-qty-value"
                                                    data-cart-id="{{ $item->id }}"
                                                >
                                                    {{ $item->quantity }}
                                                </span>

                                                <button
                                                    type="button"
                                                    class="cart-qty-plus"
                                                    data-cart-id="{{ $item->id }}"
                                                >
                                                    +
                                                </button>

                                            </div>

                                            <button
                                                type="button"
                                                class="cart-item-remove"
                                                data-cart-id="{{ $item->id }}"
                                            >
                                                Remove
                                            </button>

                                        </div>

                                    </div>

                                    <div class="cart-item-price">

                                        <strong>
                                            ${{ number_format($item->product->price * $item->quantity, 2) }}
                                        </strong>

                                    </div>

                                </div>

                            @endif

                        @endforeach

                    </div>

                </div>


                <div class="col-lg-4">

                    <div class="cart-summary">

                        <h2 class="cart-summary-title">
                            Order Summary
                        </h2>


                        <div class="cart-summary-rows">

                            <div class="cart-summary-row">

                                <span>Subtotal ({{ $cartItems->sum('quantity') }} items)</span>

                                <strong id="cart-subtotal">
                                    ${{ number_format($subtotal, 2) }}
                                </strong>

                            </div>

                            <div class="cart-summary-row">

                                <span>Shipping</span>

                                <strong>Free</strong>

                            </div>

                            <div class="cart-summary-row">

                                <span>Tax</span>

                                <strong id="cart-tax">
                                    ${{ number_format($tax, 2) }}
                                </strong>

                            </div>

                        </div>


                        <div class="cart-summary-total">

                            <span>Total</span>

                            <strong id="cart-total">
                                ${{ number_format($total, 2) }}
                            </strong>

                        </div>


                        <a href="{{ route('checkout') }}" class="cart-checkout-btn">

                            Proceed to Checkout
                            <span>→</span>

                        </a>


                        <div class="cart-coupon">

                            <input type="text" placeholder="Coupon code">

                            <button type="button">Apply</button>

                        </div>


                        <div class="cart-trust">

                            <div class="cart-trust-item">🔒 Secure checkout</div>
                            <div class="cart-trust-item">↩ 30-day returns</div>

                        </div>

                    </div>

                </div>

            </div>

        @endif

    </div>

</section>

@endsection