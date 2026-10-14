@extends('layouts.admin')

@section('title', 'Admin Dashboard — StoreX')

@section('content')

{{-- PAGE HEADER --}}
<div class="admin-page-header">
    <div>
        <h1>Sales Dashboard</h1>
        <p>Real-time overview of your StoreX marketplace</p>
    </div>
    <div class="admin-page-actions">
        <span class="admin-badge-live">● Live</span>
    </div>
</div>


{{-- TOP STAT CARDS --}}
<div class="admin-stats-grid">

    <div class="admin-stat-box admin-stat-box-purple">
        <div class="admin-stat-top">
            <span class="admin-stat-label">Total Profit</span>
            <span class="admin-stat-badge admin-stat-badge-up">+18%</span>
        </div>
        <div class="admin-stat-value">${{ number_format($totalRevenue, 2) }}</div>
        <div class="admin-stat-chart admin-chart-bars">
            <div class="bar" style="height: 60%"></div>
            <div class="bar" style="height: 80%"></div>
            <div class="bar" style="height: 45%"></div>
            <div class="bar" style="height: 90%"></div>
            <div class="bar" style="height: 70%"></div>
        </div>
    </div>

    <div class="admin-stat-box admin-stat-box-teal">
        <div class="admin-stat-top">
            <span class="admin-stat-label">Orders</span>
            <span class="admin-stat-badge admin-stat-badge-up">+12.6%</span>
        </div>
        <div class="admin-stat-value">{{ number_format($totalOrders) }}</div>
        <div class="admin-stat-chart admin-chart-bars">
            <div class="bar" style="height: 50%"></div>
            <div class="bar" style="height: 75%"></div>
            <div class="bar" style="height: 65%"></div>
            <div class="bar" style="height: 85%"></div>
            <div class="bar" style="height: 55%"></div>
        </div>
    </div>

    <div class="admin-stat-box admin-stat-box-pink">
        <div class="admin-stat-top">
            <span class="admin-stat-label">Users</span>
            <span class="admin-stat-badge admin-stat-badge-up">+25.2%</span>
        </div>
        <div class="admin-stat-value">{{ number_format($totalUsers) }}</div>
        <div class="admin-stat-chart admin-chart-circle">
            <div class="circle" style="background: conic-gradient(#ec4899 0% 78%, rgba(255,255,255,0.08) 78% 100%);">
                <span>{{ $totalUsers }}</span>
            </div>
        </div>
    </div>

    <div class="admin-stat-box admin-stat-box-amber">
        <div class="admin-stat-top">
            <span class="admin-stat-label">Vendors</span>
            <span class="admin-stat-badge admin-stat-badge-down">-2%</span>
        </div>
        <div class="admin-stat-value">{{ number_format($totalVendors) }}</div>
        <div class="admin-stat-chart admin-chart-bars">
            <div class="bar" style="height: 60%"></div>
            <div class="bar" style="height: 70%"></div>
            <div class="bar" style="height: 80%"></div>
            <div class="bar" style="height: 55%"></div>
            <div class="bar" style="height: 65%"></div>
        </div>
    </div>

</div>


{{-- SECOND ROW — WIDE + SMALL STATS --}}
<div class="admin-row-2">

    <div class="admin-block admin-chart-block">
        <div class="admin-block-head">
            <div>
                <h2>Total Transaction</h2>
                <p>Weekly overview</p>
            </div>
        </div>

        <div class="admin-line-chart">
            @php
                $heights = [40, 65, 50, 80, 55, 90, 70];
            @endphp
            @foreach($heights as $h)
                <div class="line-bar" style="height: {{ $h }}%"></div>
            @endforeach
        </div>

        <div class="admin-chart-labels">
            <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
        </div>
    </div>


    <div class="admin-block">
        <div class="admin-block-head">
            <div>
                <h2>Quick Stats</h2>
            </div>
        </div>

        <div class="admin-quick-stats">
            <div class="admin-quick-stat">
                <div class="admin-quick-stat-icon admin-quick-stat-icon-teal">$</div>
                <div>
                    <span>Total Income</span>
                    <strong>${{ number_format($totalRevenue, 2) }}</strong>
                    <small class="text-up">+25.2%</small>
                </div>
            </div>

            <div class="admin-quick-stat">
                <div class="admin-quick-stat-icon admin-quick-stat-icon-pink">▤</div>
                <div>
                    <span>Total Orders</span>
                    <strong>{{ $totalOrders }}</strong>
                    <small class="text-down">-2.5%</small>
                </div>
            </div>
        </div>
    </div>

</div>


{{-- RECENT USERS --}}
<div class="admin-block admin-block-full">
    <div class="admin-block-head">
        <div>
            <h2>Recent Users</h2>
            <p>Latest registrations on StoreX</p>
        </div>
        <a href="{{ route('admin.users') }}" class="admin-block-link">View all →</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>User</th><th>Role</th><th>Joined</th></tr>
            </thead>
            <tbody>
                @forelse($recentUsers as $u)
                    <tr>
                        <td>
                            <div class="admin-user-cell">
                                <div class="admin-user-avatar">
    @if($u->avatar)
        <img src="{{ asset('storage/' . $u->avatar) }}" alt="{{ $u->name }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
    @else
        {{ strtoupper(substr($u->name, 0, 2)) }}
    @endif
</div>
                                <div>
                                    <strong>{{ $u->name }}</strong>
                                    <small>{{ $u->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="admin-role-tag admin-role-{{ $u->role }}">{{ ucfirst($u->role) }}</span></td>
                        <td>{{ $u->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="admin-empty">No users</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- RECENT CART ACTIVITY --}}
<div class="admin-block admin-block-full">
    <div class="admin-block-head">
        <div>
            <h2>Recent Cart Activity</h2>
            <p>Users adding items to bag</p>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>User</th><th>Product</th><th>Qty</th><th>Time</th></tr>
            </thead>
            <tbody>
                @forelse($recentCarts as $c)
                    <tr>
                        <td>{{ $c->user->name ?? 'Guest' }}</td>
                        <td>{{ $c->product->name ?? 'Product' }}</td>
                        <td>{{ $c->quantity }}</td>
                        <td>{{ $c->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="admin-empty">No cart activity</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- RECENT WISHLIST --}}
<div class="admin-block admin-block-full">
    <div class="admin-block-head">
        <div>
            <h2>Recent Wishlist Activity</h2>
            <p>Users saving products</p>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>User</th><th>Product</th><th>Time</th></tr>
            </thead>
            <tbody>
                @forelse($recentWishlists as $w)
                    <tr>
                        <td>{{ $w->user->name ?? 'Guest' }}</td>
                        <td>{{ $w->product->name ?? 'Product' }}</td>
                        <td>{{ $w->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="admin-empty">No wishlist activity</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- RECENT ORDERS --}}
<div class="admin-block admin-block-full">
    <div class="admin-block-head">
        <div>
            <h2>Recent Orders</h2>
            <p>Latest purchases</p>
        </div>
        <a href="{{ route('admin.orders') }}" class="admin-block-link">View all →</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $o)
                    <tr>
                        <td><strong>#{{ $o->order_number }}</strong></td>
                        <td>{{ $o->user->name ?? 'Guest' }}</td>
                        <td><strong>${{ number_format($o->total, 2) }}</strong></td>
                        <td><span class="admin-status admin-status-{{ $o->status }}">{{ ucfirst($o->status) }}</span></td>
                        <td>{{ $o->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">No orders</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection