<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'StoreX')</title>

    {{-- Bootstrap --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- StoreX CSS --}}
    <link rel="stylesheet" href="{{ asset('css/storex.css') }}">

    @stack('styles')
</head>

<body class="@yield('body-class', 'storex-public-body')">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    {{-- Chat Widget — SIRF PUBLIC PAGES --}}
    @include('components.chat-widget')

    {{-- Bootstrap JS --}}
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    {{-- jQuery --}}
    <script
        src="https://code.jquery.com/jquery-3.7.1.min.js">
    </script>

    {{-- Global CSRF for AJAX --}}
    <script>
        window.csrfToken = "{{ csrf_token() }}";
    </script>

    {{-- StoreX JS --}}
    <script src="{{ asset('js/storex.js') }}"></script>

    @stack('scripts')

</body>
</html>