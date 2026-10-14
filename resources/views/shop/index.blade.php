@extends('layouts.app')

@section('title', 'Shop — StoreX')

@section('content')

<section class="storex-shop">

    <div class="container">

        <!-- SHOP HEADER -->

        <div class="shop-header">

            <div>

                <span class="section-label">
                    THE STOREX MARKETPLACE
                </span>

                <h1 class="shop-title">
                    Find something
                    <span>worth having.</span>
                </h1>

                <p class="shop-description">
                    Explore products from independent vendors,
                    emerging brands and creators across the StoreX marketplace.
                </p>

            </div>


            <div class="shop-search">

                <span class="shop-search-icon">⌕</span>

                <input
                    type="text"
                    id="shopSearch"
                    placeholder="Search products..."
                >

            </div>

        </div>


        <div class="row g-5">

            <!-- SIDEBAR -->

            <div class="col-lg-3">

                <aside class="shop-sidebar">

                    <div class="filter-group">

                        <div class="filter-heading">
                            <span>CATEGORY</span>
                            <span>−</span>
                        </div>

                        <div class="filter-options">

                            <label class="filter-option">
                                <input type="checkbox" value="technology" class="category-filter">
                                <span>Technology</span>
                                <small>24</small>
                            </label>

                            <label class="filter-option">
                                <input type="checkbox" value="fashion" class="category-filter">
                                <span>Fashion</span>
                                <small>18</small>
                            </label>

                            <label class="filter-option">
                                <input type="checkbox" value="lifestyle" class="category-filter">
                                <span>Lifestyle</span>
                                <small>16</small>
                            </label>

                            <label class="filter-option">
                                <input type="checkbox" value="accessories" class="category-filter">
                                <span>Accessories</span>
                                <small>12</small>
                            </label>

                        </div>

                    </div>


                    <div class="filter-group">

                        <div class="filter-heading">
                            <span>PRICE RANGE</span>
                            <span>−</span>
                        </div>

                        <div class="price-values">
                            <span>$0</span>
                            <span>$500+</span>
                        </div>

                        <input
                            type="range"
                            class="form-range"
                            min="0"
                            max="500"
                            value="500"
                            id="priceFilter"
                        >

                        <div class="selected-price">
                            Up to $<span id="priceValue">500</span>
                        </div>

                    </div>


                    <div class="filter-group">

                        <div class="filter-heading">
                            <span>RATING</span>
                            <span>−</span>
                        </div>

                        <div class="rating-options">

                            <label class="rating-option">
                                <input type="radio" name="rating" value="4">
                                <span class="stars">★★★★☆</span>
                                <small>& up</small>
                            </label>

                            <label class="rating-option">
                                <input type="radio" name="rating" value="3">
                                <span class="stars">★★★☆☆</span>
                                <small>& up</small>
                            </label>

                        </div>

                    </div>


                    <button type="button" class="shop-reset" id="resetFilters">
                        Reset Filters
                        <span>↻</span>
                    </button>

                </aside>

            </div>


            <!-- PRODUCTS -->

            <div class="col-lg-9">

                <div class="shop-products-header">

                    <div>
                        <span class="products-count">
                            Showing <strong>8</strong> products
                        </span>
                    </div>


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


                <div class="row g-4" id="shopProductGrid">

                    @php
                        $shopProducts = [
                            ['name' => 'Aero Wireless Headphones', 'slug' => 'aero-wireless-headphones', 'cat' => 'technology', 'price' => 129, 'rating' => 4.9, 'img' => 'aero wireless headphones.jpg', 'badge' => 'NEW', 'page' => 1],
                            ['name' => 'Nova Essential Jacket', 'slug' => 'nova-essential-jacket', 'cat' => 'fashion', 'price' => 89, 'rating' => 4.8, 'img' => 'nova essential jacket.jpg', 'badge' => 'TRENDING', 'page' => 1],
                            ['name' => 'Vertex Smart Lamp', 'slug' => 'vertex-smart-lamp', 'cat' => 'lifestyle', 'price' => 64, 'rating' => 4.7, 'img' => 'vertex smart lamp.jpg', 'badge' => "EDITOR'S PICK", 'page' => 1],
                            ['name' => 'Studio Leather Bag', 'slug' => 'studio-leather-bag', 'cat' => 'accessories', 'price' => 149, 'rating' => 4.9, 'img' => 'Studio Leather Bag.jpg', 'badge' => 'POPULAR', 'page' => 1],
                            ['name' => 'Pulse Smart Watch', 'slug' => 'pulse-smart-watch', 'cat' => 'technology', 'price' => 199, 'rating' => 4.8, 'img' => 'Pulse Smart Watch.jpg', 'badge' => 'NEW', 'page' => 1],
                            ['name' => 'Urban Essential Coat', 'slug' => 'urban-essential-coat', 'cat' => 'fashion', 'price' => 119, 'rating' => 4.6, 'img' => 'Urban Essential Coat.jpg', 'badge' => 'FEATURED', 'page' => 1],
                            ['name' => 'Aura Desk Light', 'slug' => 'aura-desk-light', 'cat' => 'lifestyle', 'price' => 79, 'rating' => 4.5, 'img' => 'Aura Desk Light.jpg', 'badge' => 'NEW', 'page' => 1],
                            ['name' => 'Metro Leather Carryall', 'slug' => 'metro-leather-carryall', 'cat' => 'accessories', 'price' => 179, 'rating' => 4.8, 'img' => 'Metro Leather Carryall.jpg', 'badge' => 'BESTSELLER', 'page' => 1],
                            ['name' => 'Lumen Pro Speaker', 'slug' => 'lumen-pro-speaker', 'cat' => 'technology', 'price' => 249, 'rating' => 4.9, 'img' => 'Lumen Pro Speaker.jpg', 'badge' => 'NEW', 'page' => 2],
                            ['name' => 'Sienna Knit Sweater', 'slug' => 'sienna-knit-sweater', 'cat' => 'fashion', 'price' => 139, 'rating' => 4.7, 'img' => 'Sienna Knit Sweater.jpg', 'badge' => 'TRENDING', 'page' => 2],
                            ['name' => 'Cove Wall Sconce', 'slug' => 'cove-wall-sconce', 'cat' => 'lifestyle', 'price' => 89, 'rating' => 4.6, 'img' => 'Cove Wall Sconce.jpg', 'badge' => "EDITOR'S PICK", 'page' => 2],
                            ['name' => 'Nomad Card Holder', 'slug' => 'nomad-card-holder', 'cat' => 'accessories', 'price' => 99, 'rating' => 4.8, 'img' => 'Nomad Card Holder.jpg', 'badge' => 'POPULAR', 'page' => 2],
                            ['name' => 'Orbit Bluetooth Speaker', 'slug' => 'orbit-bluetooth-speaker', 'cat' => 'technology', 'price' => 179, 'rating' => 4.7, 'img' => 'Orbit Bluetooth Speaker.jpg', 'badge' => 'NEW', 'page' => 2],
                            ['name' => 'Cashmere Wrap Coat', 'slug' => 'cashmere-wrap-coat', 'cat' => 'fashion', 'price' => 159, 'rating' => 4.9, 'img' => 'Cashmere Wrap Coat.jpg', 'badge' => 'FEATURED', 'page' => 2],
                            ['name' => 'Terra Ceramic Vase', 'slug' => 'terra-ceramic-vase', 'cat' => 'lifestyle', 'price' => 119, 'rating' => 4.5, 'img' => 'Terra Ceramic Vase.jpg', 'badge' => 'NEW', 'page' => 2],
                            ['name' => 'Atlas Laptop Sleeve', 'slug' => 'atlas-laptop-sleeve', 'cat' => 'accessories', 'price' => 219, 'rating' => 4.8, 'img' => 'Atlas Laptop Sleeve.jpg', 'badge' => 'BESTSELLER', 'page' => 2],
                            ['name' => 'Zenith Noise Cancelling Earbuds', 'slug' => 'zenith-noise-cancelling-earbuds', 'cat' => 'technology', 'price' => 299, 'rating' => 4.9, 'img' => 'Zenith Noise Cancelling Earbuds.jpg', 'badge' => 'NEW', 'page' => 3],
                            ['name' => 'Rust Denim Jacket', 'slug' => 'rust-denim-jacket', 'cat' => 'fashion', 'price' => 99, 'rating' => 4.7, 'img' => 'Rust Denim Jacket.jpg', 'badge' => 'TRENDING', 'page' => 3],
                            ['name' => 'Haven Accent Chair', 'slug' => 'haven-accent-chair', 'cat' => 'lifestyle', 'price' => 189, 'rating' => 4.6, 'img' => 'Haven Accent Chair.jpg', 'badge' => "EDITOR'S PICK", 'page' => 3],
                            ['name' => 'Lune Silk Scarf', 'slug' => 'lune-silk-scarf', 'cat' => 'accessories', 'price' => 129, 'rating' => 4.8, 'img' => 'Lune Silk Scarf.jpg', 'badge' => 'POPULAR', 'page' => 3],
                            ['name' => 'Flux Wireless Charger', 'slug' => 'flux-wireless-charger', 'cat' => 'technology', 'price' => 159, 'rating' => 4.7, 'img' => 'Flux Wireless Charger.jpg', 'badge' => 'NEW', 'page' => 3],
                            ['name' => 'Mira Linen Shirt', 'slug' => 'mira-linen-shirt', 'cat' => 'fashion', 'price' => 189, 'rating' => 4.9, 'img' => 'Mira Linen Shirt.jpg', 'badge' => 'FEATURED', 'page' => 3],
                            ['name' => 'Echo Aroma Diffuser', 'slug' => 'echo-aroma-diffuser', 'cat' => 'lifestyle', 'price' => 69, 'rating' => 4.5, 'img' => 'Echo Aroma Diffuser.jpg', 'badge' => 'NEW', 'page' => 3],
                            ['name' => 'Vega Travel Backpack', 'slug' => 'vega-travel-backpack', 'cat' => 'accessories', 'price' => 199, 'rating' => 4.8, 'img' => 'Vega Travel Backpack.jpg', 'badge' => 'BESTSELLER', 'page' => 3],
                        ];
                    @endphp


                    @foreach($shopProducts as $p)

                        @php
                            $dbProduct = \App\Models\Product::where('slug', $p['slug'])->first();
                            $productId = $dbProduct->id ?? null;

                            $inWishlist = auth()->check() && $productId
                                ? auth()->user()->wishlists()->where('product_id', $productId)->exists()
                                : false;
                        @endphp

                        <div
                            class="col-md-6 col-xl-4 shop-product-item"
                            data-page="{{ $p['page'] }}"
                            data-category="{{ $p['cat'] }}"
                            data-price="{{ $p['price'] }}"
                            data-rating="{{ $p['rating'] }}"
                            data-name="{{ $p['name'] }}"
                        >

                            <div class="product-card" data-product-url="{{ route('product.show', $p['slug']) }}">

                                <div class="product-image">

                                    <span class="product-badge">{{ $p['badge'] }}</span>

                                    @if($productId)
                                        <button
                                            class="product-wishlist wishlist-toggle-btn @if($inWishlist) product-wishlist-active @endif"
                                            type="button"
                                            data-product-id="{{ $productId }}"
                                            title="Wishlist"
                                        >
                                            {{ $inWishlist ? '♥' : '♡' }}
                                        </button>
                                    @else
                                        <button class="product-wishlist" type="button">♡</button>
                                    @endif

                                    <img
                                        src="{{ asset('images/shop/' . $p['img']) }}"
                                        alt="{{ $p['name'] }}"
                                        class="product-real-image"
                                    >

                                </div>


                                <div class="product-info">

                                    <span class="product-category">
                                        {{ strtoupper($p['cat']) }}
                                    </span>

                                    <h3>{{ $p['name'] }}</h3>

                                    <div class="product-rating">
                                        <span>★★★★★</span>
                                        <small>{{ $p['rating'] }}</small>
                                    </div>


                                    <div class="product-bottom">

                                        <strong>${{ number_format($p['price'], 2) }}</strong>

                                        @if($productId)
                                            <button
                                                class="product-cart add-to-cart-btn"
                                                type="button"
                                                data-product-id="{{ $productId }}"
                                            >
                                                +
                                            </button>
                                        @else
                                            <button class="product-cart" type="button">+</button>
                                        @endif

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>


                <div class="shop-empty" id="shopEmpty">

                    <div class="shop-empty-icon">⌕</div>

                    <h3>Nothing found.</h3>
                    <p>Try changing your search or filters.</p>

                </div>


                <div class="shop-pagination" id="shopPagination">

                    <button type="button" class="pagination-active" data-page="1">01</button>
                    <button type="button" data-page="2">02</button>
                    <button type="button" data-page="3">03</button>
                    <button type="button" data-page="next">→</button>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection