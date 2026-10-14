@extends('layouts.vendor')

@section('title', 'Payouts — StoreX')

@section('content')

<div class="vd-page-header">
    <div>
        <h1>Your Earnings</h1>
        <p>Track your balance and request withdrawals</p>
    </div>
</div>


@if(session('success'))
    <div style="margin-bottom: 20px; padding: 14px 18px; border-radius: 10px; background: rgba(13,148,136,0.15); border: 1px solid rgba(13,148,136,0.4); color: #5eead4; font-size: 0.9rem;">
        ✓ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="margin-bottom: 20px; padding: 14px 18px; border-radius: 10px; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; font-size: 0.9rem;">
        ✕ {{ session('error') }}
    </div>
@endif


<div class="vd-stats-grid" style="grid-template-columns: 1.5fr 1fr 1fr;">

    {{-- AVAILABLE BALANCE --}}
    <div class="vd-stat-card" style="background: linear-gradient(135deg, rgba(124,58,237,0.15), rgba(124,58,237,0.05)); border-color: rgba(124,58,237,0.45);">
        <div style="padding: 25px;">
            <span style="display: block; color: #a78bfa; font-size: 0.7rem; font-weight: 800; letter-spacing: 2px; margin-bottom: 10px;">AVAILABLE BALANCE</span>
            <span style="display: block; color: #fff; font-size: 2rem; font-weight: 800; letter-spacing: -1.5px;">${{ number_format($available, 2) }}</span>

            <form method="POST" action="{{ route('vendor.payouts.withdraw') }}" style="margin-top: 20px;" onsubmit="return confirm('Withdraw ${{ number_format($available, 2) }}? It will transfer within 3-5 business days.');">
                @csrf
                <button type="submit" style="display: flex; align-items: center; justify-content: space-between; width: 100%; padding: 14px 20px; border: none; border-radius: 10px; background: linear-gradient(135deg, #7c3aed, #6d28d9); color: #fff; font-size: 0.88rem; font-weight: 700; cursor: pointer; box-shadow: 0 6px 20px rgba(124,58,237,0.35);">
                    Withdraw Funds
                    <span>→</span>
                </button>
            </form>
        </div>
    </div>

    <div class="vd-stat-card">
        <div style="padding: 25px;">
            <span style="display: block; color: #64748b; font-size: 0.7rem; font-weight: 800; letter-spacing: 2px; margin-bottom: 10px;">PENDING</span>
            <span style="display: block; color: #fff; font-size: 2rem; font-weight: 800; letter-spacing: -1.5px;">${{ number_format($pending, 2) }}</span>
            <small style="display: block; margin-top: 8px; color: #64748b; font-size: 0.8rem;">Clears in 3 days</small>
        </div>
    </div>

    <div class="vd-stat-card">
        <div style="padding: 25px;">
            <span style="display: block; color: #64748b; font-size: 0.7rem; font-weight: 800; letter-spacing: 2px; margin-bottom: 10px;">TOTAL PAID OUT</span>
            <span style="display: block; color: #fff; font-size: 2rem; font-weight: 800; letter-spacing: -1.5px;">${{ number_format($paidOut, 2) }}</span>
            <small style="display: block; margin-top: 8px; color: #64748b; font-size: 0.8rem;">Lifetime earnings</small>
        </div>
    </div>

</div>


<div class="vd-block vd-block-full">
    <div class="vd-block-head">
        <div>
            <h2>Recent Transactions</h2>
            <p style="margin: 4px 0 0; color: #94a3b8; font-size: 0.85rem;">Your latest earnings</p>
        </div>
    </div>

    <div class="vd-table-wrap">
        <table class="vd-table">
            <thead>
                <tr>
                    <th>Transaction</th>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $txn)
                    <tr>
                        <td><strong>#TXN-{{ $txn->id }}</strong></td>
                        <td>{{ $txn->created_at->format('M d, Y') }}</td>
                        <td>{{ $txn->product_name }}</td>
                        <td><strong style="color: #5eead4;">+${{ number_format($txn->subtotal, 2) }}</strong></td>
                        <td><span class="vd-status-tag vd-status-delivered">Completed</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="vd-empty">No transactions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection