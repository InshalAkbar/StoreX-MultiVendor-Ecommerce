@extends('layouts.dashboard')

@section('title', 'Addresses — StoreX')

@section('content')

<section class="storex-shop" style="padding-top: 130px; padding-bottom: 80px;">
    <div class="container">

        <div class="shop-header" style="margin-bottom: 40px;">
            <div>
                <span class="section-label">ADDRESSES</span>
                <h1 class="shop-title" style="font-size: 3rem;">Saved <span>addresses.</span></h1>
                <p class="shop-description">Manage your shipping and billing addresses.</p>
            </div>
        </div>

        @if(session('success'))
            <div style="margin-bottom: 20px; padding: 14px 18px; border-radius: 10px; background: rgba(13,148,136,0.15); border: 1px solid rgba(13,148,136,0.4); color: #5eead4; font-size: 0.9rem;">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="dashboard-addresses">

            @forelse($addresses as $address)
                <div class="dashboard-address-card @if($address->is_default) dashboard-address-default @endif">
                    <div class="dashboard-address-header">
                        @if($address->is_default)
                            <span class="dashboard-address-badge">DEFAULT</span>
                        @else
                            <span class="dashboard-address-badge dashboard-address-badge-secondary">{{ strtoupper($address->label ?? 'HOME') }}</span>
                        @endif
                    </div>
                    <div class="dashboard-address-info">
                        <strong>{{ $address->name }}</strong>
                        <p>
                            {{ $address->address }}<br>
                            {{ $address->city }}, {{ $address->state }} {{ $address->zip }}<br>
                            {{ $address->country }}
                        </p>
                        <small>{{ $address->phone }}</small>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px 20px;">
                    <p style="color: #64748b;">No addresses yet. Add your first address below.</p>
                </div>
            @endforelse

        </div>

        {{-- ADD ADDRESS FORM --}}
        <div class="dashboard-block" style="margin-top: 30px;">
            <div class="dashboard-block-header">
                <div>
                    <h2 class="dashboard-block-title">Add New Address</h2>
                    <p class="dashboard-block-subtitle">Fill in the details below.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('dashboard.addresses.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="checkout-field">
                            <label>Label</label>
                            <select name="label" required>
                                <option value="home">Home</option>
                                <option value="office">Office</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="checkout-field">
                            <label>Full Name</label>
                            <input type="text" name="name" value="{{ auth()->user()->name }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="checkout-field">
                            <label>Phone</label>
                            <input type="text" name="phone" placeholder="+1 (555) 000-0000" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="checkout-field">
                            <label>Country</label>
                            <input type="text" name="country" value="United States" required>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="checkout-field">
                            <label>Street Address</label>
                            <input type="text" name="address" placeholder="123 Main Street, Apt 4B" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="checkout-field">
                            <label>City</label>
                            <input type="text" name="city" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="checkout-field">
                            <label>State</label>
                            <input type="text" name="state" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="checkout-field">
                            <label>ZIP Code</label>
                            <input type="text" name="zip" required>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="auth-checkbox" style="display:flex; align-items:center; gap:10px;">
                            <input type="checkbox" name="is_default" value="1">
                            <span>Set as default address</span>
                        </label>
                    </div>
                </div>

                <div class="dashboard-form-actions" style="margin-top: 25px;">
                    <button type="submit" class="btn-storex">
                        Save Address <span>→</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>

@endsection