<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Vendor Dashboard — StoreX')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/storex.css') }}">

    <style>
        #vdSidebar::-webkit-scrollbar { display: none !important; width: 0 !important; height: 0 !important; }
        #vdSidebar { scrollbar-width: none !important; -ms-overflow-style: none !important; }
        body::-webkit-scrollbar { width: 8px; }
        body::-webkit-scrollbar-track { background: #0a0f1e; }
        body::-webkit-scrollbar-thumb { background: rgba(124, 58, 237, 0.4); border-radius: 4px; }
        body::-webkit-scrollbar-thumb:hover { background: rgba(124, 58, 237, 0.6); }

        #vendorDropdownMenu { opacity: 0; visibility: hidden; transform: translateY(-10px); transition: all 0.25s ease; }
        #vendorDropdownMenu.show { opacity: 1; visibility: visible; transform: translateY(0); }
    </style>

    @stack('styles')
</head>

<body style="background: #020617 !important; color: #e2e8f0; margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">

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

    // Logo source
    $logoSrc = null;
    if ($currentVendor && $currentVendor->image) {
        $logoSrc = asset('storage/' . $currentVendor->image);
    } elseif ($vendorUser->avatar) {
        $logoSrc = asset('storage/' . $vendorUser->avatar);
    }
@endphp

<div style="display: flex; flex-direction: column; min-height: 100vh; background: #020617;">

    {{-- TOPBAR --}}
    <header style="display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 14px 25px; background: linear-gradient(135deg, #0f172a, #1e1b4b); border-bottom: 1px solid rgba(124, 58, 237, 0.25); position: sticky; top: 0; z-index: 100; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);">

        <div style="display: flex; align-items: center; gap: 15px;">
            <button type="button" id="vdMenuToggle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: none; border-radius: 8px; background: rgba(124, 58, 237, 0.15); color: #a78bfa; cursor: pointer;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>

            <a href="{{ route('vendor.overview') }}" style="color: #fff; font-size: 1.3rem; font-weight: 900; letter-spacing: 3px; text-decoration: none; display: flex; align-items: baseline; gap: 8px;">
                STORE<span style="color: #a78bfa;">X</span>
                <small style="font-size: 0.68rem; font-weight: 500; letter-spacing: 1px; color: #94a3b8;">Vendor</small>
            </a>
        </div>


        <div style="display: flex; align-items: center; gap: 12px;">

            {{-- SEARCH --}}
            <form method="GET" action="{{ route('vendor.products') }}" style="display: flex; align-items: center; gap: 10px; padding: 9px 16px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 10px; width: 300px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}" style="flex: 1; border: none; outline: none; background: transparent; color: #fff; font-size: 0.88rem; font-family: inherit;">
            </form>


            {{-- VENDOR DROPDOWN --}}
            <div style="position: relative;">
                <button type="button" id="vendorDropdownBtn" style="display: flex; align-items: center; gap: 10px; padding: 4px 14px 4px 4px; background: rgba(124, 58, 237, 0.12); border: 1px solid rgba(124, 58, 237, 0.25); border-radius: 30px; cursor: pointer;">
                    <div style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: linear-gradient(135deg, #7c3aed, #0d9488); color: #fff; font-size: 0.75rem; font-weight: 800; overflow: hidden; flex-shrink: 0;">
                        @if($logoSrc)
                            <img src="{{ $logoSrc }}" alt="{{ $vendorName }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;display:block;">
                        @else
                            {{ $vendorInitials }}
                        @endif
                    </div>
                    <div style="text-align: left;">
                        <strong style="display: block; color: #fff; font-size: 0.82rem; font-weight: 700; line-height: 1.2;">{{ $vendorName }}</strong>
                        <small style="display: block; color: #a78bfa; font-size: 0.68rem; line-height: 1.2;">Vendor</small>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                {{-- DROPDOWN MENU --}}
                <div id="vendorDropdownMenu" style="position: absolute; top: calc(100% + 12px); right: 0; width: 240px; padding: 10px; border: 1px solid rgba(255,255,255,0.10); border-radius: 14px; background: #0a0f1e; box-shadow: 0 20px 50px rgba(0,0,0,0.6); z-index: 999;">

                    <div style="padding: 12px 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.06); margin-bottom: 10px;">
                        <strong style="display: block; color: #fff; font-size: 0.9rem; font-weight: 800;">{{ $vendorName }}</strong>
                        <small style="display: block; margin-top: 4px; color: #64748b; font-size: 0.72rem;">{{ $vendorUser->email }}</small>
                    </div>

                    <a href="{{ route('vendor.overview') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 9px; color: #cbd5e1; text-decoration: none; font-size: 0.85rem; font-weight: 600;">
                        <span style="color: #a78bfa;">◈</span> Dashboard
                    </a>

                    <a href="{{ route('vendor.settings') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 9px; color: #cbd5e1; text-decoration: none; font-size: 0.85rem; font-weight: 600;">
                        <span style="color: #a78bfa;">◉</span> My Profile
                    </a>

                    <div style="height: 1px; margin: 8px 12px; background: rgba(255,255,255,0.06);"></div>

                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 9px; color: #fca5a5; background: transparent; border: none; text-align: left; cursor: pointer; font-size: 0.85rem; font-weight: 600; width: 100%;">
                            <span>⏻</span> Logout
                        </button>
                    </form>

                </div>
            </div>

        </div>

    </header>


    {{-- SIDEBAR --}}
    <aside id="vdSidebar" style="position: fixed; top: 68px; left: 0; bottom: 0; width: 260px; background: #0a0f1e; border-right: 1px solid rgba(255, 255, 255, 0.06); overflow-y: auto; z-index: 90; transition: transform 0.35s ease;">

        <div style="padding: 20px 15px;">

            <span style="display: block; padding: 18px 15px 8px; color: #475569; font-size: 0.62rem; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;">DASHBOARD</span>

            <a href="{{ route('vendor.overview') }}" style="display: flex; align-items: center; gap: 12px; padding: 11px 15px; border-radius: 9px; margin-bottom: 2px; text-decoration: none; font-size: 0.9rem; font-weight: 500; @if(request()->routeIs('vendor.overview')) color: #fff; background: linear-gradient(90deg, rgba(124,58,237,0.20), rgba(124,58,237,0.05)); box-shadow: inset 3px 0 0 #7c3aed; @else color: #94a3b8; @endif">
                <span style="display: flex; align-items: center; width: 20px; color: @if(request()->routeIs('vendor.overview')) #a78bfa @else #64748b @endif;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                </span>
                Overview
            </a>

            <a href="{{ route('vendor.products') }}" style="display: flex; align-items: center; gap: 12px; padding: 11px 15px; border-radius: 9px; margin-bottom: 2px; text-decoration: none; font-size: 0.9rem; font-weight: 500; @if(request()->routeIs('vendor.products*')) color: #fff; background: linear-gradient(90deg, rgba(124,58,237,0.20), rgba(124,58,237,0.05)); box-shadow: inset 3px 0 0 #7c3aed; @else color: #94a3b8; @endif">
                <span style="display: flex; align-items: center; width: 20px; color: @if(request()->routeIs('vendor.products*')) #a78bfa @else #64748b @endif;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </span>
                Products
                @if($vendorProductsCount > 0)
                    <span style="margin-left: auto; padding: 3px 9px; border-radius: 20px; background: rgba(124,58,237,0.2); color: #a78bfa; font-size: 0.68rem; font-weight: 800;">{{ $vendorProductsCount }}</span>
                @endif
            </a>

            <a href="{{ route('vendor.orders') }}" style="display: flex; align-items: center; gap: 12px; padding: 11px 15px; border-radius: 9px; margin-bottom: 2px; text-decoration: none; font-size: 0.9rem; font-weight: 500; @if(request()->routeIs('vendor.orders')) color: #fff; background: linear-gradient(90deg, rgba(124,58,237,0.20), rgba(124,58,237,0.05)); box-shadow: inset 3px 0 0 #7c3aed; @else color: #94a3b8; @endif">
                <span style="display: flex; align-items: center; width: 20px; color: @if(request()->routeIs('vendor.orders')) #a78bfa @else #64748b @endif;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </span>
                Orders
                @if($vendorOrdersCount > 0)
                    <span style="margin-left: auto; padding: 3px 9px; border-radius: 20px; background: rgba(124,58,237,0.2); color: #a78bfa; font-size: 0.68rem; font-weight: 800;">{{ $vendorOrdersCount }}</span>
                @endif
            </a>


            <span style="display: block; padding: 18px 15px 8px; color: #475569; font-size: 0.62rem; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;">INSIGHTS</span>

            <a href="{{ route('vendor.analytics') }}" style="display: flex; align-items: center; gap: 12px; padding: 11px 15px; border-radius: 9px; margin-bottom: 2px; text-decoration: none; font-size: 0.9rem; font-weight: 500; @if(request()->routeIs('vendor.analytics')) color: #fff; background: linear-gradient(90deg, rgba(124,58,237,0.20), rgba(124,58,237,0.05)); box-shadow: inset 3px 0 0 #7c3aed; @else color: #94a3b8; @endif">
                <span style="display: flex; align-items: center; width: 20px; color: #64748b;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                </span>
                Analytics
            </a>

            <a href="{{ route('vendor.payouts') }}" style="display: flex; align-items: center; gap: 12px; padding: 11px 15px; border-radius: 9px; margin-bottom: 2px; text-decoration: none; font-size: 0.9rem; font-weight: 500; @if(request()->routeIs('vendor.payouts')) color: #fff; background: linear-gradient(90deg, rgba(124,58,237,0.20), rgba(124,58,237,0.05)); box-shadow: inset 3px 0 0 #7c3aed; @else color: #94a3b8; @endif">
                <span style="display: flex; align-items: center; width: 20px; color: #64748b;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
                Payouts
            </a>


            <span style="display: block; padding: 18px 15px 8px; color: #475569; font-size: 0.62rem; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;">SETTINGS</span>

            <a href="{{ route('vendor.settings') }}" style="display: flex; align-items: center; gap: 12px; padding: 11px 15px; border-radius: 9px; margin-bottom: 2px; text-decoration: none; font-size: 0.9rem; font-weight: 500; @if(request()->routeIs('vendor.settings')) color: #fff; background: linear-gradient(90deg, rgba(124,58,237,0.20), rgba(124,58,237,0.05)); box-shadow: inset 3px 0 0 #7c3aed; @else color: #94a3b8; @endif">
                <span style="display: flex; align-items: center; width: 20px; color: #64748b;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                </span>
                Store Settings
            </a>


            <span style="display: block; padding: 18px 15px 8px; color: #475569; font-size: 0.62rem; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;">SUPPORT</span>

            @if($vendorSlug)
                <a href="{{ route('vendors.show', $vendorSlug) }}" target="_blank" style="display: flex; align-items: center; gap: 12px; padding: 11px 15px; border-radius: 9px; margin-bottom: 2px; text-decoration: none; font-size: 0.9rem; color: #94a3b8;">
                    <span style="display: flex; align-items: center; width: 20px; color: #64748b;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </span>
                    View Store
                </a>
            @endif

            <a href="{{ route('home') }}" style="display: flex; align-items: center; gap: 12px; padding: 11px 15px; border-radius: 9px; margin-bottom: 2px; text-decoration: none; font-size: 0.9rem; color: #94a3b8;">
                <span style="display: flex; align-items: center; width: 20px; color: #64748b;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                </span>
                Back to Store
            </a>

            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" style="display: flex; align-items: center; gap: 12px; padding: 11px 15px; border-radius: 9px; margin-bottom: 2px; text-decoration: none; font-size: 0.9rem; color: #94a3b8; width: 100%; background: transparent; border: none; text-align: left; cursor: pointer;">
                    <span style="display: flex; align-items: center; width: 20px; color: #64748b;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    </span>
                    Logout
                </button>
            </form>

        </div>

    </aside>


    {{-- MAIN --}}
    <main style="flex: 1; margin-left: 260px; min-width: 0; background: #020617;">

        <div style="padding: 30px;">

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


<div id="vdOverlay" style="display: none; position: fixed; inset: 0; z-index: 85; background: rgba(0, 0, 0, 0.6); opacity: 0; transition: opacity 0.3s ease;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>window.csrfToken = "{{ csrf_token() }}";</script>
<script src="{{ asset('js/storex.js') }}"></script>

<script>
    // Sidebar toggle
    document.getElementById('vdMenuToggle')?.addEventListener('click', function() {
        var s = document.getElementById('vdSidebar');
        var o = document.getElementById('vdOverlay');
        if (s) s.style.transform = 'translateX(0)';
        if (o) { o.style.display = 'block'; setTimeout(function(){ o.style.opacity = '1'; }, 10); }
    });
    document.getElementById('vdOverlay')?.addEventListener('click', function() {
        var s = document.getElementById('vdSidebar');
        var o = document.getElementById('vdOverlay');
        if (s) s.style.transform = 'translateX(-100%)';
        if (o) { o.style.opacity = '0'; setTimeout(function(){ o.style.display = 'none'; }, 300); }
    });

    // Vendor dropdown toggle
    document.getElementById('vendorDropdownBtn')?.addEventListener('click', function(e) {
        e.stopPropagation();
        document.getElementById('vendorDropdownMenu')?.classList.toggle('show');
    });

    // Close dropdown on outside click
    document.addEventListener('click', function(e) {
        var menu = document.getElementById('vendorDropdownMenu');
        var btn = document.getElementById('vendorDropdownBtn');
        if (menu && btn && !btn.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.remove('show');
        }
    });
</script>

@stack('scripts')

</body>
</html>