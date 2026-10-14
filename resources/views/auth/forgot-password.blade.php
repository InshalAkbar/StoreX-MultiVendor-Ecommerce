@extends('layouts.auth')

@section('title', 'Forgot Password — StoreX')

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

                <span class="section-label">FORGOT PASSWORD</span>

                <h2 class="auth-card-title">
                    Reset <span>link.</span>
                </h2>

                <p class="auth-card-subtitle">
                    We'll email you a password reset link.
                </p>

            </div>


            @if (session('status'))
                <div style="margin-bottom: 20px; padding: 12px 16px; border-radius: 10px; background: rgba(13,148,136,0.15); color: #5eead4; font-size: 0.85rem;">
                    {{ session('status') }}
                </div>
            @endif


            <form class="auth-form" method="POST" action="{{ route('password.email') }}">

                @csrf


                <div class="auth-field">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        autofocus
                    >

                    @error('email')
                        <small style="color: #fca5a5; font-size: 0.75rem; margin-top: 6px; display: block;">{{ $message }}</small>
                    @enderror

                </div>


                <button type="submit" class="auth-submit">

                    Send Reset Link

                    <span>→</span>

                </button>

            </form>


            <div class="auth-form-footer">

                <span>Remember your password?</span>

                <a href="{{ route('login') }}">Back to login →</a>

            </div>

        </div>

    </div>

</section>

@endsection