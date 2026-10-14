<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Vendor Dashboard — StoreX')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/storex.css') }}">

    @stack('styles')
</head>

<body class="vendor-body-dark">

@php
    $vendorUser = auth()->user();
    $currentVendor = \App\Models\Vendor::where('user_id', $vendorUser->id ?? 0)->first();

    $vendorName = $currentVendor->store_name ?? ($vendorUser->name ?? 'Vendor');
    $vendorSlug = $currentVendor->slug ?? '';
    $vendorInitials = strtoupper(substr($vendorName, 0, 2));

    $vendorProductsCount = $currentVendor ? $currentVendor->products()->count() : 0;
    $vendorOrdersCount = $currentVendor
        ? \App\Models\OrderItem::where('vendor_id', $currentVendor->id)->distinct('order_id')->count('order_id')
        : 0;
@endphp

<div class="vd-layout">

    {{-- TOPBAR --}}
    <header class="vd-topbar">

        <div class="vd-topbar-left">
            <button type="button" class="vd-menu-toggle" id="vdMenuToggle">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>

            <a href="{{ route('vendor.overview') }}" class="vd-logo">
                STORE<span>X</span>
                <small>Vendor</small>
            </a>
        </div>


        <div class="vd-topbar-right">

            {{-- SEARCH FORM --}}
            <form method="GET" action="{{ route('vendor.products') }}" class="vd-search">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input
                    type="text"
                    name="search"
                    placeholder="Search products..."
                    value="{{ request('search') }}"
                >
            </form>

            <button type="button" class="vd-topbar-icon" title="Notifications">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            </button>

            <div class="vd-topbar-user">
                <div class="vd-topbar-avatar">
                    @if($vendorUser->avatar)
                        <img src="{{ asset('storage/' . $vendorUser->avatar) }}" alt="{{ $vendorName }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;display:block;">
                    @else
                        {{ $vendorInitials }}
                    @endif
                </div>
                <div class="vd-topbar-user-info">
                    <strong>{{ $vendorName }}</strong>
                    <small>Vendor</small>
                </div>
            </div>

        </div>

    </header>


    {{-- SIDEBAR --}}
    <aside class="vd-sidebar" id="vdSidebar">

        <div class="vd-sidebar-inner">

            <span class="vd-nav-section">DASHBOARD</span>

            <a href="{{ route('vendor.overview') }}" class="vd-nav-link @if(request()->routeIs('vendor.overview')) active @endif">
                <span class="vd-nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                </span>
                Overview
            </a>

            <a href="{{ route('vendor.products') }}" class="vd-nav-link @if(request()->routeIs('vendor.products*')) active @endif">
                <span class="vd-nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </span>
                Products
                @if($vendorProductsCount > 0)
                    <span class="vd-nav-badge">{{ $vendorProductsCount }}</span>
                @endif
            </a>

            <a href="{{ route('vendor.orders') }}" class="vd-nav-link @if(request()->routeIs('vendor.orders')) active @endif">
                <span class="vd-nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </span>
                Orders
                @if($vendorOrdersCount > 0)
                    <span class="vd-nav-badge">{{ $vendorOrdersCount }}</span>
                @endif
            </a>


            <span class="vd-nav-section">INSIGHTS</span>

            <a href="{{ route('vendor.analytics') }}" class="vd-nav-link @if(request()->routeIs('vendor.analytics')) active @endif">
                <span class="vd-nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                </span>
                Analytics
            </a>

            <a href="{{ route('vendor.payouts') }}" class="vd-nav-link @if(request()->routeIs('vendor.payouts')) active @endif">
                <span class="vd-nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
                Payouts
            </a>


            <span class="vd-nav-section">SETTINGS</span>

            <a href="{{ route('vendor.settings') }}" class="vd-nav-link @if(request()->routeIs('vendor.settings')) active @endif">
                <span class="vd-nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                </span>
                Store Settings
            </a>


            <span class="vd-nav-section">SUPPORT</span>

            @if($vendorSlug)
                <a href="{{ route('vendors.show', $vendorSlug) }}" class="vd-nav-link" target="_blank">
                    <span class="vd-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </span>
                    View Store
                </a>
            @endif

            <a href="{{ route('home') }}" class="vd-nav-link">
                <span class="vd-nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                </span>
                Back to Store
            </a>

            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="vd-nav-link vd-nav-logout" style="width: 100%; background: transparent; border: none; text-align: left; cursor: pointer;">
                    <span class="vd-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    </span>
                    Logout
                </button>
            </form>

        </div>

    </aside>


    {{-- MAIN --}}
    <main class="vd-main">

        <div class="vd-content">

            @if(session('success'))
                <div style="margin-bottom: 20px; padding: 14px 18px; border-radius: 10px; background: rgba(13,148,136,0.15); border: 1px solid rgba(13,148,136,0.4); color: #5eead4; font-size: 0.9rem;">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="margin-bottom: 20px; padding: 14px 18px; border-radius: 10px; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; font-size: 0.9rem;">
                    ✕ {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </div>

    </main>

</div>

<div class="vd-overlay" id="vdOverlay"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>window.csrfToken = "{{ csrf_token() }}";</script>
<script src="{{ asset('js/storex.js') }}"></script>

<script>
    document.getElementById('vdMenuToggle')?.addEventListener('click', function() {
        document.getElementById('vdSidebar')?.classList.toggle('vd-sidebar-open');
        document.getElementById('vdOverlay')?.classList.toggle('vd-overlay-show');
    });
    document.getElementById('vdOverlay')?.addEventListener('click', function() {
        document.getElementById('vdSidebar')?.classList.remove('vd-sidebar-open');
        document.getElementById('vdOverlay')?.classList.remove('vd-overlay-show');
    });
</script>

@stack('scripts')

</body>
</html>