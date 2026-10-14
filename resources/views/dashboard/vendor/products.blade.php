@extends('layouts.vendor')

@section('title', 'My Products — StoreX')

@section('content')

<div class="dashboard-page-header">

    <div>

        <span class="dashboard-page-label">PRODUCTS</span>

        <h1 class="dashboard-page-title">
            Manage <span>products.</span>
        </h1>

        <p class="dashboard-page-description">
            Add, edit and manage your store products.
        </p>

    </div>


    <a href="{{ route('vendor.products.create') }}" class="btn-storex">
        + Add Product
    </a>

</div>


<!-- STATS -->

<div class="dashboard-stats">

    <div class="dashboard-stat-card">
        <div class="dashboard-stat-icon dashboard-stat-icon-purple">▤</div>
        <div class="dashboard-stat-info">
            <span>Total Products</span>
            <strong>{{ $products->count() }}</strong>
        </div>
    </div>

    <div class="dashboard-stat-card">
        <div class="dashboard-stat-icon dashboard-stat-icon-teal">✓</div>
        <div class="dashboard-stat-info">
            <span>Active</span>
            <strong>{{ $products->where('status', 'active')->count() }}</strong>
        </div>
    </div>

    <div class="dashboard-stat-card">
        <div class="dashboard-stat-icon dashboard-stat-icon-amber">⚡</div>
        <div class="dashboard-stat-info">
            <span>Low Stock</span>
            <strong>{{ $products->where('stock', '<', 10)->where('stock', '>', 0)->count() }}</strong>
        </div>
    </div>

    <div class="dashboard-stat-card">
        <div class="dashboard-stat-icon dashboard-stat-icon-pink">✕</div>
        <div class="dashboard-stat-info">
            <span>Out of Stock</span>
            <strong>{{ $products->where('stock', 0)->count() }}</strong>
        </div>
    </div>

</div>


<!-- PRODUCTS TABLE -->

<div class="dashboard-block">

    <div class="dashboard-table-wrap">

        <table class="dashboard-table vendor-products-table">

            <thead>

                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Sales</th>
                    <th></th>
                </tr>

            </thead>


            <tbody>

                @forelse($products as $product)

                    <tr>

                        <td>

                            <div class="vendor-product-cell">

                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">

                                <div>
                                    <strong>{{ $product->name }}</strong>
                                    <small>SKU: {{ $product->sku ?? 'N/A' }}</small>
                                </div>

                            </div>

                        </td>

                        <td>{{ $product->category->name ?? 'N/A' }}</td>

                        <td><strong>${{ number_format($product->price, 2) }}</strong></td>

                        <td>
                            <span class="vendor-stock @if($product->stock < 10 && $product->stock > 0) vendor-stock-low @elseif($product->stock == 0) vendor-stock-out @endif">
                                {{ $product->stock }}
                            </span>
                        </td>

                        <td>
                            <span class="dashboard-status dashboard-status-{{ $product->status === 'active' ? 'delivered' : 'cancelled' }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </td>

                        <td>{{ $product->sales_count }}</td>

                        <td>

                            <div class="vendor-table-actions">

                                <a href="{{ route('product.show', $product->slug) }}" title="View" target="_blank">👁</a>
                                <button type="button" title="Edit">✎</button>
                                <button type="button" title="Delete">✕</button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                            No products yet. <a href="{{ route('vendor.products.create') }}" style="color: #a78bfa;">Add your first product →</a>
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection