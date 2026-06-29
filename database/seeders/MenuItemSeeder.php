<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Restaurant;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run()
    {
        $restaurants = Restaurant::all();

        foreach ($restaurants as $restaurant) {

            if (str_contains($restaurant->name, 'Pasta Palace')) {
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Garlic Bread',
                    'description' => 'Toasted bread with garlic butter.',
                    'price' => 90.00,
                    'image' => 'menu_images/garlic_bread.jpg',
                ]);
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Spaghetti Carbonara',
                    'description' => 'Creamy pasta with bacon and parmesan.',
                    'price' => 220.00,
                    'image' => 'menu_images/spaghetti.jpg',
                ]);
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Iced Tea',
                    'description' => 'Refreshing lemon iced tea.',
                    'price' => 60.00,
                    'image' => 'menu_images/iced_tea.jpg',
                ]);
            }

            elseif (str_contains($restaurant->name, 'Burger Bistro')) {
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'French Fries',
                    'description' => 'Golden crispy fries.',
                    'price' => 80.00,
                    'image' => 'menu_images/fries.jpg',
                ]);
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Classic Cheeseburger',
                    'description' => 'Beef patty with cheese and veggies.',
                    'price' => 200.00,
                    'image' => 'menu_images/cheeseburger.jpg',
                ]);
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Chocolate Milkshake',
                    'description' => 'Thick and creamy shake.',
                    'price' => 100.00,
                    'image' => 'menu_images/milkshake.jpg',
                ]);
            }

            elseif (str_contains($restaurant->name, 'Sushi Central')) {
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Miso Soup',
                    'description' => 'Traditional Japanese soup.',
                    'price' => 70.00,
                    'image' => 'menu_images/miso_soup.jpg',
                ]);
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'California Roll',
                    'description' => 'Crab, avocado, and cucumber.',
                    'price' => 180.00,
                    'image' => 'menu_images/california_roll.jpg',
                ]);
                MenuItem::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => 'Green Tea',
                    'description' => 'Warm Japanese green tea.',
                    'price' => 50.00,
                    'image' => 'menu_images/green_tea.jpg',
                ]);
            }

            else {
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
