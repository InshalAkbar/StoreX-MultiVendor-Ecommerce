<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Product;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::active()->verified()->get();
        return view('vendors.index', compact('vendors'));
    }

    public function show($slug)
    {
        $vendor = Vendor::where('slug', $slug)->firstOrFail();
        $products = Product::where('vendor_id', $vendor->id)
            ->active()
            ->paginate(12);
        return view('vendors.show', compact('vendor', 'products'));
    }
}