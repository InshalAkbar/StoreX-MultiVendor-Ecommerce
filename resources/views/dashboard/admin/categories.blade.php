@extends('layouts.admin')

@section('title', 'Categories — StoreX Admin')

@section('content')

<div class="dashboard-page-header">

    <div>

        <span class="dashboard-page-label">
            CATEGORIES
        </span>

        <h1 class="dashboard-page-title">
            Manage <span>categories.</span>
        </h1>

        <p class="dashboard-page-description">
            Add, edit and organize marketplace categories.
        </p>

    </div>


    <button type="button" class="btn-storex">
        + Add Category
    </button>

</div>


<div class="admin-category-grid">

    @forelse($categories as $cat)

        <div class="admin-category-card">

            <div class="admin-category-image">

                @if($cat->image)
                    <img src="{{ asset($cat->image) }}" alt="{{ $cat->name }}">
                @else
                    <img src="{{ asset('images/categories/technology.jpg') }}" alt="{{ $cat->name }}">
                @endif

            </div>

            <div class="admin-category-body">

                <div>
                    <h3>{{ $cat->name }}</h3>
                    <p>{{ $cat->description ?? '' }}</p>
                </div>

                <div class="admin-category-meta">
                    <span>{{ $cat->products_count }} Products</span>
                    <span>{{ $cat->vendors_count ?? 0 }} Vendors</span>
                </div>


                <div class="admin-category-actions">

                    <button type="button" class="dashboard-order-btn">Edit</button>
                    <button type="button" class="dashboard-order-btn dashboard-order-btn-danger">Delete</button>

                </div>

            </div>

        </div>

    @empty

        <p style="color: #64748b;">No categories yet.</p>

    @endforelse

</div>

@endsection