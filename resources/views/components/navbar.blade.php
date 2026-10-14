@php
    $navUser = auth()->user();
    $navName = $navUser->name ?? '';
    $navInitials = $navUser ? strtoupper(substr($navName, 0, 1)) : 'U';

    $navWishlistCount = $navUser ? $navUser->wishlists()->count() : 0;
    $navCartCount = $navUser ? $navUser->cartItems()->sum('quantity') : 0;

    // Vendor logo (agar vendor hai)
    $navVendor = null;
    if ($navUser && $navUser->role === 'vendor') {
        $navVendor = \App\Models\Vendor::where('user_id', $navUser->id)->first();
    }

    // Avatar source — vendor logo or user avatar
    $navAvatarSrc = null;
    if ($navVendor && $navVendor->image) {
        $navAvatarSrc = asset('storage/' . $navVendor->image);
    } elseif ($navUser && $navUser->avatar) {
        $navAvatarSrc = asset('storage/' . $navUser->avatar);
    }
@endphp

<nav class="navbar navbar-expand-lg storex-navbar" id="storexNavbarMain">
    <div class="container">

        <a class="navbar-brand storex-logo" href="{{ route('home') }}">
            STORE<span>X</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#storexNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="storexNavbar">

            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('shop')) active @endif" href="{{ route('shop') }}">Shop</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('categories*')) active @endif" href="{{ route('categories') }}">Categories</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('vendors*')) active @endif" href="{{ route('vendors') }}">Vendors</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('about')) active @endif" href="{{ route('about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('contact')) active @endif" href="{{ route('contact') }}">Contact</a></li>
            </ul>

            <div class="d-flex align-items-center gap-3">

                {{-- WISHLIST (sirf customer ke liye) --}}
                @auth
                    @if($navUser->role === 'customer')
                        <a href="{{ route('dashboard.wishlist') }}" class="storex-icon" title="Wishlist">
                            ♡
                            @if($navWishlistCount > 0)
                                <span class="storex-icon-badge">{{ $navWishlistCount }}</span>
                            @endif
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="storex-icon" title="Wishlist">♡</a>
                @endauth

                {{-- CART (sirf customer ke liye) --}}
                @auth
                    @if($navUser->role === 'customer')
                        <a href="{{ route('cart') }}" class="storex-icon" title="Cart">
                            🛒
                            @if($navCartCount > 0)
                                <span class="storex-icon-badge storex-cart-count">{{ $navCartCount }}</span>
                            @endif
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="storex-icon" title="Cart">🛒</a>
                @endauth


                {{-- AUTH --}}
                @auth

                    <div class="storex-user-dropdown" id="storexUserDropdown">

                        <button type="button" class="storex-user-btn" id="storexUserBtn">
                            <span class="storex-user-avatar">
                                @if($navAvatarSrc)
                                    <img src="{{ $navAvatarSrc }}" alt="{{ $navName }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;display:block;">
                                @else
                                    {{ $navInitials }}
                                @endif
                            </span>
                            <span class="storex-user-name">{{ $navName }}</span>
                            <span class="storex-user-caret">▾</span>
                        </button>

                        <div class="storex-user-menu" id="storexUserMenu">

                            <div class="storex-user-menu-header">
                                <strong>{{ $navName }}</strong>
                                <small>{{ $navUser->email }}</small>
                            </div>

                            @if($navUser->role === 'admin')

                                <a href="{{ route('admin.overview') }}" class="storex-user-menu-item">
                                    <span>◈</span> Dashboard
                                </a>

                                <a href="{{ route('admin.settings') }}" class="storex-user-menu-item">
                                    <span>◉</span> My Profile
                                </a>

                                <div class="storex-user-menu-divider"></div>

                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="storex-user-menu-item storex-user-menu-logout"
                                        style="width: 100%; background: transparent; border: none; text-align: left; cursor: pointer;">
                                        <span>⏻</span> Logout
                                    </button>
                                </form>

                            @elseif($navUser->role === 'vendor')

                                <a href="{{ route('vendor.overview') }}" class="storex-user-menu-item">
                                    <span>◈</span> Dashboard
                                </a>

                                <a href="{{ route('vendor.settings') }}" class="storex-user-menu-item">
                                    <span>◉</span> My Profile
                                </a>

                                <div class="storex-user-menu-divider"></div>

                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="storex-user-menu-item storex-user-menu-logout"
                                        style="width: 100%; background: transparent; border: none; text-align: left; cursor: pointer;">
                                        <span>⏻</span> Logout
                                    </button>
                                </form>

                            @else

                                <a href="{{ route('dashboard.overview') }}" class="storex-user-menu-item">
                                    <span>◈</span> Dashboard
                                </a>

                                <a href="{{ route('dashboard.orders') }}" class="storex-user-menu-item">
                                    <span>▤</span> My Orders
                                </a>

                                <a href="{{ route('dashboard.wishlist') }}" class="storex-user-menu-item">
                                    <span>♡</span> Wishlist
                                </a>

                                <a href="{{ route('dashboard.addresses') }}" class="storex-user-menu-item">
                                    <span>⌂</span> Addresses
                                </a>

                                <a href="{{ route('dashboard.profile') }}" class="storex-user-menu-item">
                                    <span>◉</span> Profile Settings
                                </a>

                                <div class="storex-user-menu-divider"></div>

                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="storex-user-menu-item storex-user-menu-logout"
                                        style="width: 100%; background: transparent; border: none; text-align: left; cursor: pointer;">
                                        <span>⏻</span> Logout
                                    </button>
                                </form>

                            @endif

                        </div>

                    </div>

                @else

                    <a href="{{ route('register') }}" class="storex-register-link">Register</a>
                    <a href="{{ route('login') }}" class="storex-login">Login</a>

                @endauth

            </div>

        </div>
    </div>
</nav>