@extends('layouts.app')

@section('title', 'StoreX')

@section('content')

<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; padding: 100px 20px;">

    <div>

        <h1 style="font-size: 4rem; color: #fff; margin-bottom: 20px;">
            STORE<span style="color: #7c3aed;">X</span>
        </h1>

        <p style="color: #94a3b8; margin-bottom: 30px;">
            Welcome to StoreX
        </p>

        <a href="{{ route('home') }}" class="btn-storex" style="display: inline-flex; align-items: center; gap: 15px; padding: 15px 25px; background: #7c3aed; color: #fff; text-decoration: none; border-radius: 8px; font-weight: 700;">
            Go to Homepage →
        </a>

    </div>

</div>

@endsection