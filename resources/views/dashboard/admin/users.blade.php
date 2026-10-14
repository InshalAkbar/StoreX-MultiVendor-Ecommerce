@extends('layouts.admin')

@section('title', 'Users — StoreX Admin')

@section('content')

<div class="admin-page-header">
    <div>
        <h1>Manage Users</h1>
        <p>All registered users on the StoreX platform</p>
    </div>
</div>


{{-- STAT CARDS --}}
<div class="admin-stats-grid">

    <div class="admin-stat-box admin-stat-box-purple">
        <div class="admin-stat-top"><span class="admin-stat-label">Total Users</span></div>
        <div class="admin-stat-value">{{ $totalUsers }}</div>
    </div>

    <div class="admin-stat-box admin-stat-box-teal">
        <div class="admin-stat-top"><span class="admin-stat-label">Active</span></div>
        <div class="admin-stat-value">{{ $activeUsers }}</div>
    </div>

    <div class="admin-stat-box admin-stat-box-pink">
        <div class="admin-stat-top"><span class="admin-stat-label">Vendors</span></div>
        <div class="admin-stat-value">{{ $vendorCount }}</div>
    </div>

    <div class="admin-stat-box admin-stat-box-amber">
        <div class="admin-stat-top"><span class="admin-stat-label">Suspended</span></div>
        <div class="admin-stat-value">{{ $suspended }}</div>
    </div>

</div>


{{-- SEARCH + FILTER (working form) --}}
<form method="GET" action="{{ route('admin.users') }}" style="margin-bottom: 25px; display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">

    <div style="display: flex; gap: 8px;">
        <a href="{{ route('admin.users') }}" class="dashboard-filter @if(!request('role')) dashboard-filter-active @endif">
            All
        </a>
        <a href="{{ route('admin.users', ['role' => 'customer']) }}" class="dashboard-filter @if(request('role') == 'customer') dashboard-filter-active @endif">
            Customers
        </a>
        <a href="{{ route('admin.users', ['role' => 'vendor']) }}" class="dashboard-filter @if(request('role') == 'vendor') dashboard-filter-active @endif">
            Vendors
        </a>
        <a href="{{ route('admin.users', ['role' => 'admin']) }}" class="dashboard-filter @if(request('role') == 'admin') dashboard-filter-active @endif">
            Admins
        </a>
    </div>

    <div style="flex: 1; max-width: 350px; display: flex; gap: 8px;">
        <input
            type="text"
            name="search"
            placeholder="Search by name or email..."
            value="{{ request('search') }}"
            style="flex: 1; padding: 10px 16px; border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; background: rgba(255,255,255,0.03); color: #fff; outline: none; font-family: inherit;"
        >
        <button type="submit" style="padding: 10px 18px; border: none; border-radius: 10px; background: #7c3aed; color: #fff; font-weight: 700; cursor: pointer;">
            Search
        </button>
    </div>

    @if(request('search') || request('role'))
        <a href="{{ route('admin.users') }}" style="color: #fca5a5; font-size: 0.85rem; text-decoration: none;">
            ✕ Clear
        </a>
    @endif

</form>


{{-- USERS TABLE --}}
<div class="admin-block admin-block-full">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="admin-user-cell">
                                <div class="admin-user-avatar" style="overflow: hidden;">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;display:block;">
                                    @else
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    @endif
                                </div>
                                <div>
                                    <strong>{{ $user->name }}</strong>
                                    <small>{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="admin-role-tag admin-role-{{ $user->role }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                        <td>
                            <span class="admin-status admin-status-{{ $user->is_active ? 'delivered' : 'cancelled' }}">
                                {{ $user->is_active ? 'Active' : 'Suspended' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="admin-empty">
                        No users found.
                        @if(request('search'))
                            Try different keyword.
                        @endif
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $users->appends(request()->query())->links() }}
    </div>
</div>

@endsection