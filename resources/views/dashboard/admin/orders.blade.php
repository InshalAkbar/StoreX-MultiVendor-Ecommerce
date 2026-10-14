@extends('layouts.admin')

@section('title', 'Orders — StoreX Admin')

@section('content')

<div class="admin-page-header">
    <div>
        <h1>All Orders</h1>
        <p>Change order status from dropdown — only admin can do this</p>
    </div>
</div>


{{-- FILTERS + SEARCH --}}
<form method="GET" action="{{ route('admin.orders') }}" style="margin-bottom: 25px; display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">

    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <a href="{{ route('admin.orders') }}" class="dashboard-filter @if(!request('status')) dashboard-filter-active @endif">All</a>
        <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="dashboard-filter @if(request('status') == 'pending') dashboard-filter-active @endif">Pending</a>
        <a href="{{ route('admin.orders', ['status' => 'processing']) }}" class="dashboard-filter @if(request('status') == 'processing') dashboard-filter-active @endif">Processing</a>
        <a href="{{ route('admin.orders', ['status' => 'shipped']) }}" class="dashboard-filter @if(request('status') == 'shipped') dashboard-filter-active @endif">Shipped</a>
        <a href="{{ route('admin.orders', ['status' => 'delivered']) }}" class="dashboard-filter @if(request('status') == 'delivered') dashboard-filter-active @endif">Delivered</a>
        <a href="{{ route('admin.orders', ['status' => 'cancelled']) }}" class="dashboard-filter @if(request('status') == 'cancelled') dashboard-filter-active @endif">Cancelled</a>
    </div>

    <div style="flex: 1; max-width: 350px; display: flex; gap: 8px;">
        <input
            type="text"
            name="search"
            placeholder="Search by order number..."
            value="{{ request('search') }}"
            style="flex: 1; padding: 10px 16px; border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; background: rgba(255,255,255,0.03); color: #fff; outline: none;"
        >
        <button type="submit" style="padding: 10px 18px; border: none; border-radius: 10px; background: #7c3aed; color: #fff; font-weight: 700; cursor: pointer;">
            Search
        </button>
    </div>

    @if(request('search') || request('status'))
        <a href="{{ route('admin.orders') }}" style="color: #fca5a5; font-size: 0.85rem; text-decoration: none;">✕ Clear</a>
    @endif

</form>


{{-- ORDERS TABLE --}}
<div class="admin-block admin-block-full">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>#{{ $order->order_number }}</strong></td>
                        <td>
                            <div class="admin-user-cell">
                                <div class="admin-user-avatar" style="overflow: hidden;">
                                    @if($order->user && $order->user->avatar)
                                        <img src="{{ asset('storage/' . $order->user->avatar) }}" alt="{{ $order->user->name }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;display:block;">
                                    @else
                                        {{ strtoupper(substr($order->user->name ?? 'XX', 0, 2)) }}
                                    @endif
                                </div>
                                <div>
                                    <strong>{{ $order->user->name ?? 'Guest' }}</strong>
                                    <small>{{ $order->user->email ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $order->items->count() ?? 0 }}</td>
                        <td><strong>${{ number_format($order->total, 2) }}</strong></td>
                        <td><span style="color:#94a3b8;font-size:0.8rem;text-transform:uppercase;">{{ $order->payment_method }}</span></td>
                        <td>
                            <select class="admin-order-status-select" data-order-id="{{ $order->id }}" data-order-url="{{ route('admin.orders.status', $order->id) }}" style="padding:6px 10px;border-radius:8px;border:1px solid rgba(255,255,255,0.12);background:#0f172a;color:#fff;font-size:0.8rem;cursor:pointer;">
                                <option value="pending" @if($order->status === 'pending') selected @endif>Pending</option>
                                <option value="processing" @if($order->status === 'processing') selected @endif>Processing</option>
                                <option value="shipped" @if($order->status === 'shipped') selected @endif>Shipped</option>
                                <option value="delivered" @if($order->status === 'delivered') selected @endif>Delivered</option>
                                <option value="cancelled" @if($order->status === 'cancelled') selected @endif>Cancelled</option>
                            </select>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="admin-empty">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $orders->appends(request()->query())->links() }}
    </div>
</div>

@endsection