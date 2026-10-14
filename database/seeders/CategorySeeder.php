<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'mini_label' => 'DISCOVER',
                'description' => 'Smart products for a smarter life. Discover cutting-edge tech from independent creators.',
                'image' => 'images/categories/technology.jpg',
                'products_count' => 24,
                'vendors_count' => 8,
                'avg_rating' => 4.8,
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'mini_label' => 'EXPRESS',
                'description' => 'Contemporary fashion from independent designers and brands who dare to stand out.',
                'image' => 'images/categories/fashion.jpg',
                'products_count' => 18,
                'vendors_count' => 6,
                'avg_rating' => 4.7,
            ],
            [
                'name' => 'Lifestyle',
                'slug' => 'lifestyle',
                'mini_label' => 'LIVE',
                'description' => 'Everyday objects designed to fit the way you live, work and unwind.',
                'image' => 'images/categories/lifestyle.jpg',
                'products_count' => 16,
                'vendors_count' => 5,
                'avg_rating' => 4.6,
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'mini_label' => 'CARRY',
                'description' => 'Finishing touches — bags, wallets, and details that elevate everyday style.',
                'image' => 'images/products/studio-leather-bag.png',
                'products_count' => 12,
                'vendors_count' => 4,
                'avg_rating' => 4.9,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}