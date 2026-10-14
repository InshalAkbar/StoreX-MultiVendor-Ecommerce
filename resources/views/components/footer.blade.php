<footer class="storex-footer">

    @if(request()->routeIs('home'))

    <!-- NEWSLETTER — ONLY ON HOMEPAGE -->

    <div class="storex-newsletter">

        <div class="container">

            <div class="newsletter-box">

                <div class="newsletter-content">

                    <span class="section-label">
                        STAY IN THE LOOP
                    </span>

                    <h2>
                        Discover what's
                        <span>next.</span>
                    </h2>

                    <p>
                        New products, emerging vendors and exclusive
                        StoreX discoveries — delivered occasionally.
                    </p>

                </div>


                <form class="newsletter-form" id="newsletterForm">

                    <input
                        type="email"
                        id="newsletterEmail"
                        placeholder="Enter your email address"
                        aria-label="Email address"
                        required
                    >

                    <button type="submit">
                        Subscribe
                        <span>→</span>
                    </button>

                </form>

            </div>


            <div class="newsletter-success" id="newsletterSuccess">

                <div class="newsletter-success-icon">✓</div>

                <strong>You're subscribed!</strong>

                <p>
                    Thanks for joining StoreX. Watch your inbox for new discoveries.
                </p>

            </div>

        </div>

    </div>

    @endif


    <!-- MAIN FOOTER -->

    <div class="container">

        <div class="footer-main">

            <div class="footer-brand">

                <a href="{{ route('home') }}" class="footer-logo">
                    STORE<span>X</span>
                </a>

                <p>
                    A marketplace built for people who don't
                    just shop, but discover things worth having.
                </p>

                <div class="footer-socials">

                    <a href="#" aria-label="Instagram">IG</a>
                    <a href="#" aria-label="Facebook">FB</a>
                    <a href="#" aria-label="X">X</a>
                    <a href="#" aria-label="LinkedIn">IN</a>

                </div>

            </div>


            <div class="footer-column">

                <h4>Marketplace</h4>

                <a href="{{ route('shop') }}">Shop</a>
                <a href="{{ route('categories') }}">Categories</a>
                <a href="{{ route('shop') }}">Featured Products</a>
                <a href="{{ route('shop') }}">New Arrivals</a>
                <a href="{{ route('vendors') }}">Vendors</a>

            </div>


            <div class="footer-column">

                <h4>Discover</h4>

                <a href="{{ route('vendors') }}">Vendors</a>
                <a href="{{ route('shop') }}">Trending</a>
                <a href="{{ route('categories') }}">Collections</a>
                <a href="{{ route('shop') }}">Best Sellers</a>
                <a href="{{ route('shop') }}">StoreX Picks</a>

            </div>


            <div class="footer-column">

                <h4>Company</h4>

                <a href="{{ route('about') }}">About StoreX</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a href="{{ route('contact') }}">Become a Vendor</a>
                <a href="{{ route('contact') }}">Help Center</a>
                <a href="{{ route('about') }}">Privacy</a>

            </div>

        </div>


        <div class="footer-bottom">

            <p>© {{ date('Y') }} StoreX. All rights reserved.</p>

            <div class="footer-bottom-links">

                <a href="{{ route('about') }}">Terms</a>
                <a href="{{ route('about') }}">Privacy</a>
                <a href="{{ route('about') }}">Cookies</a>

            </div>

            <span class="footer-location">
                Built for the next generation.
            </span>

        </div>

    </div>

</footer>