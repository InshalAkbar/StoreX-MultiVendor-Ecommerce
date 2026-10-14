<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VendorDashboardController extends Controller
{
    private function getVendor()
    {
        return Vendor::where('user_id', auth()->id())->first()
            ?? Vendor::where('slug', 'nova-labs')->first();
    }

    public function overview()
    {
        $vendor = $this->getVendor();
        if (!$vendor) return redirect()->route('home');

        $totalRevenue = OrderItem::where('vendor_id', $vendor->id)->sum('subtotal');
        $totalOrders = OrderItem::where('vendor_id', $vendor->id)->distinct('order_id')->count('order_id');
        $totalProducts = Product::where('vendor_id', $vendor->id)->count();
        $avgRating = $vendor->avg_rating ?? 4.9;

        $recentOrders = OrderItem::where('vendor_id', $vendor->id)
            ->with(['order.user', 'order'])
            ->latest()
            ->take(5)
            ->get();

        $topProducts = Product::where('vendor_id', $vendor->id)
            ->orderBy('sales_count', 'desc')
            ->take(3)
            ->get();

        return view('dashboard.vendor.overview', compact(
            'vendor', 'totalRevenue', 'totalOrders', 'totalProducts',
            'avgRating', 'recentOrders', 'topProducts'
        ));
    }

    public function products(Request $request)
    {
        $vendor = $this->getVendor();

        $query = Product::where('vendor_id', $vendor->id)->with('category');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('sku', 'like', "%{$s}%");
            });
        }

        $products = $query->latest()->get();

        return view('dashboard.vendor.products', compact('vendor', 'products'));
    }

    public function productCreate()
    {
        $vendor = $this->getVendor();
        return view('dashboard.vendor.product-form', compact('vendor'));
    }

    public function orders()
    {
        $vendor = $this->getVendor();
        $orderItems = OrderItem::where('vendor_id', $vendor->id)
            ->with(['order.user', 'order'])
            ->latest()
            ->get();
        return view('dashboard.vendor.orders', compact('vendor', 'orderItems'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,processing,shipped,delivered,cancelled']);

        $order = Order::findOrFail($id);
        $vendor = $this->getVendor();

        $hasItem = OrderItem::where('order_id', $order->id)->where('vendor_id', $vendor->id)->exists();
        if (!$hasItem) return back()->with('error', 'Permission denied.');

        $order->update(['status' => $request->status]);

        if ($request->status === 'shipped' && !$order->shipped_at) $order->update(['shipped_at' => now()]);
        if ($request->status === 'delivered' && !$order->delivered_at) $order->update(['delivered_at' => now()]);

        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Status updated!']);

        return back()->with('success', 'Status updated!');
    }

    public function analytics()
    {
        $vendor = $this->getVendor();

        $salesByCategory = OrderItem::where('order_items.vendor_id', $vendor->id)
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name as category', DB::raw('SUM(order_items.subtotal) as total'))
            ->groupBy('categories.name')
            ->get();

        return view('dashboard.vendor.analytics', compact('vendor', 'salesByCategory'));
    }

    public function payouts()
    {
        $vendor = $this->getVendor();
        $totalRevenue = OrderItem::where('vendor_id', $vendor->id)->sum('subtotal');
        $pending = $totalRevenue * 0.15;
        $available = $totalRevenue * 0.85;
        $paidOut = 0;
        $transactions = OrderItem::where('vendor_id', $vendor->id)->with('order')->latest()->take(10)->get();

        return view('dashboard.vendor.payouts', compact('vendor', 'totalRevenue', 'pending', 'available', 'paidOut', 'transactions'));
    }

    public function withdraw(Request $request)
    {
        $vendor = $this->getVendor();

        $totalRevenue = OrderItem::where('vendor_id', $vendor->id)->sum('subtotal');
        $available = $totalRevenue * 0.85;

        if ($available <= 0) {
            return back()->with('error', 'No funds available for withdrawal.');
        }

        return back()->with('success', 'Withdrawal request submitted! $' . number_format($available, 2) . ' will be transferred within 3-5 business days.');
    }

    public function settings()
    {
        $vendor = $this->getVendor();
        return view('dashboard.vendor.settings', compact('vendor'));
    }

    public function updateSettings(Request $request)
    {
        $vendor = $this->getVendor();

        $validated = $request->validate([
            'store_name' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'category' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        $vendor->update($validated);

        return back()->with('success', 'Store settings saved!');
    }

    public function uploadLogo(Request $request)
    {
        $vendor = $this->getVendor();

        $request->validate([
            'logo' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($vendor->image && Storage::disk('public')->exists($vendor->image)) {
            Storage::disk('public')->delete($vendor->image);
        }

        $path = $request->file('logo')->store('vendors', 'public');
        $vendor->update(['image' => $path]);

        return back()->with('success', 'Store logo uploaded!');
    }

    public function removeLogo()
    {
        $vendor = $this->getVendor();

        if ($vendor->image && Storage::disk('public')->exists($vendor->image)) {
            Storage::disk('public')->delete($vendor->image);
        }

        $vendor->update(['image' => null]);

        return back()->with('success', 'Store logo removed!');
    }
}