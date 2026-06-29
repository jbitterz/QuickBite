<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Restaurant;
use App\Models\Rider;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        /* =======================
           CUSTOMER
        ======================== */
        $customerUser = User::create([
            'name' => 'John Doe',
            'username' => 'john_customer',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '09171234567',
            'address' => '123 Customer St, Cityville',
        ]);

        Customer::create([
            'user_id' => $customerUser->id,
            'name' => $customerUser->name,
            'phone' => $customerUser->phone,
            'address' => $customerUser->address,
        ]);

        /* =======================
           RESTAURANTS
        ======================== */
        $restaurants = [
            [
                'name' => 'Pasta Palace',
                'username' => 'pasta_palace',
                'email' => 'pasta@example.com',
                'phone' => '09382472874',
                'address' => '555 Restaurant St, Frontville',
                'image' => 'pastaplace.jpeg',
            ],
            [
                'name' => 'Burger Bistro',
                'username' => 'burger_bistro',
                'email' => 'burger@example.com',
                'phone' => '09481234567',
                'address' => '777 Burger Lane, Townsville',
                'image' => 'burgerbistro.jpg',
            ],
            [
                'name' => 'Sushi Central',
                'username' => 'sushi_central',
                'email' => 'sushi@example.com',
                'phone' => '09281234567',
                'address' => '999 Sushi Ave, Citytown',
                'image' => 'sushicentral.jpg',
            ],
            [
                'name' => 'Grill House',
                'username' => 'grill_house',
                'email' => 'grill@example.com',
                'phone' => '09181230001',
                'address' => '101 Grill Road, Heat City',
                'image' => 'grillhouse.jpg',
            ],
            [
                'name' => 'Coffee Corner',
                'username' => 'coffee_corner',
                'email' => 'coffee@example.com',
                'phone' => '09181230002',
                'address' => '202 Brew Street, Bean Town',
                'image' => 'coffeecorner.jpg',
            ],
            [
                'name' => 'Pizza Hub',
                'username' => 'pizza_hub',
                'email' => 'pizza@example.com',
                'phone' => '09181230003',
                'address' => '303 Slice Ave, Cheesetown',
                'image' => 'pizzahub.jpg',
            ],
            [
                'name' => 'Fresh Bites',
                'username' => 'fresh_bites',
                'email' => 'fresh@example.com',
                'phone' => '09181230004',
                'address' => '404 Healthy Lane, Green City',
                'image' => 'freshbites.jpg',
            ],
        ];

        foreach ($restaurants as $rest) {
            $restaurantUser = User::create([
                'name' => $rest['name'],
                'username' => $rest['username'],
                'email' => $rest['email'],
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
                'phone' => $rest['phone'],
                'address' => $rest['address'],
            ]);

            Restaurant::create([
                'name' => $restaurantUser->name,
                'address' => $restaurantUser->address,
                'owner_id' => $restaurantUser->id,
                'image' => $rest['image'],
            ]);
        }

        /* =======================
           RIDER
        ======================== */
        $riderUser = User::create([
            'name' => 'Joey Rider',
            'username' => 'rider_joe',
            'email' => 'joe@example.com',
            'password' => Hash::make('password123'),
            'role' => 'rider',
            'phone' => '09179876543',
            'address' => 'Bisag Asa gud',
        ]);

        Rider::create([
            'user_id' => $riderUser->id,
            'vehicle_type' => 'Motorcycle',
            'license_plate' => 'ABC-123',
        ]);
    }
}
