@extends('layouts.app')

@section('title', 'About — StoreX')

@section('content')

<!-- =========================================
     ABOUT PAGE
========================================= -->

<section class="storex-about">

    <!-- HERO -->

    <div class="about-hero">

        <div class="about-hero-glow about-hero-glow-one"></div>
        <div class="about-hero-glow about-hero-glow-two"></div>


        <div class="container">

            <div class="about-hero-content">

                <span class="section-label">
                    OUR STORY
                </span>

                <h1 class="about-hero-title">
                    Built for people
                    <br>
                    who <span>discover.</span>
                </h1>

                <p class="about-hero-description">
                    StoreX is a marketplace built around a simple idea:
                    shopping should feel like discovery, not noise.
                    We bring together independent vendors and
                    carefully chosen products in one refined experience.
                </p>

            </div>

        </div>

    </div>


    <!-- STATS -->

    <div class="container">

        <div class="about-stats">

            <div class="about-stat">

                <strong>
                    1.2K+
                </strong>

                <span>
                    Products
                </span>

            </div>

            <div class="about-stat">

                <strong>
                    80+
                </strong>

                <span>
                    Vendors
                </span>

            </div>

            <div class="about-stat">

                <strong>
                    24K+
                </strong>

                <span>
                    Customers
                </span>

            </div>

            <div class="about-stat">

                <strong>
                    4.9
                </strong>

                <span>
                    Avg Rating
                </span>

            </div>

        </div>

    </div>


    <!-- MISSION -->

    <div class="container">

        <div class="about-mission">

            <div class="about-mission-text">

                <span class="section-label">
                    OUR MISSION
                </span>

                <h2>
                    A marketplace
                    <br>
                    <span>reimagined.</span>
                </h2>

                <p>
                    Traditional marketplaces prioritize volume over
                    quality. We started StoreX because we believed
                    there was a better way — a marketplace that
                    puts curation, trust, and experience first.
                </p>

                <p>
                    Every vendor on StoreX is verified. Every product
                    is chosen with intention. And every interaction
                    is designed to feel effortless.
                </p>

            </div>


            <div class="about-mission-image">

                <img
                    src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=85"
                    alt="StoreX Mission"
                >

            </div>

        </div>

    </div>


    <!-- VALUES -->

    <div class="container">

        <div class="about-values-header">

            <span class="section-label">
                WHAT WE BELIEVE
            </span>

            <h2>
                Our <span>values.</span>
            </h2>

        </div>


        <div class="about-values">


            <div class="about-value">

                <div class="about-value-icon">
                    ✦
                </div>

                <h3>
                    Curated Discovery
                </h3>

                <p>
                    We don't flood you with options.
                    We surface what matters.
                </p>

            </div>


            <div class="about-value">

                <div class="about-value-icon">
                    ◇
                </div>

                <h3>
                    Trusted Vendors
                </h3>

                <p>
                    Every seller is verified and
                    held to a high standard.
                </p>

            </div>


            <div class="about-value">

                <div class="about-value-icon">
                    ✓
                </div>

                <h3>
                    Secure Experience
                </h3>

                <p>
                    From checkout to delivery,
                    every step is protected.
                </p>

            </div>


            <div class="about-value">

                <div class="about-value-icon">
                    ↗
                </div>

                <h3>
                    Independent Spirit
                </h3>

                <p>
                    We champion brands that do
                    things their own way.
                </p>

            </div>

        </div>

    </div>


    <!-- CTA -->

    <div class="container">

        <div class="about-cta">

            <div>

                <h3>
                    Ready to start discovering?
                </h3>

                <p>
                    Explore the StoreX marketplace.
                </p>

            </div>

            <a href="{{ route('shop') }}" class="btn-storex">
                Explore Store
                <span>
                    →
                </span>
            </a>

        </div>

    </div>

</section>

@endsection