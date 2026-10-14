@extends('layouts.app')

@section('title', ($vendor->store_name ?? 'Vendor') . ' — StoreX')

@section('content')

<section class="storex-vendor-detail">

    {{-- VENDOR BANNER --}}
    <div class="vendor-banner">

        <div class="vendor-banner-image">
            <img
                src="{{ asset('images/categories/technology.jpg') }}"
                alt="{{ $vendor->store_name }}"
            >
        </div>

        <div class="vendor-banner-overlay"></div>

        <div class="container">

            <div class="vendor-banner-content">

                <div class="product-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>/</span>
                    <a href="{{ route('vendors') }}">Vendors</a>
                    <span>/</span>
                    <strong>{{ $vendor->store_name }}</strong>
                </div>


                <div class="vendor-banner-header">

                    <div class="vendor-banner-avatar" style="overflow: hidden;">
                        @if($vendor->image)
                            <img src="{{ asset('storage/' . $vendor->image) }}" alt="{{ $vendor->store_name }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            {{ strtoupper(substr($vendor->store_name, 0, 2)) }}
                        @endif
                    </div>

                    <div>

                        @if($vendor->is_verified)
                            <div class="vendor-banner-badge">✓ VERIFIED VENDOR</div>
                        @endif

                        <h1 class="vendor-banner-title">{{ $vendor->store_name }}</h1>

                        <p class="vendor-banner-description">
                            {{ $vendor->description ?? 'Quality products from an independent vendor.' }}
                        </p>

                    </div>

                </div>


                <div class="vendor-banner-stats">

                    <div class="vendor-banner-stat">
                        <strong>{{ $vendor->products_count ?? $vendor->products()->count() }}</strong>
                        <span>Products</span>
                    </div>

                    <div class="vendor-banner-stat">
                        <strong>{{ number_format($vendor->avg_rating ?? 5.0, 1) }}</strong>
                        <span>Rating</span>
                    </div>

                    <div class="vendor-banner-stat">
                        <strong>{{ $vendor->reviews_count ?? 0 }}</strong>
                        <span>Reviews</span>
                    </div>

                    <div class="vendor-banner-stat">
                        <strong>{{ $vendor->since ?? '2020' }}</strong>
                        <span>Since</span>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- VENDOR CONTENT --}}
    <div class="container">

        <div class="vendor-tabs" id="vendorTabs">

            <button type="button" class="vendor-tab vendor-tab-active" data-tab="products">
                Products
            </button>

            <button type="button" class="vendor-tab" data-tab="about">
                About
            </button>

            <button type="button" class="vendor-tab" data-tab="reviews">
                Reviews
            </button>

        </div>


        {{-- PRODUCTS TAB --}}
        <div class="vendor-tab-content vendor-tab-content-active" id="tab-products">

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

                                <span class="product-category">{{ strtoupper($product->category->name ?? 'Product') }}</span>

                                <h3>{{ $product->name }}</h3>

                                <div class="product-rating">
                                    <span>★★★★★</span>
                                    <small>{{ $product->avg_rating ?? 5.0 }}</small>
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
                        <p style="text-align: center; padding: 40px; color: #64748b;">
                            No products yet from this vendor.
                        </p>
                    </div>

                @endforelse

            </div>

            @if($products->hasPages())
                <div class="shop-pagination" style="margin-top: 30px;">
                    {{ $products->links() }}
                </div>
            @endif

        </div>


        {{-- ABOUT TAB --}}
        <div class="vendor-tab-content" id="tab-about">

            <div class="vendor-about">

                <div class="vendor-about-main">

                    <span class="section-label">ABOUT THE VENDOR</span>

                    <h2>{{ $vendor->about_title ?? 'About ' . $vendor->store_name }}</h2>

                    <p>{{ $vendor->about_body ?? $vendor->description ?? '' }}</p>

                    @if($vendor->about_body_2)
                        <p>{{ $vendor->about_body_2 }}</p>
                    @endif

                </div>

                <div class="vendor-about-side">

                    <div class="vendor-about-item">
                        <span>LOCATION</span>
                        <strong>{{ $vendor->location ?? 'N/A' }}</strong>
                    </div>

                    <div class="vendor-about-item">
                        <span>SPECIALTY</span>
                        <strong>{{ $vendor->specialty ?? 'General' }}</strong>
                    </div>

                    <div class="vendor-about-item">
                        <span>RESPONSE TIME</span>
                        <strong>{{ $vendor->response_time ?? 'Under 24 hours' }}</strong>
                    </div>

                    <div class="vendor-about-item">
                        <span>SHIPPING</span>
                        <strong>{{ $vendor->shipping_info ?? 'Worldwide' }}</strong>
                    </div>

                </div>

            </div>

        </div>


        {{-- REVIEWS TAB --}}
        <div class="vendor-tab-content" id="tab-reviews">

            <div class="vendor-reviews">

                @php
                    $vendorReviews = \App\Models\Review::where('vendor_id', $vendor->id)
                        ->with('user')
                        ->latest()
                        ->take(5)
                        ->get();
                @endphp

                @forelse($vendorReviews as $review)

                    <div class="vendor-review">

                        <div class="vendor-review-header">

                            <div class="vendor-review-avatar" style="overflow: hidden;">
                                @if($review->user && $review->user->avatar)
                                    <img src="{{ asset('storage/' . $review->user->avatar) }}" alt="{{ $review->user->name }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                                @else
                                    {{ strtoupper(substr($review->user->name ?? 'XX', 0, 2)) }}
                                @endif
                            </div>

                            <div>
                                <strong>{{ $review->user->name ?? 'User' }}</strong>
                                <div class="vendor-review-stars">
                                    {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                </div>
                            </div>

                            <span class="vendor-review-date">{{ $review->created_at->diffForHumans() }}</span>

                        </div>

                        <p>{{ $review->comment ?? 'No comment.' }}</p>

                    </div>

                @empty

                    <p style="text-align: center; padding: 40px; color: #64748b;">
                        No reviews yet.
                    </p>

                @endforelse

            </div>

        </div>

    </div>

</section>


{{-- TABS JAVASCRIPT --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const tabs = document.querySelectorAll('#vendorTabs .vendor-tab');
        const contents = document.querySelectorAll('.vendor-tab-content');

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {

                const target = this.getAttribute('data-tab');

                tabs.forEach(function (t) {
                    t.classList.remove('vendor-tab-active');
                });

                this.classList.add('vendor-tab-active');

                contents.forEach(function (c) {
                    c.classList.remove('vendor-tab-content-active');
                });

                const targetEl = document.getElementById('tab-' + target);
                if (targetEl) {
                    targetEl.classList.add('vendor-tab-content-active');
                }

            });
        });

    });
</script>

@endsection