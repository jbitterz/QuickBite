<?php

namespace App\Http\Controllers\Restaurant;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MenuItem;
use App\Models\Order;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Controller;

class RestaurantController extends Controller
{
 // Show dashboard - redirect to main dashboard
 public function dashboard()
 {
     return redirect()->route('dashboard');
 }

 // Show add item form
 public function addItem()
 {
     return view('restaurant.additem');
 }

 // Store new menu item
 public function storeItem(Request $request)
 {
     $request->validate([
         'name' => 'required|string|max:255',
         'price' => 'required|numeric',
         'description' => 'nullable|string',
         'image' => 'nullable|image|max:2048',
     ]);

     $item = new MenuItem();
     $item->restaurant_id = Auth::user()->restaurant->id;
     $item->name = $request->name;
     $item->price = $request->price;
     $item->description = $request->description;

     if($request->hasFile('image')) {
         $filename = time().'_'.$request->image->getClientOriginalName();
         $request->image->storeAs('public/menu_images', $filename);
         $item->image = $filename;
     }

     $item->save();

     return redirect()->route('dashboard')->with('success', 'Menu item added successfully!');
 }
     

    // Show the edit item form
    public function editItem($id)
    {
        $item = MenuItem::findOrFail($id);
        return view('restaurant.edititem', compact('item'));
    }

    // Update a menu item
    public function updateItem(Request $request, $id)
    {
        $item = MenuItem::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $item->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
        ]);

        return redirect()->route('dashboard')->with('success', 'Menu item updated successfully! ✅');
    }

    // Delete a menu item
    public function deleteItem($id)
    {
        $item = MenuItem::findOrFail($id);
        $item->delete();

        return redirect()->route('dashboard')->with('success', 'Menu item deleted successfully! ❌');
    }

    // Confirm an order
    public function confirmOrder($id)
    {
        $order = Order::findOrFail($id);
        // Check if order belongs to restaurant
        $belongs = $order->items()->whereHas('menuItem', function($q) {
            $q->where('restaurant_id', Auth::user()->restaurant->id);
        })->exists();

        if (!$belongs) {
            return redirect()->route('dashboard')->withErrors('Order does not belong to your restaurant.');
        }

        $order->update(['status' => 'preparing']);
        return redirect()->route('dashboard')->with('success', 'Order confirmed!');
    }

    

    public function showReports(Request $request)
    {
        $user = Auth::user();
        $restaurantId = $user->restaurant->id;

        // Get all unique categories for this restaurant
        $categories = MenuItem::where('restaurant_id', $restaurantId)
            ->distinct()
            ->pluck('category')
            ->sort();

        // Get the selected category from the request (if any)
        $selectedCategory = $request->get('category');

        // Get all menu items for this restaurant
        $menuItems = MenuItem::where('restaurant_id', $restaurantId)->get();

        // Fetch pending orders with their items
        $pendingOrders = Order::whereHas('items.menuItem', function($query) use ($restaurantId) {
            $query->where('restaurant_id', $restaurantId);
        })
        ->with(['items.menuItem'])
        ->where('status', 'pending')
        ->get();

        // Fetch confirmed orders with their items (status = Delivered = completed)
        $confirmedOrders = Order::whereHas('items.menuItem', function($query) use ($restaurantId) {
            $query->where('restaurant_id', $restaurantId);
        })
        ->with(['items.menuItem'])
        ->where('status', 'Delivered')
        ->get();

        // Filter orders by category if a category is selected
        if ($selectedCategory) {
            $confirmedOrders = $confirmedOrders->filter(function($order) use ($selectedCategory) {
                return $order->items->some(function($item) use ($selectedCategory) {
                    return $item->menuItem->category === $selectedCategory;
                });
            });

            $pendingOrders = $pendingOrders->filter(function($order) use ($selectedCategory) {
                return $order->items->some(function($item) use ($selectedCategory) {
                    return $item->menuItem->category === $selectedCategory;
                });
            });
        }

        return view('restaurant.reports', compact(
            'confirmedOrders',
            'pendingOrders',
            'menuItems',
            'categories',
            'selectedCategory'
        ));
    }

}
