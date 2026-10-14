@extends('layouts.admin')

@section('title', 'Products — StoreX Admin')

@section('content')

<div class="admin-page-header">
    <div>
        <h1>All Products</h1>
        <p>Every product listed on the StoreX marketplace</p>
    </div>

    <a href="#" class="vendor-btn-primary" onclick="alert('Add Product feature coming soon — vendors products add karte hain, admin manage karta hai'); return false;">
        + Add Product
    </a>
</div>


{{-- STATS --}}
<div class="admin-stats-grid">

    <div class="admin-stat-box admin-stat-box-purple">
        <div class="admin-stat-top"><span class="admin-stat-label">Total Products</span></div>
        <div class="admin-stat-value">{{ $products->total() }}</div>
    </div>

    <div class="admin-stat-box admin-stat-box-teal">
        <div class="admin-stat-top"><span class="admin-stat-label">Active</span></div>
        <div class="admin-stat-value">{{ $products->where('status', 'active')->count() }}</div>
    </div>

    <div class="admin-stat-box admin-stat-box-pink">
        <div class="admin-stat-top"><span class="admin-stat-label">Low Stock</span></div>
        <div class="admin-stat-value">{{ $products->where('stock', '<', 10)->where('stock', '>', 0)->count() }}</div>
    </div>

    <div class="admin-stat-box admin-stat-box-amber">
        <div class="admin-stat-top"><span class="admin-stat-label">Out of Stock</span></div>
        <div class="admin-stat-value">{{ $products->where('stock', 0)->count() }}</div>
    </div>

</div>


{{-- SEARCH --}}
<form method="GET" action="{{ route('admin.products') }}" style="margin-bottom: 25px; display: flex; gap: 10px; max-width: 450px;">
    <input
        type="text"
        name="search"
        placeholder="Search products by name or SKU..."
        value="{{ request('search') }}"
        style="flex: 1; padding: 10px 16px; border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; background: rgba(255,255,255,0.03); color: #fff; outline: none;"
    >
    <button type="submit" style="padding: 10px 20px; border: none; border-radius: 10px; background: #7c3aed; color: #fff; font-weight: 700; cursor: pointer;">
        Search
    </button>
    @if(request('search'))
        <a href="{{ route('admin.products') }}" style="padding: 10px 16px; color: #fca5a5; text-decoration: none; align-self: center;">✕</a>
    @endif
</form>


{{-- PRODUCTS TABLE --}}
<div class="admin-block admin-block-full">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Vendor</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="admin-user-cell">
                                <div class="admin-user-avatar" style="border-radius: 8px;">
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;display:block;">
                                </div>
                                <div>
                                    <strong>{{ $product->name }}</strong>
                                    <small>SKU: {{ $product->sku ?? 'N/A' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->vendor->store_name ?? 'N/A' }}</td>
                        <td>{{ $product->category->name ?? 'N/A' }}</td>
                        <td><strong>${{ number_format($product->price, 2) }}</strong></td>
                        <td>
                            <span class="admin-status {{ $product->stock == 0 ? 'admin-status-cancelled' : ($product->stock < 10 ? 'admin-status-pending' : 'admin-status-delivered') }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            <span class="admin-status admin-status-{{ $product->status === 'active' ? 'delivered' : 'pending' }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="admin-empty">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>

@endsection