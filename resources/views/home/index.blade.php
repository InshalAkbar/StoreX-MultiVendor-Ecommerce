@extends('layouts.app')

@section('title', 'StoreX — The Marketplace Reimagined')

@section('body-class', 'storex-home-body')

@section('content')

<!-- HERO -->

<section class="storex-hero">

    <div class="hero-glow hero-glow-one"></div>
    <div class="hero-glow hero-glow-two"></div>

    <div class="container">

        <div class="row align-items-center hero-row">

            <div class="col-lg-6">

                <div class="hero-content">

                    <span class="hero-eyebrow">
                        THE NEXT GENERATION MARKETPLACE
                    </span>

                    <h1 class="hero-title">
                        Discover.
                        <br>
                        <span>Experience.</span>
                        <br>
                        Own.
                    </h1>

                    <p class="hero-description">
                        A marketplace built for people who don't just shop,
                        but discover things worth having.
                    </p>

                    <div class="hero-actions">

                        <a href="{{ route('shop') }}" class="btn-storex">
                            Explore Store
                            <span>→</span>
                        </a>

                        <a href="{{ route('vendors') }}" class="hero-link">
                            Discover Vendors
                        </a>

                    </div>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="hero-visual">

                    <div class="hero-image-card hero-image-one">
                        <img src="{{ asset('images/products/aero-wireless-headphones.png') }}" alt="Aero Wireless Headphones">
                    </div>

                    <div class="hero-image-card hero-image-two">
                        <img src="{{ asset('images/products/nova-essential-jacket.png') }}" alt="Nova Essential Jacket">
                    </div>

                    <div class="hero-image-card hero-image-three">
                        <img src="{{ asset('images/products/vertex-smart-lamp.png') }}" alt="Vertex Smart Lamp">
                    </div>

                    <div class="hero-image-card hero-image-four">
                        <img src="{{ asset('images/products/studio-leather-bag.png') }}" alt="Studio Leather Bag">
                    </div>

                    <div class="hero-image-card hero-image-five">
                        <img src="{{ asset('images/categories/lifestyle.jpg') }}" alt="StoreX Lifestyle">
                    </div>

                    <div class="hero-visual-glow"></div>

                </div>

            </div>

        </div>

    </div>


    <div class="hero-scroll">
        <span>SCROLL TO EXPLORE</span>
        <div class="scroll-line"></div>
    </div>

</section>


<!-- CATEGORIES -->

<section class="storex-section storex-categories">

    <div class="container">

        <div class="section-heading">

            <div>

                <span class="section-label">EXPLORE</span>

                <h2>
                    Find your <span>world.</span>
                </h2>

                <p>
                    Explore categories curated for every kind of lifestyle.
                </p>

            </div>

            <a href="{{ route('categories') }}" class="section-link">
                View all categories →
            </a>

        </div>


        <div class="row g-4">

            <div class="col-lg-4">

                <a href="{{ route('categories.show', 'technology') }}" class="category-card category-tech">

                    <img src="{{ asset('images/categories/technology.jpg') }}" alt="Technology" class="category-image">

                    <div class="category-overlay"></div>

                    <div class="category-number">01</div>

                    <div class="category-content">

                        <span class="category-mini">DISCOVER</span>

                        <h3>Technology</h3>

                        <p>Smart products for a smarter life.</p>

                    </div>

                    <div class="category-arrow">→</div>

                </a>

            </div>


            <div class="col-lg-4">

                <a href="{{ route('categories.show', 'fashion') }}" class="category-card category-fashion">

                    <img src="{{ asset('images/categories/fashion.jpg') }}" alt="Fashion" class="category-image">

                    <div class="category-overlay"></div>

                    <div class="category-number">02</div>

                    <div class="category-content">

                        <span class="category-mini">EXPRESS</span>

                        <h3>Fashion</h3>

                        <p>Style that speaks before you do.</p>

                    </div>

                    <div class="category-arrow">→</div>

                </a>

            </div>


            <div class="col-lg-4">

                <a href="{{ route('categories.show', 'lifestyle') }}" class="category-card category-lifestyle">

                    <img src="{{ asset('images/categories/lifestyle.jpg') }}" alt="Lifestyle" class="category-image">

                    <div class="category-overlay"></div>

                    <div class="category-number">03</div>

                    <div class="category-content">

                        <span class="category-mini">LIVE</span>

                        <h3>Lifestyle</h3>

                        <p>Products designed around you.</p>

                    </div>

                    <div class="category-arrow">→</div>

                </a>

            </div>

        </div>

    </div>

</section>


<!-- FEATURED PRODUCTS -->

