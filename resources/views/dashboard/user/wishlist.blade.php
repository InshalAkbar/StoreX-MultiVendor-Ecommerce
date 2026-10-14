@extends('layouts.dashboard')

@section('title', 'Wishlist — StoreX')

@section('content')

<div class="dashboard-page-header">

    <div>

        <span class="dashboard-page-label">WISHLIST</span>

        <h1 class="dashboard-page-title">
            Saved <span>items.</span>
        </h1>

        <p class="dashboard-page-description">
            Products you've saved for later.
        </p>

    </div>

</div>


<div class="row g-4">

    @forelse($wishlistItems as $item)

        @if($item->product)

            <div class="col-md-6 col-lg-4" id="wishlist-item-{{ $item->product->id }}">

                <div class="product-card" data-product-url="{{ route('product.show', $item->product->slug) }}">

                    <div class="product-image">

                        <span class="product-badge">{{ $item->product->badge ?? 'SAVED' }}</span>

                        <button
                            class="product-wishlist product-wishlist-active"
                            type="button"
                            data-product-id="{{ $item->product->id }}"
                            title="Remove from wishlist"
                        >
                            ♥
                        </button>

                        <img
                            src="{{ asset($item->product->image) }}"
                            alt="{{ $item->product->name }}"
                            class="product-real-image"
                        >

                    </div>


                    <div class="product-info">

                        <span class="product-category">
                            {{ strtoupper($item->product->category->name ?? 'Product') }}
                        </span>

                        <h3>{{ $item->product->name }}</h3>

                        <div class="product-rating">
                            <span>★★★★★</span>
                            <small>{{ $item->product->avg_rating ?? 5.0 }}</small>
                        </div>


                        <div class="product-bottom">

                            <strong>${{ number_format($item->product->price, 2) }}</strong>

                            <button
                                class="product-cart add-to-cart-btn"
                                type="button"
                                data-product-id="{{ $item->product->id }}"
                            >
                                +
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        @endif

    @empty

        <div class="col-12">

            <div style="text-align: center; padding: 80px 20px;">

                <div style="font-size: 4rem; margin-bottom: 20px; opacity: 0.5;">♡</div>

                <h3 style="color: #fff; margin-bottom: 12px;">Your wishlist is empty</h3>

                <p style="color: #94a3b8; margin-bottom: 25px;">
                    Save products you love for later.
                </p>

                <a href="{{ route('shop') }}" class="btn-storex">
                    Browse Products
                    <span>→</span>
                </a>

            </div>

        </div>

    @endforelse

</div>

@endsection