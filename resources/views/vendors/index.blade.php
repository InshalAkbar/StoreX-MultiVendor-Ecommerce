@extends('layouts.app')

@section('title', 'Vendors — StoreX')

@section('content')

<section class="storex-vendors-page">

    <div class="container">

        <div class="vendors-header">

            <div>

                <span class="section-label">
                    MEET THE CREATORS
                </span>

                <h1 class="vendors-title">
                    Shops worth
                    <span>knowing.</span>
                </h1>

                <p class="vendors-description">
                    Discover independent brands and creators shaping
                    the StoreX marketplace.
                </p>

            </div>


            {{-- SEARCH --}}
            <div class="vendors-search">

                <span class="shop-search-icon">⌕</span>

                <input
                    type="text"
                    id="vendorSearch"
                    placeholder="Search vendors..."
                >

            </div>

        </div>


        {{-- VENDORS GRID — DYNAMIC --}}
        <div class="vendors-grid" id="vendorsGrid">

            @forelse($vendors as $index => $vendor)

                <a href="{{ route('vendors.show', $vendor->slug) }}" class="vendor-card" data-vendor-name="{{ strtolower($vendor->store_name) }}">

                    <div class="vendor-image-wrap">

                        @if($vendor->image)
                            <img
                                src="{{ asset('storage/' . $vendor->image) }}"
                                alt="{{ $vendor->store_name }}"
                                class="vendor-real-image"
                            >
                        @else
                            <img
                                src="{{ asset('images/categories/technology.jpg') }}"
                                alt="{{ $vendor->store_name }}"
                                class="vendor-real-image"
                            >
                        @endif

                        <div class="vendor-image-overlay"></div>

                        @if($vendor->is_verified)
                            <div class="vendor-status">VERIFIED</div>
                        @endif

                        <span class="vendor-number">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                    </div>


                    <div class="vendor-info">

                        <div>

                            <span class="vendor-category">
                                {{ strtoupper($vendor->category ?? 'GENERAL') }}
                            </span>

                            <h3>
                                {{ $vendor->store_name }}
                            </h3>

                            <p>
                                {{ $vendor->tagline ?? $vendor->description ?? 'Quality products from an independent vendor.' }}
                            </p>

                            <div class="vendor-meta">

                                <span>
                                    📦 {{ $vendor->products_count ?? $vendor->products()->count() }} Products
                                </span>

                                <span>
                                    ⭐ {{ number_format($vendor->avg_rating ?? 5.0, 1) }}
                                </span>

                            </div>

                        </div>

                        <span class="vendor-arrow">↗</span>

                    </div>

                </a>

            @empty

                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">

                    <h3 style="color: #fff; margin-bottom: 10px;">No vendors yet</h3>
                    <p style="color: #64748b;">Vendors will appear here once they join StoreX.</p>

                </div>

            @endforelse

        </div>


        {{-- NO RESULTS MESSAGE --}}
        <div id="vendorsEmpty" style="display: none; text-align: center; padding: 60px 20px;">
            <h3 style="color: #fff; margin-bottom: 10px;">No vendors found</h3>
            <p style="color: #64748b;">Try a different search keyword.</p>
        </div>

    </div>

</section>


{{-- LIVE SEARCH --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var searchInput = document.getElementById('vendorSearch');
        var grid = document.getElementById('vendorsGrid');
        var emptyMsg = document.getElementById('vendorsEmpty');

        if (searchInput && grid) {
            searchInput.addEventListener('input', function () {
                var term = this.value.toLowerCase().trim();
                var cards = grid.querySelectorAll('.vendor-card');
                var visibleCount = 0;

                cards.forEach(function (card) {
                    var name = card.getAttribute('data-vendor-name') || '';
                    var text = card.textContent.toLowerCase();

                    if (term === '' || name.includes(term) || text.includes(term)) {
                        card.style.display = '';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (visibleCount === 0 && term !== '') {
                    emptyMsg.style.display = 'block';
                } else {
                    emptyMsg.style.display = 'none';
                }
            });
        }
    });
</script>

@endsection