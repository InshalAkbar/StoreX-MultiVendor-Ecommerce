<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function add(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Please login', 'redirect' => route('login')], 401);
        }

        $request->validate(['product_id' => 'required|exists:products,id']);

        $exists = Wishlist::where('user_id', auth()->id())->where('product_id', $request->product_id)->exists();

        if (!$exists) {
            Wishlist::create(['user_id' => auth()->id(), 'product_id' => $request->product_id]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Added to wishlist!',
            'wishlist_count' => Wishlist::where('user_id', auth()->id())->count(),
        ]);
    }

    public function remove(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Please login'], 401);
        }

        $request->validate(['product_id' => 'required|exists:products,id']);

        Wishlist::where('user_id', auth()->id())->where('product_id', $request->product_id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Removed from wishlist',
            'wishlist_count' => Wishlist::where('user_id', auth()->id())->count(),
        ]);
    }
}