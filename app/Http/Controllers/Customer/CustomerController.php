<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use App\Models\Restaurant;


class CustomerController extends Controller
{
    public function restaurants()
    {
        $restaurants = Restaurant::with('user')->get(); // eager load owner
    
        return view('customer.restaurants', compact('restaurants'));
    }

    public function viewMenu($id)
    {
        // Fetch restaurant record
        $restaurant = Restaurant::findOrFail($id);
    
        // Fetch menu items belonging to this restaurant
        $menuItems = MenuItem::where('restaurant_id', $restaurant->id)->get();
    
        return view('customer.menu', compact('restaurant', 'menuItems'));
    }
    
    public function updateOrder(Order $order)
    {
        return view('customer.update_order', compact('order'));
    }


}
