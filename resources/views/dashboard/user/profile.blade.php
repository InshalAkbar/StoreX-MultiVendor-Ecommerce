@extends('layouts.dashboard')

@section('title', 'Profile Settings — StoreX')

@section('content')

<section class="storex-shop" style="padding-top: 130px; padding-bottom: 80px;">
    <div class="container">

        {{-- HEADER --}}
        <div class="shop-header" style="margin-bottom: 40px;">
            <div>
                <span class="section-label">PROFILE SETTINGS</span>
                <h1 class="shop-title" style="font-size: 3rem;">Your <span>account.</span></h1>
                <p class="shop-description">Manage your personal information and preferences.</p>
            </div>
        </div>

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


        {{-- PROFILE INFO BLOCK --}}
        <div class="dashboard-block">

            <div class="dashboard-block-header">
                <div>
                    <h2 class="dashboard-block-title">Profile Information</h2>
                    <p class="dashboard-block-subtitle">Update your photo and personal details.</p>
                </div>
            </div>


            {{-- AVATAR SECTION --}}
            <div class="dashboard-profile-avatar-row">

                <div class="dashboard-profile-avatar-lg">
                    @if($user->avatar)
                        <img
                            src="{{ asset('storage/' . $user->avatar) }}"
                            alt="{{ $user->name }}"
                            style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;"
                        >
                    @else
                        {{ strtoupper(substr($user->name ?? 'U', 0, 2)) }}
                    @endif
                </div>

                <div>

                    <strong>Profile Photo</strong>

                    <p>JPG, PNG or GIF. Max 2MB.</p>

                    <div class="dashboard-profile-avatar-actions">

                        {{-- UPLOAD FORM --}}
                        <form method="POST" action="{{ route('dashboard.profile.avatar') }}" enctype="multipart/form-data" style="display: inline;">
                            @csrf

                            <input
                                type="file"
                                name="avatar"
                                id="avatarInput"
                                accept="image/*"
                                style="display: none;"
                                onchange="this.form.submit()"
                            >

                            <button
                                type="button"
                                class="dashboard-order-btn dashboard-order-btn-primary"
                                onclick="document.getElementById('avatarInput').click()"
                            >
                                Upload New
                            </button>

                        </form>


                        {{-- REMOVE FORM --}}
                        @if($user->avatar)
                            <form method="POST" action="{{ route('dashboard.profile.avatar') }}" style="display: inline;">
                                @csrf
                                <input type="hidden" name="remove_avatar" value="1">

                                <button
                                    type="submit"
                                    class="dashboard-order-btn"
                                >
                                    Remove
                                </button>
                            </form>
                        @endif

                    </div>

                </div>

            </div>


            {{-- PROFILE UPDATE FORM --}}
            <form class="dashboard-form" method="POST" action="{{ route('dashboard.profile.update') }}">

                @csrf

                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="checkout-field">
                            <label for="profName">Full Name</label>
                            <input
                                type="text"
                                id="profName"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                required
                            >
                            @error('name')
                                <small style="color: #fca5a5;">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="checkout-field">
                            <label for="profEmail">Email Address</label>
                            <input
                                type="email"
                                id="profEmail"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                required
                            >
                            @error('email')
                                <small style="color: #fca5a5;">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="checkout-field">
                            <label for="profPhone">Phone Number</label>
                            <input
                                type="tel"
                                id="profPhone"
                                name="phone"
                                value="{{ old('phone', $user->phone) }}"
                                placeholder="+1 (555) 000-0000"
                            >
                        </div>

                    </div>


                    <div class="col-12">

                        <div class="checkout-field">
                            <label for="profBio">Bio</label>
                            <textarea
                                id="profBio"
                                name="bio"
                                rows="3"
                                placeholder="Tell us a little about yourself..."
                            >{{ old('bio', $user->bio) }}</textarea>
                        </div>

                    </div>

                </div>


                <div class="dashboard-form-actions">

                    <button type="submit" class="btn-storex">
                        Save Changes
                        <span>→</span>
                    </button>

                </div>

            </form>

        </div>


        {{-- PASSWORD BLOCK --}}
        <div class="dashboard-block">

            <div class="dashboard-block-header">
                <div>
                    <h2 class="dashboard-block-title">Change Password</h2>
                    <p class="dashboard-block-subtitle">Update your account password.</p>
                </div>
            </div>


            <form class="dashboard-form" method="POST" action="{{ route('password.update') }}">

                @csrf
                @method('put')

                <div class="row g-3">

                    <div class="col-md-4">

                        <div class="checkout-field">
                            <label for="currentPass">Current Password</label>
                            <input
                                type="password"
                                id="currentPass"
                                name="current_password"
                                placeholder="••••••••"
                            >
                            @error('current_password', 'updatePassword')
                                <small style="color: #fca5a5;">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="checkout-field">
                            <label for="newPass">New Password</label>
                            <input
                                type="password"
                                id="newPass"
                                name="password"
                                placeholder="••••••••"
                            >
                            @error('password', 'updatePassword')
                                <small style="color: #fca5a5;">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="checkout-field">
                            <label for="confirmPass">Confirm Password</label>
                            <input
                                type="password"
                                id="confirmPass"
                                name="password_confirmation"
                                placeholder="••••••••"
                            >
                        </div>

                    </div>

                </div>


                <div class="dashboard-form-actions">

                    <button type="submit" class="btn-storex">
                        Update Password
                        <span>→</span>
                    </button>

                </div>

            </form>

        </div>


        {{-- DANGER ZONE --}}
        <div class="dashboard-block dashboard-block-danger">

            <div class="dashboard-block-header">
                <div>
                    <h2 class="dashboard-block-title dashboard-block-title-danger">Danger Zone</h2>
                    <p class="dashboard-block-subtitle">Irreversible actions.</p>
                </div>
            </div>


            <div class="dashboard-danger-row">

                <div>
                    <strong>Delete Account</strong>
                    <p>Permanently delete your account and all data.</p>
                </div>

                <button type="button" class="dashboard-order-btn dashboard-order-btn-danger">
                    Delete Account
                </button>

            </div>

        </div>

    </div>
</section>

@endsection