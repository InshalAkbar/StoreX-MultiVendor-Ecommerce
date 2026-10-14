<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Show cart page
     */
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to view cart');
        }

        $cartItems = Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();

        $subtotal = 0;
        foreach ($cartItems as $item) {
            if ($item->product) {
                $subtotal += $item->product->price * $item->quantity;
            }
        }

        $shipping = 0;
        $tax = round($subtotal * 0.08, 2);
        $total = $subtotal + $shipping + $tax;

        return view('cart.index', compact('cartItems', 'subtotal', 'shipping', 'tax', 'total'));
    }


    /**
     * Add product to cart
     */
    public function add(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to add items to cart');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $quantity = $request->quantity ?? 1;

        // Check if item already in cart
        $existing = Cart::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($existing) {
            $existing->update(['quantity' => $existing->quantity + $quantity]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'quantity' => $quantity,
            ]);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Added to cart!',
                'cart_count' => $this->getCartCount(),
            ]);
        }

        return redirect()->back()->with('success', 'Added to cart!');
    }


    /**
     * Update cart item quantity
     */
    public function update(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Please login'], 401);
        }

        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', auth()->id())->findOrFail($request->cart_id);
        $cart->update(['quantity' => $request->quantity]);

        // Recalculate totals
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();

        $subtotal = 0;
        foreach ($cartItems as $item) {
            if ($item->product) {
                $subtotal += $item->product->price * $item->quantity;
            }
        }

        $tax = round($subtotal * 0.08, 2);
        $total = $subtotal + $tax;

        return response()->json([
            'success' => true,
            'subtotal' => number_format($subtotal, 2),
            'tax' => number_format($tax, 2),
            'total' => number_format($total, 2),
            'cart_count' => $this->getCartCount(),
        ]);
    }


    /**
     * Remove item from cart
     */
    public function remove(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'cart_id' => 'required|exists:carts,id',
        ]);

        Cart::where('user_id', auth()->id())
            ->where('id', $request->cart_id)
            ->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed',
                'cart_count' => $this->getCartCount(),
            ]);
        }

        return redirect()->route('cart')->with('success', 'Item removed!');
    }


    /**
     * Get cart count
     */
    private function getCartCount()
    {
        if (!auth()->check()) return 0;

        return Cart::where('user_id', auth()->id())->sum('quantity');
    }
}