@extends('layouts.admin')

@section('title', 'Settings — StoreX Admin')

@section('content')

<!-- PAGE HEADER -->

<div class="dashboard-page-header">

    <div>

        <span class="dashboard-page-label">
            SETTINGS
        </span>

        <h1 class="dashboard-page-title">
            Platform <span>settings.</span>
        </h1>

        <p class="dashboard-page-description">
            Configure global StoreX preferences.
        </p>

    </div>

</div>


<!-- GENERAL -->

<div class="dashboard-block">

    <div class="dashboard-block-header">

        <div>

            <h2 class="dashboard-block-title">
                General Settings
            </h2>

            <p class="dashboard-block-subtitle">
                Basic site information.
            </p>

        </div>

    </div>


    <form class="dashboard-form">

        <div class="row g-3">

            <div class="col-md-6">

                <div class="checkout-field">
                    <label for="siteName">Site Name</label>
                    <input type="text" id="siteName" value="StoreX">
                </div>

            </div>


            <div class="col-md-6">

                <div class="checkout-field">
                    <label for="siteEmail">Site Email</label>
                    <input type="email" id="siteEmail" value="hello@storex.com">
                </div>

            </div>


            <div class="col-12">

                <div class="checkout-field">
                    <label for="siteDescription">Site Description</label>
                    <textarea id="siteDescription" rows="3">The marketplace reimagined.</textarea>
                </div>

            </div>

        </div>

    </form>

</div>


<!-- FEES & COMMISSIONS -->

<div class="dashboard-block">

    <div class="dashboard-block-header">

        <div>

            <h2 class="dashboard-block-title">
                Fees & Commissions
            </h2>

            <p class="dashboard-block-subtitle">
                Set platform-wide commission rates.
            </p>

        </div>

    </div>


    <form class="dashboard-form">

        <div class="row g-3">

            <div class="col-md-4">

                <div class="checkout-field">
                    <label for="commissionRate">Commission Rate (%)</label>
                    <input type="number" id="commissionRate" value="10" step="0.1">
                </div>

            </div>


            <div class="col-md-4">

                <div class="checkout-field">
                    <label for="payoutThreshold">Payout Threshold ($)</label>
                    <input type="number" id="payoutThreshold" value="100">
                </div>

            </div>


            <div class="col-md-4">

                <div class="checkout-field">
                    <label for="payoutSchedule">Payout Schedule</label>
                    <select id="payoutSchedule">
                        <option>Weekly</option>
                        <option selected>Bi-weekly</option>
                        <option>Monthly</option>
                    </select>
                </div>

            </div>

        </div>

    </form>

</div>


<!-- FEATURES -->

<div class="dashboard-block">

    <div class="dashboard-block-header">

        <div>

            <h2 class="dashboard-block-title">
                Platform Features
            </h2>

            <p class="dashboard-block-subtitle">
                Enable or disable features.
            </p>

        </div>

    </div>


    <div class="admin-features">

        <label class="admin-feature">

            <input type="checkbox" checked>

            <div>

                <strong>New Vendor Registrations</strong>
                <small>Allow new vendors to register.</small>

            </div>

            <span class="admin-feature-toggle"></span>

        </label>


        <label class="admin-feature">

            <input type="checkbox" checked>

            <div>

                <strong>Product Reviews</strong>
                <small>Allow customers to leave reviews.</small>

            </div>

            <span class="admin-feature-toggle"></span>

        </label>


        <label class="admin-feature">

            <input type="checkbox" checked>

            <div>

                <strong>Coupon Codes</strong>
                <small>Enable coupon code system.</small>

            </div>

            <span class="admin-feature-toggle"></span>

        </label>


        <label class="admin-feature">

            <input type="checkbox">

            <div>

                <strong>Guest Checkout</strong>
                <small>Allow users to checkout without account.</small>

            </div>

            <span class="admin-feature-toggle"></span>

        </label>

    </div>

</div>


<!-- SAVE -->

<div class="dashboard-form-actions">

    <button type="button" class="btn-storex">
        Save All Settings
        <span>→</span>
    </button>

</div>

@endsection