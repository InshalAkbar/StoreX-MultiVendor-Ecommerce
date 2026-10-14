<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Show checkout page
     */
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $cartItems = Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        $subtotal = 0;
        foreach ($cartItems as $item) {
            if ($item->product) {
                $subtotal += $item->product->price * $item->quantity;
            }
        }

        $shipping = 0;
        $tax = round($subtotal * 0.08, 2);
        $total = $subtotal + $shipping + $tax;

        return view('checkout.index', compact('cartItems', 'subtotal', 'shipping', 'tax', 'total'));
    }


    /**
     * Place order
     */
    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'payment_method' => 'required|in:card,paypal,cod',
        ]);

        $cartItems = Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Cart is empty!');
        }

        DB::beginTransaction();

        try {

            $subtotal = 0;
            foreach ($cartItems as $item) {
                if ($item->product) {
                    $subtotal += $item->product->price * $item->quantity;
                }
            }

            $tax = round($subtotal * 0.08, 2);
            $shipping = 0;
            $total = $subtotal + $shipping + $tax;

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'STX-' . date('Y') . '-' . strtoupper(uniqid()),
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'tax' => $tax,
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'paid',
                'shipping_name' => $request->first_name . ' ' . $request->last_name,
                'shipping_phone' => $request->phone,
                'shipping_address' => $request->address,
                'shipping_city' => $request->city,
                'shipping_state' => $request->state,
                'shipping_zip' => $request->zip,
                'shipping_country' => $request->country,
                'notes' => $request->notes,
            ]);

            // Create order items
            foreach ($cartItems as $item) {
                if ($item->product) {

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product->id,
                        'vendor_id' => $item->product->vendor_id,
                        'product_name' => $item->product->name,
                        'product_image' => $item->product->image,
                        'price' => $item->product->price,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->product->price * $item->quantity,
                    ]);

                    // Update product stock and sales
                    $item->product->decrement('stock', $item->quantity);
                    $item->product->increment('sales_count', $item->quantity);
                }
            }

            // Clear cart
            Cart::where('user_id', auth()->id())->delete();

            DB::commit();

            return redirect()->route('order.success', $order->id);

        } catch (\Exception $e) {

            DB::rollback();

            return redirect()->back()->with('error', 'Order failed: ' . $e->getMessage());
        }
    }


    /**
     * Show order success
     */
    public function success($orderId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $order = Order::where('user_id', auth()->id())
            ->with('items')
            ->findOrFail($orderId);

        return view('order.success', compact('order'));
    }
}