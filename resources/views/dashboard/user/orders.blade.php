@extends('layouts.dashboard')

@section('title', 'My Orders — StoreX')

@section('content')

<div class="dashboard-page-header">

    <div>

        <span class="dashboard-page-label">
            ORDERS
        </span>

        <h1 class="dashboard-page-title">
            My <span>orders.</span>
        </h1>

        <p class="dashboard-page-description">
            Track, review and manage your StoreX purchases.
        </p>

    </div>

</div>


<div class="dashboard-orders">

    @forelse($orders as $order)

        <div class="dashboard-order-card">

            <div class="dashboard-order-header">

                <div>

                    <span class="dashboard-order-number">
                        #{{ $order->order_number }}
                    </span>

                    <span class="dashboard-order-date">
                        {{ $order->created_at->format('M d, Y') }}
                    </span>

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

                <span class="dashboard-status {{ $statusClass }}">
                    {{ ucfirst($order->status) }}
                </span>

            </div>


            <div class="dashboard-order-items">

                @foreach($order->items as $item)

                    <div class="dashboard-order-item">

                        <img
                            src="{{ asset($item->product_image) }}"
                            alt="{{ $item->product_name }}"
                        >

                        <div>

                            <strong>{{ $item->product_name }}</strong>

                            <small>Qty: {{ $item->quantity }}</small>

                        </div>

                        <span>${{ number_format($item->subtotal, 2) }}</span>

                    </div>

                @endforeach

            </div>


            <div class="dashboard-order-footer">

                <div>

                    <span class="dashboard-order-total-label">Total</span>

                    <strong class="dashboard-order-total">
                        ${{ number_format($order->total, 2) }}
                    </strong>

                </div>


                <div class="dashboard-order-actions">

                    <a href="{{ route('dashboard.order.detail', $order->id) }}" class="dashboard-order-btn">

                        View Details

                    </a>

                </div>

            </div>

        </div>

    @empty

        <div style="text-align: center; padding: 60px 20px;">

            <h3 style="color: #fff; margin-bottom: 10px;">No orders yet</h3>

            <p style="color: #64748b; margin-bottom: 25px;">
                You haven't placed any orders yet.
            </p>

            <a href="{{ route('shop') }}" class="btn-storex">
                Start Shopping →
            </a>

        </div>

    @endforelse

</div>

@endsection