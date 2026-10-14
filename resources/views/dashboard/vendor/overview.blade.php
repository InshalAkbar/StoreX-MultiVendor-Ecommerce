@extends('layouts.vendor')

@section('title', 'Vendor Overview — StoreX')

@section('content')

{{-- PAGE HEADER --}}
<div class="vd-page-header">
    <div>
        <h1>Welcome, {{ $vendor->store_name ?? 'Vendor' }}.</h1>
        <p>Here's how your store is performing today</p>
    </div>
    <a href="{{ route('vendor.products.create') }}" class="vd-btn-primary">
        + Add Product
    </a>
</div>


{{-- 4 STAT CARDS --}}
<div class="vd-stats-grid">

    <div class="vd-stat-card vd-stat-orange">
        <div class="vd-stat-top">
            <div>
                <span class="vd-stat-value">${{ number_format($totalRevenue, 2) }}</span>
                <span class="vd-stat-label">Total Revenue</span>
            </div>
            <div class="vd-stat-icon vd-stat-icon-orange">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
        </div>
        <div class="vd-stat-footer vd-stat-footer-orange">
            <span>↑ All time earnings</span>
        </div>
    </div>

    <div class="vd-stat-card vd-stat-red">
        <div class="vd-stat-top">
            <div>
                <span class="vd-stat-value">{{ $totalOrders }}</span>
                <span class="vd-stat-label">Total Orders</span>
            </div>
            <div class="vd-stat-icon vd-stat-icon-red">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
        </div>
        <div class="vd-stat-footer vd-stat-footer-red">
            <span>↑ Orders received</span>
        </div>
    </div>

    <div class="vd-stat-card vd-stat-green">
        <div class="vd-stat-top">
            <div>
                <span class="vd-stat-value">{{ $totalProducts }}</span>
                <span class="vd-stat-label">Products</span>
            </div>
            <div class="vd-stat-icon vd-stat-icon-green">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
        </div>
        <div class="vd-stat-footer vd-stat-footer-green">
            <span>↑ In your store</span>
        </div>
    </div>

    <div class="vd-stat-card vd-stat-purple">
        <div class="vd-stat-top">
            <div>
                <span class="vd-stat-value">{{ $avgRating }}</span>
                <span class="vd-stat-label">Store Rating</span>
            </div>
            <div class="vd-stat-icon vd-stat-icon-purple">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            </div>
        </div>
        <div class="vd-stat-footer vd-stat-footer-purple">
            <span>↑ {{ $vendor->reviews_count ?? 0 }} reviews</span>
        </div>
    </div>

</div>


{{-- ROW 2: CHART + TOP PRODUCTS --}}
<div class="vd-row-2">

    <div class="vd-block">
        <div class="vd-block-head">
            <h2>Sales Per Day</h2>
            <span class="vd-block-badge">Last 7 days</span>
        </div>

        <div class="vd-chart-area">
            <svg viewBox="0 0 500 180" preserveAspectRatio="none" style="width:100%; height:180px;">
                <defs>
                    <linearGradient id="lineGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#7c3aed" stop-opacity="0.5"/>
                        <stop offset="100%" stop-color="#7c3aed" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="M0,130 C60,100 120,60 180,90 C240,120 300,40 360,70 C420,100 460,60 500,80 L500,180 L0,180 Z" fill="url(#lineGrad)"/>
                <path d="M0,130 C60,100 120,60 180,90 C240,120 300,40 360,70 C420,100 460,60 500,80" fill="none" stroke="#a78bfa" stroke-width="3" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="vd-chart-bottom">
            <div>
                <strong>${{ number_format($totalRevenue, 2) }}</strong>
                <span>Total Revenue</span>
            </div>
            <div>
                <strong>{{ $totalOrders }}</strong>
                <span>Total Orders</span>
            </div>
        </div>
    </div>


    <div class="vd-block">
        <div class="vd-block-head">
            <h2>Top Products</h2>
            <a href="{{ route('vendor.products') }}" class="vd-block-link">View all →</a>
        </div>

        <div class="vd-top-products">
            @forelse($topProducts as $index => $product)
                <div class="vd-top-product">
                    <div class="vd-top-rank">{{ $index + 1 }}</div>
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                    <div>
                        <strong>{{ $product->name }}</strong>
                        <small>{{ $product->sales_count }} sold</small>
                    </div>
                    <span>${{ number_format($product->price * max($product->sales_count, 1), 2) }}</span>
                </div>
            @empty
                <p style="color: #64748b; padding: 20px; text-align: center;">No products yet.</p>
            @endforelse
        </div>
    </div>

</div>


{{-- ROW 3: RECENT ORDERS --}}
<div class="vd-block vd-block-full">
    <div class="vd-block-head">
        <h2>Recent Orders</h2>
        <a href="{{ route('vendor.orders') }}" class="vd-block-link">View all →</a>
    </div>

    <div class="vd-table-wrap">
        <table class="vd-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $item)
                    @php
                        $statusColor = match($item->order->status ?? 'pending') {
                            'pending' => 'pending',
                            'processing' => 'processing',
                            'shipped' => 'shipped',
                            'delivered' => 'delivered',
                            'cancelled' => 'cancelled',
                            default => 'pending',
                        };
                    @endphp
                    <tr>
                        <td><strong>#{{ $item->order->order_number ?? 'N/A' }}</strong></td>
                        <td>
                            <div class="vd-customer-cell">
                                <div class="vd-customer-avatar">
                                    @if($item->order->user && $item->order->user->avatar)
                                        <img src="{{ asset('storage/' . $item->order->user->avatar) }}" alt="{{ $item->order->user->name }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                                    @else
                                        {{ strtoupper(substr($item->order->user->name ?? 'XX', 0, 2)) }}
                                    @endif
                                </div>
                                <div>
                                    <strong>{{ $item->order->user->name ?? 'Customer' }}</strong>
                                    <small>{{ $item->order->user->email ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $item->product_name }}</td>
                        <td><strong>${{ number_format($item->subtotal, 2) }}</strong></td>
                        <td>
                            <span class="vd-status-tag vd-status-{{ $statusColor }}">
                                {{ ucfirst($item->order->status ?? 'pending') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="vd-empty">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection