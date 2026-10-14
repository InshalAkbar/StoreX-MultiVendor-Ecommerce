@extends('layouts.admin')

@section('title', 'Reports — StoreX Admin')

@section('content')

<!-- PAGE HEADER -->

<div class="dashboard-page-header">

    <div>

        <span class="dashboard-page-label">
            REPORTS
        </span>

        <h1 class="dashboard-page-title">
            Marketplace <span>reports.</span>
        </h1>

        <p class="dashboard-page-description">
            Deep analytics and insights for StoreX.
        </p>

    </div>


    <select class="vendor-chart-select">
        <option>Last 30 days</option>
        <option>Last 7 days</option>
        <option>Last 90 days</option>
        <option>This year</option>
    </select>

</div>


<!-- STATS -->

<div class="dashboard-stats">

    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-purple">
            $
        </div>

        <div class="dashboard-stat-info">
            <span>Total Revenue</span>
            <strong>$847,209</strong>
            <small class="dashboard-stat-trend dashboard-stat-trend-up">
                ↑ 18.2%
            </small>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-teal">
            ◭
        </div>

        <div class="dashboard-stat-info">
            <span>Total Visitors</span>
            <strong>384,219</strong>
            <small class="dashboard-stat-trend dashboard-stat-trend-up">
                ↑ 12.4%
            </small>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-pink">
            ⚡
        </div>

        <div class="dashboard-stat-info">
            <span>Conversion Rate</span>
            <strong>3.2%</strong>
            <small class="dashboard-stat-trend dashboard-stat-trend-up">
                ↑ 0.4%
            </small>
        </div>

    </div>


    <div class="dashboard-stat-card">

        <div class="dashboard-stat-icon dashboard-stat-icon-amber">
            ⌛
        </div>

        <div class="dashboard-stat-info">
            <span>Avg Order Value</span>
            <strong>$67.90</strong>
            <small class="dashboard-stat-trend dashboard-stat-trend-up">
                ↑ $4.20
            </small>
        </div>

    </div>

</div>


<!-- BIG CHART -->

<div class="dashboard-block">

    <div class="dashboard-block-header">

        <div>

            <h2 class="dashboard-block-title">
                Revenue Trend
            </h2>

            <p class="dashboard-block-subtitle">
                Platform-wide revenue over the last 14 days.
            </p>

        </div>

    </div>


    <div class="vendor-chart vendor-chart-large">

        <div class="vendor-chart-bars">

            <div class="vendor-chart-bar" style="height: 42%"></div>
            <div class="vendor-chart-bar" style="height: 58%"></div>
            <div class="vendor-chart-bar" style="height: 48%"></div>
            <div class="vendor-chart-bar" style="height: 65%"></div>
            <div class="vendor-chart-bar" style="height: 72%"></div>
            <div class="vendor-chart-bar" style="height: 55%"></div>
            <div class="vendor-chart-bar" style="height: 68%"></div>
            <div class="vendor-chart-bar" style="height: 82%"></div>
            <div class="vendor-chart-bar" style="height: 76%"></div>
            <div class="vendor-chart-bar" style="height: 88%"></div>
            <div class="vendor-chart-bar vendor-chart-bar-active" style="height: 92%"></div>
            <div class="vendor-chart-bar" style="height: 74%"></div>
            <div class="vendor-chart-bar" style="height: 68%"></div>
            <div class="vendor-chart-bar" style="height: 78%"></div>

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


<!-- ROW: TOP VENDORS + TOP CATEGORIES -->

<div class="dashboard-row">

    <div class="dashboard-block dashboard-block-wide">

        <div class="dashboard-block-header">

            <div>

                <h2 class="dashboard-block-title">
                    Top Vendors
                </h2>

            </div>

        </div>


        <div class="vendor-top-products">

            <div class="vendor-top-product">

                <div class="vendor-top-rank">1</div>

                <img src="{{ asset('images/products/aero-wireless-headphones.png') }}" alt="Nova Labs">

                <div>
                    <strong>Nova Labs</strong>
                    <small>142 orders this month</small>
                </div>

                <span>$284,120</span>

            </div>


            <div class="vendor-top-product">

                <div class="vendor-top-rank">2</div>

                <img src="{{ asset('images/products/nova-essential-jacket.png') }}" alt="Atelier 09">

                <div>
                    <strong>Atelier 09</strong>
                    <small>98 orders this month</small>
                </div>

                <span>$184,390</span>

            </div>


            <div class="vendor-top-product">

                <div class="vendor-top-rank">3</div>

                <img src="{{ asset('images/products/vertex-smart-lamp.png') }}" alt="Form & Home">

                <div>
                    <strong>Form & Home</strong>
                    <small>76 orders this month</small>
                </div>

                <span>$126,780</span>

            </div>

        </div>

    </div>


    <div class="dashboard-block dashboard-block-narrow">

        <div class="dashboard-block-header">

            <div>

                <h2 class="dashboard-block-title">
                    Traffic Sources
                </h2>

            </div>

        </div>


        <div class="vendor-sources">

            <div class="vendor-source">
                <span class="vendor-source-dot vendor-source-direct"></span>
                <div>
                    <strong>Direct</strong>
                    <small>42%</small>
                </div>
            </div>

            <div class="vendor-source">
                <span class="vendor-source-dot vendor-source-search"></span>
                <div>
                    <strong>Search</strong>
                    <small>31%</small>
                </div>
            </div>

            <div class="vendor-source">
                <span class="vendor-source-dot vendor-source-social"></span>
                <div>
                    <strong>Social</strong>
                    <small>18%</small>
                </div>
            </div>

            <div class="vendor-source">
                <span class="vendor-source-dot vendor-source-other"></span>
                <div>
                    <strong>Other</strong>
                    <small>9%</small>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection