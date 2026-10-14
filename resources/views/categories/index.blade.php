@extends('layouts.app')

@section('title', 'Categories — StoreX')

@section('content')

<section class="storex-categories-page">

    <div class="container">

        <div class="categories-header">

            <div>

                <span class="section-label">
                    EXPLORE STOREX
                </span>

                <h1 class="categories-title">
                    Browse by
                    <span>category.</span>
                </h1>

                <p class="categories-description">
                    Find exactly what you're looking for across
                    our curated marketplace categories.
                </p>

            </div>

        </div>


        <div class="categories-grid">

            {{-- TECHNOLOGY --}}
            <a href="{{ route('categories.show', 'technology') }}" class="category-block category-block-tech">

                <div class="category-block-image">

                    <img
                        src="{{ asset('images/categories/technology.jpg') }}"
                        alt="Technology"
                    >

                    <div class="category-block-overlay"></div>

                </div>


                <div class="category-block-content">

                    <span class="category-block-number">01</span>

                    <div class="category-block-info">

                        <span class="category-block-mini">DISCOVER</span>

                        <h2>Technology</h2>

                        <p>Smart products for a smarter life.</p>

                        <span class="category-block-count">24 Products</span>

                    </div>

                    <span class="category-block-arrow">→</span>

                </div>

            </a>


            {{-- FASHION --}}
            <a href="{{ route('categories.show', 'fashion') }}" class="category-block category-block-fashion">

                <div class="category-block-image">

                    <img
                        src="{{ asset('images/categories/fashion.jpg') }}"
                        alt="Fashion"
                    >

                    <div class="category-block-overlay"></div>

                </div>


                <div class="category-block-content">

                    <span class="category-block-number">02</span>

                    <div class="category-block-info">

                        <span class="category-block-mini">EXPRESS</span>

                        <h2>Fashion</h2>

                        <p>Style that speaks before you do.</p>

                        <span class="category-block-count">18 Products</span>

                    </div>

                    <span class="category-block-arrow">→</span>

                </div>

            </a>


            {{-- LIFESTYLE --}}
            <a href="{{ route('categories.show', 'lifestyle') }}" class="category-block category-block-lifestyle">

                <div class="category-block-image">

                    <img
                        src="{{ asset('images/categories/lifestyle.jpg') }}"
                        alt="Lifestyle"
                    >

                    <div class="category-block-overlay"></div>

                </div>


                <div class="category-block-content">

                    <span class="category-block-number">03</span>

                    <div class="category-block-info">

                        <span class="category-block-mini">LIVE</span>

                        <h2>Lifestyle</h2>

                        <p>Products designed around you.</p>

                        <span class="category-block-count">16 Products</span>

                    </div>

                    <span class="category-block-arrow">→</span>

                </div>

            </a>


            {{-- ACCESSORIES --}}
            <a href="{{ route('categories.show', 'accessories') }}" class="category-block category-block-accessories">

                <div class="category-block-image">

                    <img
                        src="{{ asset('images/products/studio-leather-bag.png') }}"
                        alt="Accessories"
                    >

                    <div class="category-block-overlay"></div>

                </div>


                <div class="category-block-content">

                    <span class="category-block-number">04</span>

                    <div class="category-block-info">

                        <span class="category-block-mini">CARRY</span>

                        <h2>Accessories</h2>

                        <p>Details that complete the look.</p>

                        <span class="category-block-count">12 Products</span>

                    </div>

                    <span class="category-block-arrow">→</span>

                </div>

            </a>

        </div>


        <div class="categories-cta">

            <div>

                <h3>Can't find what you're looking for?</h3>

                <p>Explore the full marketplace with powerful filters.</p>

            </div>

            <a href="{{ route('shop') }}" class="btn-storex">
                Browse All Products
                <span>→</span>
            </a>

        </div>

    </div>

</section>

@endsection