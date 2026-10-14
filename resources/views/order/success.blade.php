@extends('layouts.app')

@section('title', 'Order Confirmed — StoreX')

@section('content')

<section class="storex-success">

    <div class="container">

        <div class="success-content">

            <div class="success-icon">

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>

            </div>

            <span class="section-label">ORDER CONFIRMED</span>

            <h1 class="success-title">
                Thank you for
                <br>
                <span>your order.</span>
            </h1>

            <p class="success-description">
                Your order has been placed successfully.
                We've sent a confirmation email with all the details.
            </p>


            <div class="success-info">

                <div class="success-info-item">
                    <span>Order Number</span>
                    <strong>#{{ $order->order_number }}</strong>
                </div>

                <div class="success-info-item">
                    <span>Estimated Delivery</span>
                    <strong>3-5 business days</strong>
                </div>

                <div class="success-info-item">
                    <span>Total Paid</span>
                    <strong>${{ number_format($order->total, 2) }}</strong>
                </div>

            </div>


            <div class="success-actions">

                <a href="{{ route('shop') }}" class="btn-storex">
                    Continue Shopping
                    <span>→</span>
                </a>

                <a href="{{ route('dashboard.orders') }}" class="success-secondary-link">
                    View My Orders
                </a>

            </div>

        </div>

    </div>

</section>

@endsection