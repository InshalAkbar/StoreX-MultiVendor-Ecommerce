@extends('layouts.vendor')

@section('title', 'Add Product — StoreX')

@section('content')

<div class="dashboard-page-header">

    <div>

        <a href="{{ route('vendor.products') }}" class="dashboard-back-link">
            ← Back to Products
        </a>

        <span class="dashboard-page-label">
            NEW PRODUCT
        </span>

        <h1 class="dashboard-page-title">
            Add a <span>product.</span>
        </h1>

        <p class="dashboard-page-description">
            Fill in the details below to list a new product in your store.
        </p>

    </div>

</div>


<div class="row g-5">

    <div class="col-lg-8">

        <div class="dashboard-block">

            <div class="dashboard-block-header">

                <div>

                    <h2 class="dashboard-block-title">
                        Basic Information
                    </h2>

                    <p class="dashboard-block-subtitle">
                        Product name and description.
                    </p>

                </div>

            </div>


            <div class="row g-3">

                <div class="col-12">

                    <div class="checkout-field">

                        <label for="productName">
                            Product Name
                        </label>

                        <input
                            type="text"
                            id="productName"
                            placeholder="e.g., Aero Wireless Headphones"
                        >

                    </div>

                </div>


                <div class="col-12">

                    <div class="checkout-field">

                        <label for="productDescription">
                            Description
                        </label>

                        <textarea
                            id="productDescription"
                            rows="5"
                            placeholder="Describe your product..."
                        ></textarea>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="checkout-field">

                        <label for="productCategory">
                            Category
                        </label>

                        <select id="productCategory">

                            <option value="">Select category</option>
                            <option value="technology">Technology</option>
                            <option value="fashion">Fashion</option>
                            <option value="lifestyle">Lifestyle</option>
                            <option value="accessories">Accessories</option>

                        </select>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="checkout-field">

                        <label for="productSku">
                            SKU
                        </label>

                        <input
                            type="text"
                            id="productSku"
                            placeholder="e.g., AERO-WH-001"
                        >

                    </div>

                </div>

            </div>

        </div>


        <div class="dashboard-block">

            <div class="dashboard-block-header">

                <div>

                    <h2 class="dashboard-block-title">
                        Pricing & Stock
                    </h2>

                    <p class="dashboard-block-subtitle">
                        Set the price and inventory.
                    </p>

                </div>

            </div>


            <div class="row g-3">

                <div class="col-md-4">

                    <div class="checkout-field">
                        <label for="productPrice">Price ($)</label>
                        <input type="number" id="productPrice" placeholder="129.00" step="0.01">
                    </div>

                </div>


                <div class="col-md-4">

                    <div class="checkout-field">
                        <label for="productComparePrice">Compare Price ($)</label>
                        <input type="number" id="productComparePrice" placeholder="159.00" step="0.01">
                    </div>

                </div>


                <div class="col-md-4">

                    <div class="checkout-field">
                        <label for="productStock">Stock Quantity</label>
                        <input type="number" id="productStock" placeholder="100">
                    </div>

                </div>

            </div>

        </div>


        <div class="dashboard-block">

            <div class="dashboard-block-header">

                <div>

                    <h2 class="dashboard-block-title">
                        Product Images
                    </h2>

                    <p class="dashboard-block-subtitle">
                        Upload up to 5 images.
                    </p>

                </div>

            </div>


            <div class="vendor-upload-zone">

                <div class="vendor-upload-icon">
                    ↑
                </div>

                <strong>
                    Drag and drop images here
                </strong>

                <p>
                    or click to browse · PNG, JPG (max 5MB each)
                </p>

            </div>

        </div>

    </div>


    <div class="col-lg-4">

        <div class="dashboard-block">

            <div class="dashboard-block-header">

                <div>

                    <h2 class="dashboard-block-title">
                        Status
                    </h2>

                </div>

            </div>


            <div class="vendor-status-options">

                <label class="vendor-status-option">

                    <input type="radio" name="productStatus" value="active" checked>

                    <span class="vendor-status-dot vendor-status-dot-active"></span>

                    <div>
                        <strong>Active</strong>
                        <small>Visible in store.</small>
                    </div>

                </label>


                <label class="vendor-status-option">

                    <input type="radio" name="productStatus" value="draft">

                    <span class="vendor-status-dot vendor-status-dot-draft"></span>

                    <div>
                        <strong>Draft</strong>
                        <small>Save as draft.</small>
                    </div>

                </label>

            </div>

        </div>


        <div class="dashboard-block vendor-publish-block">

            <button type="button" class="vendor-publish-btn">

                Publish Product

                <span>→</span>

            </button>

            <button type="button" class="vendor-save-draft-btn">

                Save as Draft

            </button>

        </div>

    </div>

</div>

@endsection