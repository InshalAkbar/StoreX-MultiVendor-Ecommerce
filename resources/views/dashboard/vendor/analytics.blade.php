@extends('layouts.vendor')

@section('title', 'Analytics — StoreX')

@section('content')

<div class="dashboard-page-header">

    <div>

        <span class="dashboard-page-label">ANALYTICS</span>

        <h1 class="dashboard-page-title">
            Your store <span>analytics.</span>
        </h1>

        <p class="dashboard-page-description">
            Track revenue, traffic and performance.
        </p>

    </div>

</div>


<div class="dashboard-stats">

    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-purple">$</div>

        <div class="dashboard-stat-info">

            <span>Revenue</span>
            <strong>${{ number_format($vendor->total_revenue ?? 0, 2) }}</strong>
            <small class="dashboard-stat-trend dashboard-stat-trend-up">
                Lifetime
            </small>

        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-teal">◭</div>

        <div class="dashboard-stat-info">

            <span>Visitors</span>
            <strong>12,483</strong>
            <small class="dashboard-stat-trend dashboard-stat-trend-up">
                ↑ 8.2%
            </small>

        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-pink">⚡</div>

        <div class="dashboard-stat-info">

            <span>Conversion</span>
            <strong>3.2%</strong>
            <small class="dashboard-stat-trend">Last 30 days</small>

        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-amber">⌛</div>

        <div class="dashboard-stat-info">

            <span>Avg Order Value</span>
            <strong>${{ number_format(($vendor->total_revenue ?? 0) / max($vendor->products_count ?? 1, 1), 2) }}</strong>
            <small class="dashboard-stat-trend">Per product</small>

        </div>

    </div>

</div>


<!-- REVENUE CHART -->

<div class="dashboard-block">

    <div class="dashboard-block-header">

        <div>

            <h2 class="dashboard-block-title">Revenue Trend</h2>
            <p class="dashboard-block-subtitle">Daily revenue over the last 14 days.</p>

        </div>

    </div>


    <div class="vendor-chart vendor-chart-large">

        <div class="vendor-chart-bars">

            @for($i = 0; $i < 14; $i++)

                <div class="vendor-chart-bar @if($i === 10) vendor-chart-bar-active @endif" style="height: {{ rand(40, 95) }}%"></div>

            @endfor

        </div>


        <div class="vendor-chart-labels">
            <span>1</span>
            <span>3</span>
            <span>5</span>
            <span>7</span>
            <span>9</span>
            <span>11</span>
            <span>13</span>
        </div>

    </div>

</div>


<!-- SALES BY CATEGORY -->

<div class="dashboard-block">

    <div class="dashboard-block-header">

        <div>

            <h2 class="dashboard-block-title">Sales by Category</h2>

        </div>

    </div>


    <div class="vendor-categories">

        @forelse($salesByCategory as $cat)

            @php
                $totalRev = $salesByCategory->sum('total');
                $percentage = $totalRev > 0 ? round(($cat->total / $totalRev) * 100) : 0;
            @endphp

            <div class="vendor-category-row">

                <div>
                    <strong>{{ $cat->category }}</strong>
                    <small>{{ $percentage }}% of revenue</small>
                </div>

                <div class="vendor-category-bar-wrap">
                    <div class="vendor-category-bar" style="width: {{ $percentage }}%"></div>
                </div>

                <span>${{ number_format($cat->total, 2) }}</span>

            </div>

        @empty

            <p style="color: #64748b;">No sales data yet.</p>

        @endforelse

    </div>

</div>

@endsection