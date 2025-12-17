<?php
namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\User;

class DiscoverController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::all(); // fetch all

        return view('customer.dashboard', compact('restaurants'));
    }

    public function customerDashboard()
    {
        // Get all users with ROLE = restaurant
        $restaurants = User::where('role', 'restaurant')->get();

        return view('dashboards.customer', compact('restaurants'));
    }
}
