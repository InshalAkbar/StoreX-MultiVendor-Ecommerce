@extends('layouts.auth')

@section('title', 'Register — StoreX')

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

                <span class="section-label">CREATE ACCOUNT</span>

                <h2 class="auth-card-title">
                    Get <span>started.</span>
                </h2>

                <p class="auth-card-subtitle">
                    It only takes a minute to join.
                </p>

            </div>


            {{-- SUCCESS STATUS --}}
            @if (session('status'))
                <div style="margin-bottom: 20px; padding: 12px 16px; border-radius: 10px; background: rgba(13,148,136,0.15); border: 1px solid rgba(13,148,136,0.4); color: #5eead4; font-size: 0.85rem;">
                    ✓ {{ session('status') }}
                </div>
            @endif


            <form class="auth-form" method="POST" action="{{ route('register') }}">

                @csrf


                <div class="auth-field">

                    <label for="name">Full Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="John Doe"
                        required
                        autofocus
                        autocomplete="name"
                    >

                    @error('name')
                        <small style="color: #fca5a5; font-size: 0.75rem; margin-top: 6px; display: block;">{{ $message }}</small>
                    @enderror

                </div>


                <div class="auth-field">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        autocomplete="username"
                    >

                    @error('email')
                        <small style="color: #fca5a5; font-size: 0.75rem; margin-top: 6px; display: block;">{{ $message }}</small>
                    @enderror

                </div>


                <div class="auth-field">

                    <label for="password">Password</label>

                    <div class="auth-password-wrap">

                        <input
                            type="password"
                            id="regPassword"
                            name="password"
                            placeholder="••••••••"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="auth-password-toggle"
                            data-target="regPassword"
                        >
                            👁
                        </button>

                    </div>

                    <div class="auth-strength">

                        <div class="auth-strength-bar" id="strengthBar"></div>

                    </div>

                    <small class="auth-field-hint">
                        Must be at least 8 characters
                    </small>

                    @error('password')
                        <small style="color: #fca5a5; font-size: 0.75rem; margin-top: 6px; display: block;">{{ $message }}</small>
                    @enderror

                </div>


                <div class="auth-field">

                    <label for="password_confirmation">Confirm Password</label>

                    <div class="auth-password-wrap">

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="••••••••"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="auth-password-toggle"
                            data-target="password_confirmation"
                        >
                            👁
                        </button>

                    </div>

                </div>


                <div class="auth-row">

                    <label class="auth-checkbox">

                        <input type="checkbox" id="agreeTerms" required>

                        <span>
                            I agree to the
                            <a href="{{ route('about') }}">Terms</a>
                            and
                            <a href="{{ route('about') }}">Privacy Policy</a>
                        </span>

                    </label>

                </div>


                <button type="submit" class="auth-submit">

                    Create Account

                    <span>→</span>

                </button>

            </form>


            <div class="auth-form-footer">

                <span>Already have an account?</span>

                <a href="{{ route('login') }}">Sign in →</a>

            </div>

        </div>

    </div>

</section>

@endsection