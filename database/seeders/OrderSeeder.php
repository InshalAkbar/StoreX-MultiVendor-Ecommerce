<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Demo Customer
        $customer = User::firstOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        // Second customer
        $sarah = User::firstOrCreate(
            ['email' => 'sarah@example.com'],
            [
                'name' => 'Sarah M.',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        $orders = [
            [
                'user_id' => $customer->id,
                'order_number' => 'STX-2024-1187',
                'status' => 'shipped',
                'payment_method' => 'card',
                'payment_status' => 'paid',
                'shipping_name' => 'John Doe',
                'shipping_phone' => '+1 (555) 000-0000',
                'shipping_address' => '123 Main Street, Apt 4B',
                'shipping_city' => 'New York',
                'shipping_state' => 'NY',
                'shipping_zip' => '10001',
                'shipping_country' => 'United States',
                'items' => [
                    ['product_id' => 1, 'quantity' => 1],
                    ['product_id' => 2, 'quantity' => 2],
                ],
            ],
            [
                'user_id' => $customer->id,
                'order_number' => 'STX-2024-1182',
                'status' => 'delivered',
                'payment_method' => 'paypal',
                'payment_status' => 'paid',
                'shipping_name' => 'John Doe',
                'shipping_phone' => '+1 (555) 000-0000',
                'shipping_address' => '123 Main Street, Apt 4B',
                'shipping_city' => 'New York',
                'shipping_state' => 'NY',
                'shipping_zip' => '10001',
                'shipping_country' => 'United States',
                'items' => [
                    ['product_id' => 4, 'quantity' => 1],
                    ['product_id' => 3, 'quantity' => 1],
                ],
            ],
            [
                'user_id' => $sarah->id,
                'order_number' => 'STX-2024-1176',
                'status' => 'pending',
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'shipping_name' => 'Sarah M.',
                'shipping_phone' => '+1 (555) 111-1111',
                'shipping_address' => '456 Oak Avenue, Suite 12',
                'shipping_city' => 'Brooklyn',
                'shipping_state' => 'NY',
                'shipping_zip' => '11201',
                'shipping_country' => 'United States',
                'items' => [
                    ['product_id' => 5, 'quantity' => 1],
                ],
            ],
        ];

        foreach ($orders as $orderData) {

            $items = $orderData['items'];
            unset($orderData['items']);

            $subtotal = 0;

            foreach ($items as $item) {

                $product = Product::find($item['product_id']);

                $subtotal += $product->price * $item['quantity'];
            }

            $tax = round($subtotal * 0.08, 2);
            $shipping = 0;
            $total = $subtotal + $tax + $shipping;

            $orderData['subtotal'] = $subtotal;
            $orderData['tax'] = $tax;
            $orderData['shipping'] = $shipping;
            $orderData['total'] = $total;

            $order = Order::create($orderData);

            foreach ($items as $item) {

                $product = Product::find($item['product_id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'vendor_id' => $product->vendor_id,
                    'product_name' => $product->name,
                    'product_image' => $product->image,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $product->price * $item['quantity'],
                ]);
            }
        }
    }
}