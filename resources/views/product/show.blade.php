@extends('layouts.app')

@section('title', ($product->name ?? 'Product') . ' — StoreX')

@section('content')

<section class="storex-product-detail">

    <div class="container">

        <div class="product-breadcrumb">

            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('shop') }}">Shop</a>
            <span>/</span>
            <strong>{{ $product->name }}</strong>

        </div>


        <div class="row g-5 align-items-center">

            <div class="col-lg-6">

                <div class="detail-image-wrap">

                    @if($product->badge)
                        <span class="detail-badge">{{ $product->badge }}</span>
                    @endif

                    @php
                        $inWishlist = auth()->check()
                            ? auth()->user()->wishlists()->where('product_id', $product->id)->exists()
                            : false;
                    @endphp

                    <button
                        type="button"
                        class="detail-wishlist wishlist-toggle-btn @if($inWishlist) wishlist-active @endif"
                        data-product-id="{{ $product->id }}"
                        title="Add to wishlist"
                    >
                        {{ $inWishlist ? '♥' : '♡' }}
                    </button>

                    <img
                        src="{{ asset($product->image) }}"
                        alt="{{ $product->name }}"
                        class="detail-product-image"
                    >

                </div>

            </div>


            <div class="col-lg-6">

                <div class="detail-product-info">

                    <span class="detail-category">
                        {{ strtoupper($product->category->name ?? 'Product') }}
                    </span>

                    <h1>{{ $product->name }}</h1>


                    <div class="detail-rating">

                        <span>★★★★★</span>
                        <strong>{{ $product->avg_rating ?? 5.0 }}</strong>
                        <small>{{ $product->reviews_count ?? 0 }} reviews</small>

                    </div>


                    <div class="detail-price">
                        ${{ number_format($product->price, 2) }}
                    </div>


                    <p class="detail-description">
                        {{ $product->description }}
                    </p>


                    <div class="detail-features">

                        @if($product->color)
                            <div class="detail-feature">
                                <span>01</span>
                                <div>
                                    <strong>Color</strong>
                                    <small>{{ $product->color }}</small>
                                </div>
                            </div>
                        @endif

                        @if($product->material)
                            <div class="detail-feature">
                                <span>02</span>
                                <div>
                                    <strong>Material</strong>
                                    <small>{{ $product->material }}</small>
                                </div>
                            </div>
                        @endif

                        @if($product->warranty)
                            <div class="detail-feature">
                                <span>03</span>
                                <div>
                                    <strong>Warranty</strong>
                                    <small>{{ $product->warranty }}</small>
                                </div>
                            </div>
                        @endif

                    </div>


                    <div class="detail-purchase">

                        <div class="quantity-control">

                            <button type="button" id="quantityMinus">−</button>
                            <span id="quantityValue">1</span>
                            <button type="button" id="quantityPlus">+</button>

                        </div>


                        <button
                            type="button"
                            class="detail-add-cart add-to-cart-btn"
                            id="detailAddCart"
                            data-product-id="{{ $product->id }}"
                        >
                            Add to Cart
                            <span>→</span>
                        </button>

                    </div>


                    @if($product->vendor)
                        <div class="detail-vendor">

                            <div class="vendor-avatar">
                                {{ strtoupper(substr($product->vendor->store_name, 0, 2)) }}
                            </div>

                            <div>

                                <small>SOLD BY</small>
                                <strong>{{ $product->vendor->store_name }}</strong>

                            </div>

                            <a href="{{ route('vendors.show', $product->vendor->slug) }}">
                                Visit Store ↗
                            </a>

                        </div>
                    @endif

                </div>

            </div>

        </div>


        <div class="product-extra">

            <div class="product-extra-item">
                <span>SHIPPING</span>
                <strong>Free shipping over $75</strong>
            </div>

            <div class="product-extra-item">
                <span>RETURNS</span>
                <strong>30-day easy returns</strong>
            </div>

            <div class="product-extra-item">
                <span>SECURITY</span>
                <strong>Secure checkout</strong>
            </div>

        </div>

    </div>

</section>

@endsection