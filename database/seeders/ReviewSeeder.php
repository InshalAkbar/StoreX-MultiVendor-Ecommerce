<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $sarah = User::where('email', 'sarah@example.com')->first();
        $john = User::where('email', 'john@example.com')->first();

        if ($sarah && $john) {

            Review::create([
                'user_id' => $sarah->id,
                'product_id' => 1,
                'vendor_id' => 1,
                'rating' => 5,
                'comment' => 'Exceptional quality. The headphones exceeded my expectations — incredible sound and they look stunning in person.',
                'is_approved' => true,
            ]);

            Review::create([
                'user_id' => $john->id,
                'product_id' => 1,
                'vendor_id' => 1,
                'rating' => 5,
                'comment' => 'Fast shipping, beautiful packaging, and the product itself is fantastic.',
                'is_approved' => true,
            ]);
        }
    }
}