@extends('layouts.auth')

@section('title', 'Admin Login — StoreX')

@section('content')

<section class="storex-auth-split">

    <div class="auth-bg-grid">
        <img src="{{ asset('images/categories/technology.jpg') }}" alt="">
        <img src="{{ asset('images/categories/fashion.jpg') }}" alt="">
        <img src="{{ asset('images/categories/lifestyle.jpg') }}" alt="">
        <img src="{{ asset('images/products/aero-wireless-headphones.png') }}" alt="">
        <img src="{{ asset('images/products/nova-essential-jacket.png') }}" alt="">
        <img src="{{ asset('images/products/vertex-smart-lamp.png') }}" alt="">
        <img src="{{ asset('images/products/studio-leather-bag.png') }}" alt="">
        <img src="{{ asset('images/categories/technology.jpg') }}" alt="">
        <img src="{{ asset('images/categories/fashion.jpg') }}" alt="">
        <img src="{{ asset('images/categories/lifestyle.jpg') }}" alt="">
        <img src="{{ asset('images/products/aero-wireless-headphones.png') }}" alt="">
        <img src="{{ asset('images/products/nova-essential-jacket.png') }}" alt="">
    </div>

    <div class="auth-bg-overlay"></div>

    <div class="auth-center-wrap">

        <div class="auth-card">

            <a href="{{ route('home') }}" class="auth-card-logo">
                STORE<span>X</span>
            </a>

            <div class="auth-card-header">
                <span class="section-label">ADMIN ACCESS</span>
                <h2 class="auth-card-title">Admin <span>Panel.</span></h2>
                <p class="auth-card-subtitle">Authorized personnel only. Enter credentials to continue.</p>
            </div>

            @if (session('error'))
                <div style="margin-bottom: 20px; padding: 12px 16px; border-radius: 10px; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; font-size: 0.85rem;">
                    ✕ {{ session('error') }}
                </div>
            @endif

            <form class="auth-form" method="POST" action="{{ route('admin.login.post') }}">
                @csrf

                <div class="auth-field">
                    <label for="email">Admin Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@storex.com" required autofocus>
                    @error('email')
                        <small style="color: #fca5a5; font-size: 0.75rem; margin-top: 6px; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password">Password</label>
                    <div class="auth-password-wrap">
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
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
                    Access Admin Panel
                    <span>→</span>
                </button>
            </form>

            <div class="auth-form-footer" style="justify-content: center;">
                <a href="{{ route('home') }}" style="color: #94a3b8;">← Back to StoreX</a>
            </div>

        </div>

    </div>

</section>

@endsection