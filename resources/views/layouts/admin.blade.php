<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard — StoreX')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/storex.css') }}">

    @stack('styles')
</head>

<body class="admin-body">

<div class="admin-layout">

    {{-- ====================== SIDEBAR ====================== --}}
    <aside class="admin-sidebar" id="adminSidebar">

        <div class="admin-sidebar-inner">

            {{-- LOGO --}}
          <a href="{{ route('admin.overview') }}" class="admin-logo">
    <div>
        <strong>StoreX</strong>
        <small>Admin Panel</small>
    </div>
</a>


            {{-- NAV --}}
            <nav class="admin-nav">

                <span class="admin-nav-label">DASHBOARD</span>

                <a href="{{ route('admin.overview') }}" class="admin-nav-link @if(request()->routeIs('admin.overview')) active @endif">
                    <span class="admin-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </span>
                    Overview
                </a>

                <a href="{{ route('admin.users') }}" class="admin-nav-link @if(request()->routeIs('admin.users')) active @endif">
                    <span class="admin-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </span>
                    Users
                    @if(isset($adminUsersCount) && $adminUsersCount > 0)
                        <span class="admin-nav-badge">{{ $adminUsersCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.vendors') }}" class="admin-nav-link @if(request()->routeIs('admin.vendors')) active @endif">
                    <span class="admin-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l1-5h16l1 5"/><path d="M4 9v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/><path d="M9 22V12h6v10"/></svg>
                    </span>
                    Vendors
                </a>

                <a href="{{ route('admin.products') }}" class="admin-nav-link @if(request()->routeIs('admin.products')) active @endif">
                    <span class="admin-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                    </span>
                    Products
                </a>

                <a href="{{ route('admin.orders') }}" class="admin-nav-link @if(request()->routeIs('admin.orders')) active @endif">
                    <span class="admin-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    </span>
                    Orders
                </a>

                <a href="{{ route('admin.categories') }}" class="admin-nav-link @if(request()->routeIs('admin.categories')) active @endif">
                    <span class="admin-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    </span>
                    Categories
                </a>


                <span class="admin-nav-label">INSIGHTS</span>

                <a href="{{ route('admin.reports') }}" class="admin-nav-link @if(request()->routeIs('admin.reports')) active @endif">
                    <span class="admin-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    </span>
                    Reports
                </a>

                <a href="{{ route('admin.settings') }}" class="admin-nav-link @if(request()->routeIs('admin.settings')) active @endif">
                    <span class="admin-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    </span>
                    Settings
                </a>

            </nav>


            {{-- FOOTER --}}
            <div class="admin-sidebar-footer">

                <a href="{{ route('home') }}" class="admin-nav-link">
                    <span class="admin-nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    </span>
                    Back to Store
                </a>

                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="admin-nav-link admin-nav-logout" style="width: 100%; background: transparent; border: none; text-align: left; cursor: pointer;">
                        <span class="admin-nav-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        </span>
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </aside>


    {{-- ====================== MAIN ====================== --}}
    <main class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">

            <button type="button" class="admin-menu-toggle" id="adminMenuToggle">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>

            <div class="admin-topbar-search">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Search users, orders, vendors...">
            </div>

            <div class="admin-topbar-actions">

                <button type="button" class="admin-topbar-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </button>

                <button type="button" class="admin-topbar-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </button>

                <div class="admin-topbar-user">
                    <div class="admin-topbar-avatar">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                        @else
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        @endif
                    </div>
                    <div class="admin-topbar-user-info">
                        <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                        <small>Administrator</small>
                    </div>
                </div>

            </div>

        </header>


        {{-- CONTENT --}}
        <div class="admin-content">
            @yield('content')
        </div>

    </main>

</div>


<div class="admin-overlay" id="adminOverlay"></div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>window.csrfToken = "{{ csrf_token() }}";</script>
<script src="{{ asset('js/storex.js') }}"></script>

<script>
    // Admin sidebar toggle
    document.getElementById('adminMenuToggle')?.addEventListener('click', function() {
        document.getElementById('adminSidebar')?.classList.toggle('admin-sidebar-open');
        document.getElementById('adminOverlay')?.classList.toggle('admin-overlay-show');
    });
    document.getElementById('adminOverlay')?.addEventListener('click', function() {
        document.getElementById('adminSidebar')?.classList.remove('admin-sidebar-open');
        document.getElementById('adminOverlay')?.classList.remove('admin-overlay-show');
    });
</script>

@stack('scripts')

</body>
</html>