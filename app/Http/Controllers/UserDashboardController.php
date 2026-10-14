<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserDashboardController extends Controller
{
    /**
     * User dashboard overview — real stats
     */
    public function overview()
    {
        $user = auth()->user();

        $totalOrders = $user->orders()->count();
        $activeOrders = $user->orders()
            ->whereIn('status', ['pending', 'processing', 'shipped'])
            ->count();
        $wishlistCount = $user->wishlists()->count();
        $cartCount = $user->cartItems()->sum('quantity');
        $totalSpent = $user->orders()->sum('total');

        $recentOrders = $user->orders()
            ->with('items')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.user.overview', compact(
            'user',
            'totalOrders',
            'activeOrders',
            'wishlistCount',
            'cartCount',
            'totalSpent',
            'recentOrders'
        ));
    }


    /**
     * User's order list
     */
    public function orders()
    {
        $orders = auth()->user()
            ->orders()
            ->with('items')
            ->latest()
            ->get();

        return view('dashboard.user.orders', compact('orders'));
    }


    /**
     * Single order detail
     */
    public function orderDetail($id)
    {
        $order = auth()->user()
            ->orders()
            ->with('items')
            ->findOrFail($id);

        return view('dashboard.user.order-detail', compact('order'));
    }


    /**
     * User wishlist — real data
     */
    public function wishlist()
    {
        $wishlistItems = auth()->user()
            ->wishlists()
            ->with('product.category', 'product.vendor')
            ->latest()
            ->get();

        return view('dashboard.user.wishlist', compact('wishlistItems'));
    }


    /**
     * User addresses — real data
     */
    public function addresses()
    {
        $addresses = auth()->user()
            ->addresses()
            ->latest()
            ->get();

        return view('dashboard.user.addresses', compact('addresses'));
    }


    /**
     * Store a new address
     */
    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:30',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip' => 'required|string|max:20',
            'country' => 'required|string|max:100',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['is_default'] = $request->has('is_default');

        // Agar is_default true hai to baaki sab false karo
        if ($validated['is_default']) {
            auth()->user()->addresses()->update(['is_default' => false]);
        }

        Address::create($validated);

        return redirect()
            ->route('dashboard.addresses')
            ->with('success', 'Address added successfully!');
    }


    /**
     * Delete an address
     */
    public function deleteAddress($id)
    {
        $address = auth()->user()
            ->addresses()
            ->findOrFail($id);

        $address->delete();

        return redirect()
            ->route('dashboard.addresses')
            ->with('success', 'Address deleted!');
    }


    /**
     * User profile — real data
     */
    public function profile()
    {
        $user = auth()->user();

        return view('dashboard.user.profile', compact('user'));
    }


    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('dashboard.profile')
            ->with('success', 'Profile updated successfully!');
    }


    /**
     * Update avatar (upload/remove)
     */
    public function updateAvatar(Request $request)
    {
        $user = auth()->user();

        // Remove avatar
        if ($request->has('remove_avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->update(['avatar' => null]);

            return redirect()
                ->route('dashboard.profile')
                ->with('success', 'Avatar removed!');
        }

        // Upload new avatar
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Purana avatar delete karo
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');

        $user->update(['avatar' => $path]);

        return redirect()
            ->route('dashboard.profile')
            ->with('success', 'Avatar uploaded successfully!');
    }
}