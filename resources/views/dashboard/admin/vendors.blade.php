@extends('layouts.admin')

@section('title', 'Vendors — StoreX Admin')

@section('content')

<div class="dashboard-page-header">

    <div>

        <span class="dashboard-page-label">VENDORS</span>

        <h1 class="dashboard-page-title">
            Manage <span>vendors.</span>
        </h1>

        <p class="dashboard-page-description">
            Approve, suspend and manage all StoreX vendors.
        </p>

    </div>

</div>


@if($pendingVendors->count() > 0)

    <div class="dashboard-block dashboard-block-pending">

        <div class="dashboard-block-header">

            <div>
                <h2 class="dashboard-block-title">Pending Approval</h2>
                <p class="dashboard-block-subtitle">
                    {{ $pendingVendors->count() }} vendors are waiting for approval.
                </p>
            </div>

        </div>


        <div class="dashboard-table-wrap">

            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>Vendor</th>
                        <th>Category</th>
                        <th>Applied</th>
                        <th></th>
                    </tr>
                </thead>


                <tbody>

                    @foreach($pendingVendors as $v)

                        <tr id="vendor-row-{{ $v->id }}">

                            <td>
                                <div class="vendor-customer-cell">
                                    <div class="vendor-customer-avatar">
                                        {{ strtoupper(substr($v->store_name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $v->store_name }}</strong>
                                        <small>{{ $v->email }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $v->category }}</td>
                            <td>{{ $v->created_at->format('M d, Y') }}</td>

                            <td>
                                <div class="vendor-table-actions">
                                    <button
                                        type="button"
                                        class="admin-approve-btn approve-vendor-btn"
                                        data-vendor-id="{{ $v->id }}"
                                        title="Approve"
                                    >✓</button>

                                    <button
                                        type="button"
                                        class="admin-reject-btn reject-vendor-btn"
                                        data-vendor-id="{{ $v->id }}"
                                        title="Reject"
                                    >✕</button>
                                </div>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

@endif


<!-- ALL VENDORS -->

<div class="dashboard-block">

    <div class="dashboard-block-header">

        <div>

            <h2 class="dashboard-block-title">All Vendors</h2>

        </div>

    </div>


    <div class="dashboard-table-wrap">

        <table class="dashboard-table">

            <thead>

                <tr>
                    <th>Store</th>
                    <th>Category</th>
                    <th>Products</th>
                    <th>Revenue</th>
                    <th>Rating</th>
                    <th>Status</th>
                </tr>

            </thead>


            <tbody>

                @forelse($vendors as $v)

                    <tr id="all-vendor-{{ $v->id }}">

                        <td>
                            <div class="vendor-customer-cell">
                                <div class="vendor-customer-avatar">
                                    {{ strtoupper(substr($v->store_name, 0, 2)) }}
                                </div>
                                <div>
                                    <strong>{{ $v->store_name }}</strong>
                                    <small>{{ $v->email }}</small>
                                </div>
                            </div>
                        </td>

                        <td>{{ $v->category }}</td>
                        <td><strong>{{ $v->products_count }}</strong></td>
                        <td><strong>${{ number_format($v->total_revenue, 2) }}</strong></td>
                        <td>⭐ {{ $v->avg_rating }}</td>

                        <td>
                            <span class="dashboard-status dashboard-status-{{ $v->is_verified ? 'delivered' : 'pending' }}">
                                {{ $v->is_verified ? 'Verified' : 'Pending' }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #64748b;">
                            No vendors yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection