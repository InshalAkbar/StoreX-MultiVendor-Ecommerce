<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            [
                'user' => [
                    'name' => 'Nova Labs',
                    'email' => 'nova@storex.com',
                    'password' => Hash::make('password'),
                    'role' => 'vendor',
                ],
                'vendor' => [
                    'store_name' => 'Nova Labs',
                    'slug' => 'nova-labs',
                    'avatar' => 'NL',
                    'category' => 'TECHNOLOGY',
                    'tagline' => 'Smart technology designed for modern living.',
                    'description' => 'Smart technology designed for modern living. Discover products built with precision and purpose.',
                    'about_title' => 'Designing the future.',
                    'about_body' => 'Nova Labs is an independent technology studio focused on creating products that blend elegant design with practical innovation.',
                    'about_body_2' => 'Founded in 2020, our team of designers and engineers work at the intersection of form and function.',
                    'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1800&q=85',
                    'email' => 'hello@novalabs.com',
                    'phone' => '+1 (555) 000-0001',
                    'location' => 'Copenhagen, Denmark',
                    'specialty' => 'Audio & Wearables',
                    'response_time' => 'Under 4 hours',
                    'shipping_info' => 'Worldwide',
                    'products_count' => 24,
                    'avg_rating' => 4.9,
                    'reviews_count' => 1200,
                    'since' => 2020,
                    'total_revenue' => 284120,
                    'is_verified' => true,
                ],
            ],
            [
                'user' => [
                    'name' => 'Atelier 09',
                    'email' => 'atelier@storex.com',
                    'password' => Hash::make('password'),
                    'role' => 'vendor',
                ],
                'vendor' => [
                    'store_name' => 'Atelier 09',
                    'slug' => 'atelier-09',
                    'avatar' => 'A9',
                    'category' => 'FASHION',
                    'tagline' => 'Contemporary pieces made for effortless expression.',
                    'description' => 'Contemporary pieces made for effortless expression. Timeless design meets modern craft.',
                    'about_title' => 'Crafted with intention.',
                    'about_body' => 'Atelier 09 creates contemporary wardrobe essentials with a focus on silhouette, texture and lasting quality.',
                    'about_body_2' => 'Founded in 2019 in Paris, our studio works with a small network of European makers who share our commitment to craft.',
                    'image' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1800&q=85',
                    'email' => 'hi@atelier09.com',
                    'phone' => '+1 (555) 000-0002',
                    'location' => 'Paris, France',
                    'specialty' => 'Ready-to-Wear',
                    'response_time' => 'Under 6 hours',
                    'shipping_info' => 'Europe & US',
                    'products_count' => 18,
                    'avg_rating' => 4.8,
                    'reviews_count' => 892,
                    'since' => 2019,
                    'total_revenue' => 184390,
                    'is_verified' => true,
                ],
            ],
            [
                'user' => [
                    'name' => 'Form & Home',
                    'email' => 'form@storex.com',
                    'password' => Hash::make('password'),
                    'role' => 'vendor',
                ],
                'vendor' => [
                    'store_name' => 'Form & Home',
                    'slug' => 'form-and-home',
                    'avatar' => 'FH',
                    'category' => 'LIFESTYLE',
                    'tagline' => 'Objects and spaces designed around everyday rituals.',
                    'description' => 'Objects and spaces designed around everyday rituals. Minimal forms, honest materials.',
                    'about_title' => 'Living, simplified.',
                    'about_body' => 'Form & Home designs objects for considered living.',
                    'about_body_2' => 'Our studio works with local makers in Scandinavia to produce small-batch, thoughtfully-sourced homeware.',
                    'image' => 'https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&w=1800&q=85',
                    'email' => 'hi@formandhome.com',
                    'phone' => '+1 (555) 000-0003',
                    'location' => 'Stockholm, Sweden',
                    'specialty' => 'Home & Living',
                    'response_time' => 'Under 8 hours',
                    'shipping_info' => 'Worldwide',
                    'products_count' => 16,
                    'avg_rating' => 4.7,
                    'reviews_count' => 624,
                    'since' => 2021,
                    'total_revenue' => 126780,
                    'is_verified' => true,
                ],
            ],
        ];

        foreach ($vendors as $data) {

            $user = User::create($data['user']);

            $data['vendor']['user_id'] = $user->id;

            Vendor::create($data['vendor']);
        }
    }
}