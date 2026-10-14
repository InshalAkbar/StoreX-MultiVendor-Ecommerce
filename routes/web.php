<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ShopController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\VendorDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\AdminLoginController;

/*
|--------------------------------------------------------------------------
| StoreX Routes
|--------------------------------------------------------------------------
*/

// =========================================
// PUBLIC PAGES
// =========================================

Route::get('/', function () {
    return view('home.index');
})->name('home');

Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/vendors', [VendorController::class, 'index'])->name('vendors');
Route::get('/vendors/{slug}', [VendorController::class, 'show'])->name('vendors.show');

Route::get('/about', function () { return view('pages.about'); })->name('about');
Route::get('/contact', function () { return view('pages.contact'); })->name('contact');


// =========================================
// ADMIN LOGIN (SEPARATE)
// =========================================

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.post');
});


// =========================================
// AUTH ROUTES
// =========================================

require __DIR__ . '/auth.php';


// =========================================
// CART / WISHLIST / CHECKOUT
// =========================================

Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

    Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::post('/wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/order/success/{order}', [CheckoutController::class, 'success'])->name('order.success');
});


// =========================================
// DASHBOARD REDIRECT
// =========================================

Route::get('/dashboard', function () {
    return redirect()->route('dashboard.overview');
})->middleware(['auth'])->name('dashboard');


// =========================================
// USER DASHBOARD
// =========================================

Route::middleware(['auth'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        Route::get('/', [UserDashboardController::class, 'overview'])->name('overview');
        Route::get('/orders', [UserDashboardController::class, 'orders'])->name('orders');
        Route::get('/orders/{id}', [UserDashboardController::class, 'orderDetail'])->name('order.detail');
        Route::get('/wishlist', [UserDashboardController::class, 'wishlist'])->name('wishlist');
        Route::get('/addresses', [UserDashboardController::class, 'addresses'])->name('addresses');
        Route::post('/addresses', [UserDashboardController::class, 'storeAddress'])->name('addresses.store');
        Route::post('/addresses/{id}/delete', [UserDashboardController::class, 'deleteAddress'])->name('addresses.delete');
        Route::get('/profile', [UserDashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [UserDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/avatar', [UserDashboardController::class, 'updateAvatar'])->name('profile.avatar');
    });


// =========================================
// VENDOR DASHBOARD
// =========================================

Route::middleware(['auth', 'role:vendor'])
    ->prefix('vendor')
    ->name('vendor.')
    ->group(function () {
        Route::get('/', [VendorDashboardController::class, 'overview'])->name('overview');

        Route::get('/products', [VendorDashboardController::class, 'products'])->name('products');
        Route::get('/products/create', [VendorDashboardController::class, 'productCreate'])->name('products.create');

        Route::get('/orders', [VendorDashboardController::class, 'orders'])->name('orders');
        Route::post('/orders/{id}/status', [VendorDashboardController::class, 'updateOrderStatus'])->name('orders.status');

        Route::get('/analytics', [VendorDashboardController::class, 'analytics'])->name('analytics');

        Route::get('/payouts', [VendorDashboardController::class, 'payouts'])->name('payouts');
        Route::post('/payouts/withdraw', [VendorDashboardController::class, 'withdraw'])->name('payouts.withdraw');

        Route::get('/settings', [VendorDashboardController::class, 'settings'])->name('settings');
        Route::post('/settings', [VendorDashboardController::class, 'updateSettings'])->name('settings.update');
        Route::post('/settings/logo', [VendorDashboardController::class, 'uploadLogo'])->name('settings.logo');
        Route::post('/settings/logo/remove', [VendorDashboardController::class, 'removeLogo'])->name('settings.logo.remove');
    });


// =========================================
// ADMIN DASHBOARD
// =========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'overview'])->name('overview');
        Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
        Route::get('/vendors', [AdminDashboardController::class, 'vendors'])->name('vendors');
        Route::post('/vendors/{id}/approve', [AdminDashboardController::class, 'approveVendor'])->name('vendors.approve');
        Route::post('/vendors/{id}/reject', [AdminDashboardController::class, 'rejectVendor'])->name('vendors.reject');
        Route::get('/products', [AdminDashboardController::class, 'products'])->name('products');
        Route::get('/orders', [AdminDashboardController::class, 'orders'])->name('orders');
        Route::post('/orders/{id}/status', [AdminDashboardController::class, 'updateOrderStatus'])->name('orders.status');
        Route::get('/categories', [AdminDashboardController::class, 'categories'])->name('categories');
        Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
        Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
    });