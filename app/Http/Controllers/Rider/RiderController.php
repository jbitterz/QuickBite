<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;   
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class RiderController extends Controller
{

       public function dashboard()
    {
        $user = Auth::user();

        // Ensure the authenticated user has a Rider profile
        $rider = $user->rider ?? null;
        if (!$rider) {
            return redirect()->route('dashboard')->withErrors('Rider profile not found.');
        }

        // Orders that are ready for pickup (preparing)
        $pendingOrders = Order::where('status', 'preparing')->get();

        // Orders assigned to this rider and currently out for delivery (keep title-case status)
        $outForDeliveryOrders = Order::where('rider_id', $rider->id)
                                     ->whereIn('status', ['Out for Delivery', 'picked_up', 'delivering'])
                                     ->with(['items.menuItem.restaurant', 'user'])
                                     ->latest()
                                     ->get();

        // Completed/delivered orders
        $completedOrders = Order::where('rider_id', $rider->id)
                                ->where('status', 'Delivered')
                                ->with(['items.menuItem.restaurant', 'user'])
                                ->latest()
                                ->get();

        return view('dashboards.rider', compact(
            'pendingOrders',
            'outForDeliveryOrders',
            'completedOrders'
        ));
    }

public function acceptOrder(Order $order)
{
    $user = Auth::user();

    // 1. Check Role
    if ($user->role !== 'rider') {
        return back()->with('error', 'Only riders can accept orders.');
    }

    // Ensure rider profile exists
    if (!$user->rider) {
        return back()->with('error', 'Rider profile required.');
    }

    // 2. Check if order is already taken
    if ($order->rider_id !== null) {
        return back()->with('error', 'This order has already been accepted by another rider.');
    }

    // 3. Update Order -- use title-case status for consistency
    $order->update([
        'rider_id' => $user->rider->id,
        'status' => 'Out for Delivery'
    ]);

    return back()->with('success', "Order #{$order->id} is now Out for Delivery!");
}

    public function updateStatus(Order $order)
    {
        // Only allow if assigned to this rider
        $user = auth()->user();
        if (!$user->rider) {
            return redirect()->back()->with('error', 'Rider profile required.');
        }

        if ($order->rider_id !== $user->rider->id) {
            return redirect()->back()->with('error', 'You are not assigned to this order.');
        }

        // Cycle order status
        switch ($order->status) {
            case 'Out for Delivery':
                $order->status = 'Delivered';
                break;
            default:
                return redirect()->back()->with('error', 'Order status cannot be updated.');
        }

        $order->save();

        return redirect()->back()->with('success', 'Order #'.$order->id.' status updated to '.ucfirst($order->status).'!');
    }
}
