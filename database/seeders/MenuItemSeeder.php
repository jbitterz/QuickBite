<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Restaurant;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run()
    {
        // Get all restaurants
        $restaurants = Restaurant::all();

        foreach ($restaurants as $restaurant) {
            // Create unique sample menu items based on restaurant name
            if (str_contains($restaurant->name, 'Pasta Palace')) {
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Margherita Pizza',
                    'description' => 'Classic pizza with tomato sauce, mozzarella, and basil.',
                    'price' => 250.00,
                    'image' => 'menu_images/pizza.jpg',
                ]);

                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Spaghetti Carbonara',
                    'description' => 'Creamy pasta with bacon, eggs, and Parmesan cheese.',
                    'price' => 220.00,
                    'image' => 'menu_images/spaghetti.jpg',
                ]);

                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Caesar Salad',
                    'description' => 'Fresh romaine lettuce with Caesar dressing and croutons.',
                    'price' => 120.00,
                    'image' => 'menu_images/salad.jpg',
                ]);
            } elseif (str_contains($restaurant->name, 'Burger Bistro')) {
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Classic Cheeseburger',
                    'description' => 'Juicy beef patty with cheese, lettuce, tomato, and pickles.',
                    'price' => 200.00,
                    'image' => 'menu_images/cheeseburger.jpg',
                ]);

                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'French Fries',
                    'description' => 'Crispy golden fries served with ketchup.',
                    'price' => 80.00,
                    'image' => 'menu_images/fries.jpg',
                ]);

                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Chocolate Milkshake',
                    'description' => 'Thick and creamy chocolate milkshake.',
                    'price' => 100.00,
                    'image' => 'menu_images/milkshake.jpg',
                ]);
            } elseif (str_contains($restaurant->name, 'Sushi Central')) {
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'California Roll',
                    'description' => 'Crab, avocado, and cucumber rolled in seaweed and rice.',
                    'price' => 180.00,
                    'image' => 'menu_images/california_roll.jpg',
                ]);

                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Salmon Sashimi',
                    'description' => 'Fresh salmon slices served with soy sauce.',
                    'price' => 250.00,
                    'image' => 'menu_images/sashimi.jpg',
                ]);

                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Miso Soup',
                    'description' => 'Traditional Japanese soup with tofu and seaweed.',
                    'price' => 70.00,
                    'image' => 'menu_images/miso_soup.jpg',
                ]);
            } else {
                // Default items for any other restaurants
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Sample Dish',
                    'description' => 'A delicious sample dish.',
                    'price' => 150.00,
                    'image' => null,
                ]);

                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Another Dish',
                    'description' => 'Another tasty option.',
                    'price' => 160.00,
                    'image' => null,
                ]);

                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Third Dish',
                    'description' => 'A third menu choice.',
                    'price' => 170.00,
                    'image' => null,
                ]);
            }
        }
    }
}
