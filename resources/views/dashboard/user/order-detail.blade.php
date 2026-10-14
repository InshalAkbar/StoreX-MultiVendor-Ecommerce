@extends('layouts.dashboard')

@section('title', 'Order Details — StoreX')

@section('content')

<div class="dashboard-page-header">

    <div>

        <a href="{{ route('dashboard.orders') }}" class="dashboard-back-link">
            ← Back to Orders
        </a>

        <span class="dashboard-page-label">ORDER DETAILS</span>

        <h1 class="dashboard-page-title">
            #{{ $order->order_number }}
        </h1>

        <p class="dashboard-page-description">
            Placed on {{ $order->created_at->format('M d, Y') }} · {{ $order->items->count() }} items
        </p>

    </div>


    @php
        $statusClass = match($order->status) {
            'pending' => 'dashboard-status-pending',
            'processing' => 'dashboard-status-shipped',
            'shipped' => 'dashboard-status-shipped',
            'delivered' => 'dashboard-status-delivered',
            'cancelled' => 'dashboard-status-cancelled',
            default => 'dashboard-status-pending',
        };
    @endphp

    <span class="dashboard-status {{ $statusClass }} dashboard-status-lg">
        {{ ucfirst($order->status) }}
    </span>

</div>


<!-- TIMELINE -->

<div class="dashboard-block">

    <div class="dashboard-block-header">

        <div>

            <h2 class="dashboard-block-title">Order Tracking</h2>

            <p class="dashboard-block-subtitle">
                Current status: {{ ucfirst($order->status) }}
            </p>

        </div>

    </div>


    @php
        $steps = ['pending', 'processing', 'shipped', 'delivered'];
        $currentIndex = array_search($order->status, $steps);
        if ($currentIndex === false) $currentIndex = 0;
    @endphp


    <div class="dashboard-timeline">

        @foreach($steps as $index => $step)

            @php
                $isDone = $index < $currentIndex;
                $isActive = $index === $currentIndex;
            @endphp

            <div class="dashboard-timeline-step @if($isDone) dashboard-timeline-step-done @endif @if($isActive) dashboard-timeline-step-active @endif">

                <div class="dashboard-timeline-icon">
                    @if($isDone) ✓ @else {{ $index + 1 }} @endif
                </div>

                <div>
                    <strong>{{ ucfirst($step) }}</strong>
                    <small>{{ $isDone || $isActive ? $order->updated_at->format('M d, g:i A') : 'Pending' }}</small>
                </div>

            </div>

            @if($index < count($steps) - 1)
                <div class="dashboard-timeline-line @if($isDone) dashboard-timeline-line-done @endif"></div>
            @endif

        @endforeach

    </div>

</div>


<!-- ITEMS + SHIPPING -->

<div class="dashboard-row">

    <div class="dashboard-block dashboard-block-wide">

        <div class="dashboard-block-header">

            <div>

                <h2 class="dashboard-block-title">Items</h2>

            </div>

        </div>


        <div class="dashboard-order-detail-items">

            @foreach($order->items as $item)

                <div class="dashboard-order-detail-item">

                    <img src="{{ asset($item->product_image) }}" alt="{{ $item->product_name }}">

                    <div>
                        <strong>{{ $item->product_name }}</strong>
                        <small>Qty: {{ $item->quantity }}</small>
                    </div>

                    <span>${{ number_format($item->subtotal, 2) }}</span>

                </div>

            @endforeach

        </div>


        <div class="dashboard-order-totals">

            <div class="dashboard-order-totals-row">
                <span>Subtotal</span>
                <strong>${{ number_format($order->subtotal, 2) }}</strong>
            </div>

            <div class="dashboard-order-totals-row">
                <span>Shipping</span>
                <strong>{{ $order->shipping == 0 ? 'Free' : '$' . number_format($order->shipping, 2) }}</strong>
            </div>

            <div class="dashboard-order-totals-row">
                <span>Tax</span>
                <strong>${{ number_format($order->tax, 2) }}</strong>
            </div>

            <div class="dashboard-order-totals-row dashboard-order-totals-total">
                <span>Total</span>
                <strong>${{ number_format($order->total, 2) }}</strong>
            </div>

        </div>

    </div>


    <div class="dashboard-block dashboard-block-narrow">

        <div class="dashboard-block-header">

            <div>

                <h2 class="dashboard-block-title">Shipping Address</h2>

            </div>

        </div>


        <div class="dashboard-info-list">

            <div class="dashboard-info-item">
                <span>NAME</span>
                <strong>{{ $order->shipping_name }}</strong>
            </div>

            <div class="dashboard-info-item">
                <span>PHONE</span>
                <strong>{{ $order->shipping_phone }}</strong>
            </div>

            <div class="dashboard-info-item">
                <span>ADDRESS</span>
                <strong>{{ $order->shipping_address }}</strong>
            </div>

            <div class="dashboard-info-item">
                <span>CITY</span>
                <strong>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</strong>
            </div>

            <div class="dashboard-info-item">
                <span>COUNTRY</span>
                <strong>{{ $order->shipping_country }}</strong>
            </div>

        </div>

    </div>

</div>

@endsection