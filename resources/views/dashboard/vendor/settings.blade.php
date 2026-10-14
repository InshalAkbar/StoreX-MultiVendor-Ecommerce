@extends('layouts.vendor')

@section('title', 'Store Settings — StoreX')

@section('content')

<div class="vd-page-header">
    <div>
        <h1>Store Settings</h1>
        <p>Update your store profile, policies and preferences</p>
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


<div class="vd-block vd-block-full">

    <div class="vd-block-head">
        <div>
            <h2>Store Profile</h2>
            <p style="margin: 4px 0 0; color: #94a3b8; font-size: 0.85rem;">Basic information about your store</p>
        </div>
    </div>


    {{-- STORE LOGO --}}
    <div style="display: flex; align-items: center; gap: 25px; padding: 25px; margin-bottom: 30px; border: 1px solid rgba(255,255,255,0.06); border-radius: 14px; background: rgba(255,255,255,0.02);">

        <div style="width: 90px; height: 90px; border-radius: 16px; background: linear-gradient(135deg, #7c3aed, #0d9488); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.5rem; font-weight: 900; overflow: hidden; flex-shrink: 0;">
            @if($vendor->image)
                <img src="{{ asset('storage/' . $vendor->image) }}" alt="{{ $vendor->store_name }}" style="width:100%;height:100%;object-fit:cover;">
            @else
                {{ strtoupper(substr($vendor->store_name ?? 'NL', 0, 2)) }}
            @endif
        </div>

        <div style="flex: 1;">
            <strong style="display:block; color: #fff; font-size: 1rem; margin-bottom: 6px;">Store Logo</strong>
            <p style="color: #94a3b8; font-size: 0.85rem; margin: 0 0 15px 0;">PNG or JPG. Recommended 400x400.</p>

            <div style="display: flex; gap: 10px;">

                <form method="POST" action="{{ route('vendor.settings.logo') }}" enctype="multipart/form-data" style="display: inline;">
                    @csrf
                    <input type="file" name="logo" id="logoInput" accept="image/*" style="display: none;" onchange="this.form.submit()">
                    <button type="button" onclick="document.getElementById('logoInput').click()" style="padding: 10px 20px; border: none; border-radius: 10px; background: #7c3aed; color: #fff; font-weight: 700; font-size: 0.88rem; cursor: pointer;">
                        Upload Logo
                    </button>
                </form>

                @if($vendor->image)
                    <form method="POST" action="{{ route('vendor.settings.logo.remove') }}" style="display: inline;">
                        @csrf
                        <button type="submit" style="padding: 10px 20px; border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; background: transparent; color: #cbd5e1; font-weight: 700; font-size: 0.88rem; cursor: pointer;">
                            Remove
                        </button>
                    </form>
                @endif

            </div>

        </div>

    </div>


    <form method="POST" action="{{ route('vendor.settings.update') }}">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <div style="margin-bottom: 15px;">
                    <label for="storeName" style="display: block; color: #cbd5e1; font-size: 0.8rem; font-weight: 600; margin-bottom: 8px;">Store Name</label>
                    <input type="text" id="storeName" name="store_name" value="{{ $vendor->store_name ?? '' }}" style="width: 100%; padding: 12px 16px; border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; background: rgba(255,255,255,0.03); color: #fff; outline: none; font-family: inherit;">
                </div>
            </div>

            <div class="col-md-6">
                <div style="margin-bottom: 15px;">
                    <label for="storeEmail" style="display: block; color: #cbd5e1; font-size: 0.8rem; font-weight: 600; margin-bottom: 8px;">Store Email</label>
                    <input type="email" id="storeEmail" name="email" value="{{ $vendor->email ?? '' }}" style="width: 100%; padding: 12px 16px; border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; background: rgba(255,255,255,0.03); color: #fff; outline: none; font-family: inherit;">
                </div>
            </div>

            <div class="col-md-6">
                <div style="margin-bottom: 15px;">
                    <label for="storeCategory" style="display: block; color: #cbd5e1; font-size: 0.8rem; font-weight: 600; margin-bottom: 8px;">Primary Category</label>
                    <select id="storeCategory" name="category" style="width: 100%; padding: 12px 16px; border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; background: #0a0f1e; color: #fff; outline: none; font-family: inherit;">
                        <option value="TECHNOLOGY" @if(($vendor->category ?? '') === 'TECHNOLOGY') selected @endif>Technology</option>
                        <option value="FASHION" @if(($vendor->category ?? '') === 'FASHION') selected @endif>Fashion</option>
                        <option value="LIFESTYLE" @if(($vendor->category ?? '') === 'LIFESTYLE') selected @endif>Lifestyle</option>
                        <option value="ACCESSORIES" @if(($vendor->category ?? '') === 'ACCESSORIES') selected @endif>Accessories</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div style="margin-bottom: 15px;">
                    <label for="storeLocation" style="display: block; color: #cbd5e1; font-size: 0.8rem; font-weight: 600; margin-bottom: 8px;">Location</label>
                    <input type="text" id="storeLocation" name="location" value="{{ $vendor->location ?? '' }}" style="width: 100%; padding: 12px 16px; border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; background: rgba(255,255,255,0.03); color: #fff; outline: none; font-family: inherit;">
                </div>
            </div>

            <div class="col-12">
                <div style="margin-bottom: 15px;">
                    <label for="storeDescription" style="display: block; color: #cbd5e1; font-size: 0.8rem; font-weight: 600; margin-bottom: 8px;">Store Description</label>
                    <textarea id="storeDescription" name="description" rows="4" style="width: 100%; padding: 12px 16px; border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; background: rgba(255,255,255,0.03); color: #fff; outline: none; font-family: inherit; resize: vertical;">{{ $vendor->description ?? '' }}</textarea>
                </div>
            </div>

        </div>

        <div style="margin-top: 25px; padding-top: 25px; border-top: 1px solid rgba(255,255,255,0.06);">
            <button type="submit" style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 22px; border: none; border-radius: 10px; background: linear-gradient(135deg, #7c3aed, #6d28d9); color: #fff; font-weight: 700; font-size: 0.9rem; cursor: pointer;">
                Save Changes →
            </button>
        </div>

    </form>

</div>

@endsection