<section class="storex-section storex-products">

    <div class="container">

        <div class="section-heading">

            <div>

                <span class="section-label">CURATED FOR YOU</span>

                <h2>
                    Featured <span>products.</span>
                </h2>

                <p>
                    Discover products selected from the StoreX marketplace.
                </p>

            </div>

            <a href="{{ route('shop') }}" class="section-link">
                View all products →
            </a>

        </div>


        <div class="row g-4">

            <!-- PRODUCT 01 — Aurora -->

            <div class="col-md-6 col-lg-3">

                <div class="product-card" data-product-url="{{ route('product.show', 'aurora-studio-headphones') }}">

                    <div class="product-image product-image-one">

                        <span class="product-badge">NEW</span>

                        <button class="product-wishlist" type="button">♡</button>

                        <img
                            src="{{ asset('images/products/aero-wireless-headphones.png') }}"
                            alt="Aurora Studio Headphones"
                            class="product-real-image"
                        >

                    </div>

                    <div class="product-info">

                        <span class="product-category">AUDIO</span>

                        <h3>Aurora Studio Headphones</h3>

                        <div class="product-rating">

                            <span>★★★★★</span>

                            <small>4.9</small>

                        </div>

                        <div class="product-bottom">

                            <strong>$189.00</strong>

                            <button class="product-cart" type="button">+</button>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PRODUCT 02 — Alpine -->

            <div class="col-md-6 col-lg-3">

                <div class="product-card" data-product-url="{{ route('product.show', 'alpine-wool-coat') }}">

                    <div class="product-image product-image-two">

                        <span class="product-badge">TRENDING</span>

                        <button class="product-wishlist" type="button">♡</button>

                        <img
                            src="{{ asset('images/products/nova-essential-jacket.png') }}"
                            alt="Alpine Wool Coat"
                            class="product-real-image"
                        >

                    </div>

                    <div class="product-info">

                        <span class="product-category">OUTERWEAR</span>

                        <h3>Alpine Wool Coat</h3>

                        <div class="product-rating">

                            <span>★★★★★</span>

                            <small>4.8</small>

                        </div>

                        <div class="product-bottom">

                            <strong>$219.00</strong>

                            <button class="product-cart" type="button">+</button>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PRODUCT 03 — Ember -->

            <div class="col-md-6 col-lg-3">

                <div class="product-card" data-product-url="{{ route('product.show', 'ember-table-lamp') }}">

                    <div class="product-image product-image-three">

                        <span class="product-badge">EDITOR'S PICK</span>

                        <button class="product-wishlist" type="button">♡</button>

                        <img
                            src="{{ asset('images/products/vertex-smart-lamp.png') }}"
                            alt="Ember Table Lamp"
                            class="product-real-image"
                        >

                    </div>

                    <div class="product-info">

                        <span class="product-category">HOME</span>

                        <h3>Ember Table Lamp</h3>

                        <div class="product-rating">

                            <span>★★★★★</span>

                            <small>4.7</small>

                        </div>

                        <div class="product-bottom">

                            <strong>$84.00</strong>

                            <button class="product-cart" type="button">+</button>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PRODUCT 04 — Voyager -->

            <div class="col-md-6 col-lg-3">

                <div class="product-card" data-product-url="{{ route('product.show', 'voyager-leather-satchel') }}">

                    <div class="product-image product-image-four">

                        <span class="product-badge">POPULAR</span>

                        <button class="product-wishlist" type="button">♡</button>

                        <img
                            src="{{ asset('images/products/studio-leather-bag.png') }}"
                            alt="Voyager Leather Satchel"
                            class="product-real-image"
                        >

                    </div>

                    <div class="product-info">

                        <span class="product-category">BAGS</span>

                        <h3>Voyager Leather Satchel</h3>

                        <div class="product-rating">

                            <span>★★★★★</span>

                            <small>4.9</small>

                        </div>

                        <div class="product-bottom">

                            <strong>$249.00</strong>

                            <button class="product-cart" type="button">+</button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- WHY STOREX -->

<section class="storex-section storex-why">

    <div class="container">

        <div class="why-layout">

            <div class="why-intro">

                <span class="section-label">THE STOREX DIFFERENCE</span>

                <h2>
                    Shopping,
                    <br>
                    <span>reimagined.</span>
                </h2>

                <p>
                    StoreX brings products, people and independent
                    vendors together in one carefully designed
                    marketplace experience.
                </p>

                <a href="{{ route('about') }}" class="btn-storex why-button">

                    Discover StoreX

                    <span>→</span>

                </a>

            </div>


            <div class="why-features">

                <div class="why-feature">

                    <div class="why-feature-number">01</div>

                    <div class="why-feature-icon">✦</div>

                    <div class="why-feature-content">

                        <h3>Curated Discovery</h3>

                        <p>
                            Find products worth your attention,
                            instead of endlessly scrolling through
                            things you don't need.
                        </p>

                    </div>

                    <div class="why-feature-arrow">↗</div>

                </div>


                <div class="why-feature">

                    <div class="why-feature-number">02</div>

                    <div class="why-feature-icon">◇</div>

                    <div class="why-feature-content">

                        <h3>Trusted Vendors</h3>

                        <p>
                            Discover independent sellers and brands
                            with products that deserve to be seen.
                        </p>

                    </div>

                    <div class="why-feature-arrow">↗</div>

                </div>


                <div class="why-feature">

                    <div class="why-feature-number">03</div>

                    <div class="why-feature-icon">✓</div>

                    <div class="why-feature-content">

                        <h3>Secure Experience</h3>

                        <p>
                            From discovery to checkout, every part of
                            the StoreX experience is designed around
                            trust and simplicity.
                        </p>

                    </div>

                    <div class="why-feature-arrow">↗</div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- FEATURED VENDORS -->

