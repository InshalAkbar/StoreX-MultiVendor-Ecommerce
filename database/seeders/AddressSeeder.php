<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        $john = User::where('email', 'john@example.com')->first();

        if ($john) {

            Address::create([
                'user_id' => $john->id,
                'label' => 'default',
                'name' => 'John Doe',
                'phone' => '+1 (555) 000-0000',
                'address' => '123 Main Street, Apt 4B',
                'city' => 'New York',
                'state' => 'NY',
                'zip' => '10001',
                'country' => 'United States',
                'is_default' => true,
            ]);

            Address::create([
                'user_id' => $john->id,
                'label' => 'home',
                'name' => 'John Doe',
                'phone' => '+1 (555) 111-1111',
                'address' => '456 Oak Avenue, Suite 12',
                'city' => 'Brooklyn',
                'state' => 'NY',
                'zip' => '11201',
                'country' => 'United States',
                'is_default' => false,
            ]);
        }
    }
}