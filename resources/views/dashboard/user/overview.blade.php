@extends('layouts.dashboard')

@section('title', 'Overview — StoreX')

@section('content')

<section class="storex-shop" style="padding-top: 130px; padding-bottom: 80px;">
    <div class="container">

        {{-- WELCOME HEADER --}}
        <div class="shop-header" style="margin-bottom: 40px;">
            <div>
                <span class="section-label">MY DASHBOARD</span>
                <h1 class="shop-title" style="font-size: 3rem;">
                    Welcome back, <span>{{ $user->name }}.</span>
                </h1>
                <p class="shop-description">Here's everything about your StoreX activity.</p>
            </div>
        </div>

        {{-- STATS --}}
        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="dashboard-stat-card">
                    <div class="dashboard-stat-icon dashboard-stat-icon-purple">▤</div>
                    <div class="dashboard-stat-info">
                        <span>Total Orders</span>
                        <strong>{{ $totalOrders }}</strong>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="dashboard-stat-card">
                    <div class="dashboard-stat-icon dashboard-stat-icon-teal">⌛</div>
                    <div class="dashboard-stat-info">
                        <span>Active Orders</span>
                        <strong>{{ $activeOrders }}</strong>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="dashboard-stat-card">
                    <div class="dashboard-stat-icon dashboard-stat-icon-pink">♡</div>
                    <div class="dashboard-stat-info">
                        <span>Wishlist Items</span>
                        <strong>{{ $wishlistCount }}</strong>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="dashboard-stat-card">
                    <div class="dashboard-stat-icon dashboard-stat-icon-amber">★</div>
                    <div class="dashboard-stat-info">
                        <span>Total Spent</span>
                        <strong>${{ number_format($totalSpent, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- QUICK NAV --}}
        <div class="row g-3 mb-5">
            <div class="col-md-4"><a href="{{ route('dashboard.orders') }}" class="dashboard-quick-action"><span class="dashboard-quick-icon">▤</span><span>My Orders ({{ $totalOrders }})</span></a></div>
            <div class="col-md-4"><a href="{{ route('dashboard.wishlist') }}" class="dashboard-quick-action"><span class="dashboard-quick-icon">♡</span><span>Wishlist ({{ $wishlistCount }})</span></a></div>
            <div class="col-md-4"><a href="{{ route('cart') }}" class="dashboard-quick-action"><span class="dashboard-quick-icon">🛒</span><span>My Cart ({{ $cartCount }})</span></a></div>
        </div>

        {{-- RECENT ORDERS --}}
        <div class="dashboard-block">
            <div class="dashboard-block-header">
                <div>
                    <h2 class="dashboard-block-title">Recent Orders</h2>
                    <p class="dashboard-block-subtitle">Your latest purchases</p>
                </div>
                <a href="{{ route('dashboard.orders') }}" class="dashboard-block-link">View all →</a>
            </div>

            <div class="dashboard-table-wrap">
                <table class="dashboard-table">
                    <thead>
                        <tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td><strong>#{{ $order->order_number }}</strong></td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                <td>{{ $order->items->count() }} items</td>
                                <td><strong>${{ number_format($order->total, 2) }}</strong></td>
                                <td>
                                    <span class="dashboard-status dashboard-status-{{ $order->status === 'delivered' ? 'delivered' : ($order->status === 'shipped' ? 'shipped' : ($order->status === 'cancelled' ? 'cancelled' : 'pending')) }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td><a href="{{ route('dashboard.order.detail', $order->id) }}" class="dashboard-table-link">View →</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center;padding:40px;color:#64748b;">No orders yet. <a href="{{ route('shop') }}" style="color:#a78bfa;">Start shopping →</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

@endsection