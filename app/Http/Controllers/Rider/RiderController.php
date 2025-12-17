<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;   
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class RiderController extends Controller
{
    public function acceptOrder(Order $order)
    {
        $user = Auth::user();

        // Make sure the user is actually a rider
        if ($user->role !== 'rider') {
            return back()->with('error', 'Only riders can accept orders.');
        }

        // Assign this order to the current rider
        $order->rider_id = $user->rider->id; // FK from riders table
        $order->status = 'Out for Delivery';
        $order->save();

        return back()->with('success', "Order #{$order->id} has been accepted.");
    }

    public function updateStatus(Order $order)
    {
        // Only allow if assigned to this rider
        $user = auth()->user();
        if($order->rider_id !== $user->rider->id){
            return redirect()->back()->with('error', 'You are not assigned to this order.');
        }
    
        // Cycle order status
        switch($order->status){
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
