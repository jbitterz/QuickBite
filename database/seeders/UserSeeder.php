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
        // Seed Customer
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






// Seed multiple Restaurant users
         $restaurants = [
            [
                'name' => 'Pasta Palace',
                'username' => 'pasta_palace',
                'email' => 'pasta@example.com',
                'phone' => '093824728747',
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
                'image' => $rest['image'], // Make sure the file exists in storage/app/public/restaurant_images
            ]);
        }




        // Seed Rider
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
