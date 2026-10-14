@extends('layouts.app')

@section('title', ($category->name ?? 'Category') . ' — StoreX')

@section('content')

<section class="storex-category-detail">

    {{-- HERO BANNER --}}
    <div class="category-detail-hero">

        <div class="category-detail-hero-image">
            <img
                src="{{ $category->image ? asset($category->image) : asset('images/categories/technology.jpg') }}"
                alt="{{ $category->name }}"
            >
        </div>

        <div class="category-detail-hero-overlay"></div>

        <div class="container">

            <div class="category-detail-hero-content">

                <div class="product-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>/</span>
                    <a href="{{ route('categories') }}">Categories</a>
                    <span>/</span>
                    <strong>{{ $category->name }}</strong>
                </div>


                <span class="section-label">CATEGORY</span>

                <h1 class="category-detail-hero-title">
                    {{ $category->name }}<span>.</span>
                </h1>

                <p class="category-detail-hero-description">
                    {{ $category->description ?? 'Explore products in this category.' }}
                </p>


                <div class="category-detail-stats">

                    <div class="category-detail-stat">
                        <strong>{{ $products->total() }}</strong>
                        <span>Products</span>
                    </div>

                    <div class="category-detail-stat">
                        <strong>{{ $category->vendors_count ?? 0 }}</strong>
                        <span>Vendors</span>
                    </div>

                    <div class="category-detail-stat">
                        <strong>{{ number_format($category->avg_rating ?? 5.0, 1) }}</strong>
                        <span>Avg Rating</span>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- PRODUCTS GRID --}}
    <div class="container">

        <div class="category-toolbar">

            <span class="products-count">
                Showing <strong>{{ $products->count() }}</strong> of {{ $products->total() }} products
            </span>

            <div class="shop-sort">

                <label for="sortProducts">Sort by</label>

                <select id="sortProducts">
                    <option value="featured">Featured</option>
                    <option value="latest">Latest</option>
                    <option value="price-low">Price: Low to High</option>
                    <option value="price-high">Price: High to Low</option>
                    <option value="rating">Top Rated</option>
                </select>

            </div>

        </div>


        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-md-6 col-lg-4">

                    <div class="product-card" data-product-url="{{ route('product.show', $product->slug) }}">

                        <div class="product-image">

                            @if($product->badge)
                                <span class="product-badge">{{ $product->badge }}</span>
                            @endif

                            <button class="product-wishlist wishlist-toggle-btn" type="button" data-product-id="{{ $product->id }}">♡</button>

                            <img
                                src="{{ asset($product->image) }}"
                                alt="{{ $product->name }}"
                                class="product-real-image"
                            >

                        </div>


                        <div class="product-info">

                            <span class="product-category">
                                {{ strtoupper($product->category->name ?? 'Product') }}
                            </span>

                            <h3>{{ $product->name }}</h3>

                            <div class="product-rating">
                                <span>★★★★★</span>
                                <small>{{ number_format($product->avg_rating ?? 5.0, 1) }}</small>
                            </div>

                            <div class="product-bottom">
                                <strong>${{ number_format($product->price, 2) }}</strong>
                                <button class="product-cart add-to-cart-btn" type="button" data-product-id="{{ $product->id }}">+</button>
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div style="text-align: center; padding: 80px 20px;">
                        <h3 style="color: #fff; margin-bottom: 10px;">No products yet</h3>
                        <p style="color: #64748b; margin-bottom: 25px;">
                            This category doesn't have any products yet. Check back soon!
                        </p>
                        <a href="{{ route('shop') }}" class="btn-storex">
                            Browse All Products
                            <span>→</span>
                        </a>
                    </div>

                </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}
        @if($products->hasPages())
            <div class="shop-pagination" style="margin-top: 40px;">
                {{ $products->links() }}
            </div>
        @endif

    </div>

</section>

@endsection