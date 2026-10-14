<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function overview()
    {
        $totalRevenue = Order::sum('total');
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $totalVendors = Vendor::count();

        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $pendingVendors = Vendor::where('is_verified', false)->take(5)->get();
        $salesByCategory = Category::withCount('products')->get();

        // Admin activity monitoring
        $recentUsers = User::latest()->take(5)->get();
        $recentCarts = Cart::with('user', 'product')->latest()->take(5)->get();
        $recentWishlists = Wishlist::with('user', 'product')->latest()->take(5)->get();

        return view('dashboard.admin.overview', compact(
            'totalRevenue', 'totalOrders', 'totalUsers', 'totalVendors',
            'recentOrders', 'pendingVendors', 'salesByCategory',
            'recentUsers', 'recentCarts', 'recentWishlists'
        ));
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(12);   // ← 12 per page

        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $vendorCount = User::where('role', 'vendor')->count();
        $suspended = User::where('is_active', false)->count();

        return view('dashboard.admin.users', compact('users', 'totalUsers', 'activeUsers', 'vendorCount', 'suspended'));
    }

    public function vendors()
    {
        $vendors = Vendor::with('user')->latest()->get();
        $pendingVendors = Vendor::where('is_verified', false)->get();
        return view('dashboard.admin.vendors', compact('vendors', 'pendingVendors'));
    }

    public function approveVendor($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['is_verified' => true]);

        if (request()->ajax()) return response()->json(['success' => true, 'message' => $vendor->store_name . ' approved!']);
        return back()->with('success', 'Vendor approved!');
    }

    public function rejectVendor($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['is_verified' => false, 'is_active' => false]);

        if (request()->ajax()) return response()->json(['success' => true, 'message' => $vendor->store_name . ' rejected']);
        return back()->with('success', 'Vendor rejected');
    }

    public function products(Request $request)
    {
        $query = Product::with('vendor', 'category');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('sku', 'like', "%{$s}%");
            });
        }

        $products = $query->latest()->paginate(12);   // ← 12 per page (was 20)

        return view('dashboard.admin.products', compact('products'));
    }

    public function orders(Request $request)
    {
        $query = Order::with('user', 'items');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        $orders = $query->latest()->paginate(12);   // ← 12 per page

        return view('dashboard.admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,processing,shipped,delivered,cancelled']);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        if ($request->status === 'shipped' && !$order->shipped_at) $order->update(['shipped_at' => now()]);
        if ($request->status === 'delivered' && !$order->delivered_at) $order->update(['delivered_at' => now()]);

        if ($request->ajax()) return response()->json([
            'success' => true,
            'message' => 'Order #' . $order->order_number . ' → ' . ucfirst($request->status),
        ]);

        return back()->with('success', 'Status updated!');
    }

    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return view('dashboard.admin.categories', compact('categories'));
    }

    public function reports()
    {
        $totalRevenue = Order::sum('total');
        $totalOrders = Order::count();
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        $topVendors = Vendor::orderBy('total_revenue', 'desc')->take(3)->get();

        return view('dashboard.admin.reports', compact('totalRevenue', 'totalOrders', 'avgOrderValue', 'topVendors'));
    }

    public function settings()
    {
        return view('dashboard.admin.settings');
    }
}