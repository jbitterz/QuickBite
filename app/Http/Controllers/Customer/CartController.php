<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('menuItem')
                         ->where('user_id', auth()->id())
                         ->get();

        return view('customer.cart', compact('cartItems'));
    }

    public function add(Request $request, $menuItemId)
    {
        $menuItem = MenuItem::findOrFail($menuItemId);

        $cartItem = Cart::where('user_id', auth()->id())
                        ->where('menu_item_id', $menuItemId)
                        ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->input('quantity', 1);
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'menu_item_id' => $menuItemId,
                'quantity' => $request->input('quantity', 1),
            ]);
        }

        return redirect()->back()->with('success', 'Item added to cart!');
    }

    public function update(Request $request, $cartId)
    {
        $cartItem = Cart::where('id', $cartId)
                        ->where('user_id', auth()->id())
                        ->firstOrFail();

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return redirect()->back()->with('success', 'Cart updated!');
    }

    public function remove($cartId)
    {
        $cartItem = Cart::where('id', $cartId)
                        ->where('user_id', auth()->id())
                        ->firstOrFail();

        $cartItem->delete();

        return redirect()->back()->with('success', 'Item removed from cart!');
    }

    public function showCheckout()
    {
        $cartItems = Cart::with('menuItem')->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.dashboard')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(fn($item) => $item->quantity * $item->menuItem->price);

        return view('customer.checkout', compact('cartItems', 'total'));
    }

    // Process checkout and show confirmation page
    public function processCheckout()
    {
        $cartItems = Cart::with('menuItem')->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.dashboard')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(fn($item) => $item->quantity * $item->menuItem->price);

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'total' => $total,
            'status' => 'pending',
        ]);

        // Add order items
        foreach ($cartItems as $item) {
            $order->orderItems()->create([
                'menu_item_id' => $item->menu_item_id,
                'quantity' => $item->quantity,
                'price' => $item->menuItem->price,
            ]);
        }

        // Clear cart
        Cart::where('user_id', auth()->id())->delete();

        // Redirect to order confirmation page
        return redirect()->route('checkout.success', $order->id);
    }

    public function showConfirmation(Order $order)
    {
        return view('customer.order_confirmation', [
            'order' => $order,
            'total' => $order->total
        ]);
    }

    
}
