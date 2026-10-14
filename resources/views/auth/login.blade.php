@extends('layouts.auth')

@section('title', 'Login — StoreX')

@section('content')

<section class="storex-auth-split">

    <div class="auth-bg-grid">
        <img src="{{ asset('images/products/aero-wireless-headphones.png') }}" alt="">
        <img src="{{ asset('images/products/nova-essential-jacket.png') }}" alt="">
        <img src="{{ asset('images/products/vertex-smart-lamp.png') }}" alt="">
        <img src="{{ asset('images/products/studio-leather-bag.png') }}" alt="">
        <img src="{{ asset('images/categories/technology.jpg') }}" alt="">
        <img src="{{ asset('images/categories/fashion.jpg') }}" alt="">
        <img src="{{ asset('images/categories/lifestyle.jpg') }}" alt="">
        <img src="{{ asset('images/products/aero-wireless-headphones.png') }}" alt="">
        <img src="{{ asset('images/products/nova-essential-jacket.png') }}" alt="">
        <img src="{{ asset('images/products/vertex-smart-lamp.png') }}" alt="">
        <img src="{{ asset('images/products/studio-leather-bag.png') }}" alt="">
        <img src="{{ asset('images/categories/technology.jpg') }}" alt="">
    </div>

    <div class="auth-bg-overlay"></div>

    <div class="auth-center-wrap">

        <div class="auth-card">

            <a href="{{ route('home') }}" class="auth-card-logo">
                STORE<span>X</span>
            </a>

            <div class="auth-card-header">
                <span class="section-label">SIGN IN</span>
                <h2 class="auth-card-title">Welcome <span>back.</span></h2>
                <p class="auth-card-subtitle">Enter your credentials to continue.</p>
            </div>

            @if (session('status'))
                <div style="margin-bottom: 20px; padding: 12px 16px; border-radius: 10px; background: rgba(13,148,136,0.15); border: 1px solid rgba(13,148,136,0.4); color: #5eead4; font-size: 0.85rem;">
                    ✓ {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div style="margin-bottom: 20px; padding: 12px 16px; border-radius: 10px; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; font-size: 0.85rem;">
                    ✕ {{ session('error') }}
                </div>
            @endif

            <form class="auth-form" method="POST" action="{{ route('login') }}">
                @csrf

                <div class="auth-field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus autocomplete="username">
                    @error('email')
                        <small style="color: #fca5a5; font-size: 0.75rem; margin-top: 6px; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="auth-field">
                    <div class="auth-field-header">
                        <label for="password">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="auth-field-link">Forgot?</a>
                        @endif
                    </div>

                    <div class="auth-password-wrap">
                        <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                        <button type="button" class="auth-password-toggle" data-target="password">👁</button>
                    </div>

                    @error('password')
                        <small style="color: #fca5a5; font-size: 0.75rem; margin-top: 6px; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="auth-row">
                    <label class="auth-checkbox">
                        <input type="checkbox" name="remember" id="remember_me">
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit" class="auth-submit">
                    Sign In
                    <span>→</span>
                </button>
            </form>

            <div class="auth-form-footer">
                <span>Don't have an account?</span>
                <a href="{{ route('register') }}">Create one →</a>
            </div>

        </div>

    </div>

</section>

@endsection