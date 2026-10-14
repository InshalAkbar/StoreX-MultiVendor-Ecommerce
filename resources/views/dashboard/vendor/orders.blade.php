@extends('layouts.vendor')

@section('title', 'Orders — StoreX')

@section('content')

<div class="dashboard-page-header">

    <div>

        <span class="dashboard-page-label">ORDERS</span>

        <h1 class="dashboard-page-title">
            Manage <span>orders.</span>
        </h1>

        <p class="dashboard-page-description">
            Track and fulfill customer orders for your products.
        </p>

    </div>

</div>


<!-- STATS -->

<div class="dashboard-stats">

    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-purple">⌛</div>

        <div class="dashboard-stat-info">
            <span>Total Orders</span>
            <strong>{{ $orderItems->count() }}</strong>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-teal">✓</div>

        <div class="dashboard-stat-info">
            <span>Completed</span>
            <strong>{{ $orderItems->filter(fn($i) => $i->order && $i->order->status === 'delivered')->count() }}</strong>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-amber">⚡</div>

        <div class="dashboard-stat-info">
            <span>Pending</span>
            <strong>{{ $orderItems->filter(fn($i) => $i->order && $i->order->status === 'pending')->count() }}</strong>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-pink">$</div>

        <div class="dashboard-stat-info">
            <span>Total Revenue</span>
            <strong>${{ number_format($orderItems->sum('subtotal'), 2) }}</strong>
        </div>

    </div>

</div>


<!-- ORDERS TABLE -->

<div class="dashboard-block">

    <div class="dashboard-table-wrap">

        <table class="dashboard-table">

            <thead>

                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>

            </thead>


            <tbody>

                @forelse($orderItems as $item)

                    @php
                        $orderStatus = $item->order->status ?? 'pending';

                        $statusColor = match($orderStatus) {
                            'pending' => '#fcd34d',
                            'processing' => '#93c5fd',
                            'shipped' => '#a78bfa',
                            'delivered' => '#5eead4',
                            'cancelled' => '#fca5a5',
                            default => '#94a3b8',
                        };
                    @endphp

                    <tr id="vendor-order-row-{{ $item->id }}">

                        <td>
                            <strong>#{{ $item->order->order_number ?? 'N/A' }}</strong>
                        </td>

                        <td>

                            <div class="vendor-customer-cell">

                                <div class="vendor-customer-avatar">
                                    {{ strtoupper(substr($item->order->user->name ?? 'XX', 0, 2)) }}
                                </div>

                                <div>
                                    <strong>{{ $item->order->user->name ?? 'Customer' }}</strong>
                                    <small>{{ $item->order->user->email ?? '' }}</small>
                                </div>

                            </div>

                        </td>

                        <td>{{ $item->product_name }}</td>

                        <td>{{ $item->quantity }}</td>

                        <td><strong>${{ number_format($item->subtotal, 2) }}</strong></td>

                        <td>

                            {{-- VENDOR ORDER STATUS DROPDOWN --}}
                            @if($item->order)

                                <select
                                    class="admin-order-status-select vendor-order-status-select"
                                    data-order-id="{{ $item->order->id }}"
                                    data-order-url="{{ route('vendor.orders.status', $item->order->id) }}"
                                    style="
                                        padding: 6px 10px;
                                        border-radius: 8px;
                                        border: 1px solid rgba(255,255,255,0.12);
                                        background: #0f172a;
                                        color: {{ $statusColor }};
                                        font-size: 0.8rem;
                                        font-weight: 700;
                                        cursor: pointer;
                                        outline: none;
                                    "
                                >
                                    <option value="pending" @if($orderStatus === 'pending') selected @endif>Pending</option>
                                    <option value="processing" @if($orderStatus === 'processing') selected @endif>Processing</option>
                                    <option value="shipped" @if($orderStatus === 'shipped') selected @endif>Shipped</option>
                                    <option value="delivered" @if($orderStatus === 'delivered') selected @endif>Delivered</option>
                                    <option value="cancelled" @if($orderStatus === 'cancelled') selected @endif>Cancelled</option>
                                </select>

                            @else

                                <span class="dashboard-status dashboard-status-pending">
                                    N/A
                                </span>

                            @endif

                        </td>

                        <td>{{ $item->created_at->format('M d, Y') }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                            No orders yet.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection