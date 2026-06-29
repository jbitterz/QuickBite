<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MenuItem;
use App\Models\Restaurant;
use App\Models\Order;


class DashboardController extends Controller
{
    /**
     * Apply 'auth' middleware to protect all routes in this controller.
     *
     * @return void
     */
    public function __construct()
    {
        // This method correctly applies the 'auth' middleware to the controller
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard based on the user's role.
     *
     * @return \Illuminate\Contracts\Support\Renderable|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        $user = Auth::user();
        

        // Use switch statement for cleaner role-based routing
        switch ($user->role) {
            case 'customer':
                $restaurants = Restaurant::all();
                $orders = Order::where('user_id', $user->id)
                    ->with(['items.menuItem.restaurant'])
                    ->latest()
                    ->get();
                return view('dashboards.customer', compact('user', 'restaurants', 'orders'));            
            case 'restaurant':
                $menuItems = MenuItem::where('restaurant_id', $user->restaurant->id)->get();

                // Fetch pending orders for this restaurant
                $pendingOrders = Order::whereHas('items.menuItem', function($query) use ($user) {
                    $query->where('restaurant_id', $user->restaurant->id);
                })->where('status', 'pending')
                  ->with(['items.menuItem', 'user'])
                  ->latest()
                  ->get();

                // Fetch confirmed orders for this restaurant
                $confirmedOrders = Order::whereHas('items.menuItem', function($query) use ($user) {
                    $query->where('restaurant_id', $user->restaurant->id);
                })->where('status', 'preparing')
                  ->with(['items.menuItem', 'user'])
                  ->latest()
                  ->get();

                return view('dashboards.restaurant', compact('user', 'menuItems', 'pendingOrders', 'confirmedOrders'));
                case 'rider':
                    $preparingOrders = Order::where('status', 'preparing')
                        ->with(['items.menuItem.restaurant', 'user'])
                        ->latest()
                        ->get();
                
                $pickedUpOrders = Order::where('rider_id', $user->rider->id)
                    // Add 'Out for Delivery' to this list
                    ->whereIn('status', ['Out for Delivery', 'picked_up', 'delivering'])
                    ->with(['items.menuItem.restaurant', 'user'])
                    ->latest()
                    ->get();

                // Blade expects `$outForDeliveryOrders` — keep compatibility alias
                $outForDeliveryOrders = $pickedUpOrders;
                
                    // Fetch completed orders for delivery history
                    $deliveryHistory = Order::where('rider_id', $user->rider->id)
                        ->where('status', 'Delivered')
                        ->with(['items.menuItem.restaurant', 'user'])
                        ->latest()
                        ->get();
                
                    return view('dashboards.rider', compact(
                        'user',
                        'preparingOrders',
                        'outForDeliveryOrders',
                        'deliveryHistory'
                    ));
            default:
                // Handle invalid or missing roles gracefully
                Auth::logout();
                // Assumes a 'login' route is defined
                return redirect()->route('login')->withErrors('Invalid user role detected. Please log in again.');
        }
    }

    public function customerDashboard()
    {
        $user = Auth::user();

        // Show all restaurants
        $restaurants = Restaurant::all();

        // Fetch ALL orders placed by this logged-in customer
        $orders = Order::where('user_id', $user->id)
            ->with([
                'items.menuItem.restaurant' // load menuitem + restaurant name
            ])
            ->latest()
            ->get();

        return view('dashboards.customer', compact('restaurants', 'orders'));
    }
}