<section class="storex-section storex-vendors">

    <div class="container">

        <div class="section-heading">

            <div>

                <span class="section-label">MEET THE CREATORS</span>

                <h2>
                    Shops worth <span>knowing.</span>
                </h2>

                <p>
                    Discover independent brands and creators shaping
                    the StoreX marketplace.
                </p>

            </div>

            <a href="{{ route('vendors') }}" class="section-link">
                Explore all vendors →
            </a>

        </div>


        <div class="row g-4">

            <div class="col-md-6 col-lg-4">

                <a href="{{ route('vendors.show', 'nova-labs') }}" class="vendor-card">

                    <div class="vendor-image-wrap">

                        <img
                            src="{{ asset('images/creators/nova_lab1.jpg') }}"
                            alt="Nova Labs Technology"
                            class="vendor-real-image"
                        >

                        <div class="vendor-image-overlay"></div>

                        <div class="vendor-status">VERIFIED</div>

                        <span class="vendor-number">01</span>

                    </div>

                    <div class="vendor-info">

                        <div>

                            <span class="vendor-category">TECHNOLOGY</span>

                            <h3>Nova Labs</h3>

                            <p>Smart technology designed for modern living.</p>

                        </div>

                        <span class="vendor-arrow">↗</span>

                    </div>

                </a>

            </div>


            <div class="col-md-6 col-lg-4">

                <a href="{{ route('vendors.show', 'atelier-09') }}" class="vendor-card">

                    <div class="vendor-image-wrap">

                        <img
                            src="{{ asset('images/creators/atelier1.jpg') }}"
                            alt="Atelier 09 Fashion"
                            class="vendor-real-image"
                        >

                        <div class="vendor-image-overlay"></div>

                        <div class="vendor-status">VERIFIED</div>

                        <span class="vendor-number">02</span>

                    </div>

                    <div class="vendor-info">

                        <div>

                            <span class="vendor-category">FASHION</span>

                            <h3>Atelier 09</h3>

                            <p>Contemporary pieces made for effortless expression.</p>

                        </div>

                        <span class="vendor-arrow">↗</span>

                    </div>

                </a>

            </div>


            <div class="col-md-6 col-lg-4">

                <a href="{{ route('vendors.show', 'form-and-home') }}" class="vendor-card">

                    <div class="vendor-image-wrap">

                        <img
                            src="{{ asset('images/creators/form_and_home1.jpg') }}"
                            alt="Form and Home Lifestyle"
                            class="vendor-real-image"
                        >

                        <div class="vendor-image-overlay"></div>

                        <div class="vendor-status">VERIFIED</div>

                        <span class="vendor-number">03</span>

                    </div>

                    <div class="vendor-info">

                        <div>

                            <span class="vendor-category">LIFESTYLE</span>

                            <h3>Form & Home</h3>

                            <p>Objects and spaces designed around everyday rituals.</p>

                        </div>

                        <span class="vendor-arrow">↗</span>

                    </div>

                </a>

            </div>

        </div>

    </div>

</section>


<!-- CTA -->

<section class="storex-cta">

    <div class="storex-cta-image">

        <img
            src="{{ asset('images/categories/explore1.jpg') }}"
            alt="StoreX shopping experience"
        >

    </div>

    <div class="storex-cta-overlay"></div>

    <div class="container">

        <div class="storex-cta-content">

            <span class="section-label">YOUR NEXT DISCOVERY</span>

            <h2>
                There is always
                <br>
                <span>something new.</span>
            </h2>

            <p>
                Explore products, discover independent vendors,
                and find something that feels made for you.
            </p>

            <div class="storex-cta-actions">

                <a href="{{ route('shop') }}" class="btn-storex">
                    Start Exploring
                    <span>→</span>
                </a>

                <a href="{{ route('categories') }}" class="cta-secondary-link">
                    Browse Categories
                    <span>↗</span>
                </a>

            </div>

        </div>

    </div>

</section>

@endsection