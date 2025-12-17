<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | QuickBite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#F28500",
                        primary_dark: "#cc6d00",
                        soft_orange: "#FFF4E5",
                        success: "#10B981",
                        danger: "#EF4444"
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans">

<!-- TOP NAVIGATION BAR -->
<nav class="bg-white shadow-md sticky top-0 z-20">
    <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">
        <a class="text-3xl font-extrabold tracking-tight">
            <span class="text-primary">Quick</span>Bite
        </a>
        <div class="flex items-center gap-6 text-gray-700">
            <a href="/dashboard" class="text-2xl hover:text-primary transition">🍽️</a>
            <a href="/cart" class="text-2xl hover:text-primary transition">🛒</a>
            <a href="/profile" class="text-2xl hover:text-primary transition">👤</a>
        </div>
    </div>
</nav>

<!-- Success Notification -->
@if(session('success'))
    <div id="success-notif" 
         class="fixed top-20 right-6 bg-success text-white px-6 py-3 rounded-2xl shadow-lg font-semibold flex items-center space-x-2 z-50">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>

    <script>
        setTimeout(() => {
            const notif = document.getElementById('success-notif');
            if (notif) {
                notif.classList.add('transition', 'duration-500', 'opacity-0');
                setTimeout(() => notif.remove(), 500);
            }
        }, 3000);
    </script>
@endif

<main class="max-w-5xl mx-auto px-6 py-12">

    <h1 class="text-4xl font-extrabold text-gray-900 mb-8">Checkout</h1>

    @if($cartItems->isEmpty())
        <p class="text-gray-600">Your cart is empty.</p>
    @else
        <div class="bg-white rounded-3xl shadow-md p-8 space-y-6">

            <!-- Cart Items -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-soft_orange rounded-t-2xl">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-900">Item</th>
                            <th class="px-6 py-3 text-center text-sm font-bold text-gray-900">Quantity</th>
                            <th class="px-6 py-3 text-right text-sm font-bold text-gray-900">Price</th>
                            <th class="px-6 py-3 text-right text-sm font-bold text-gray-900">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($cartItems as $item)
                            <tr>
                                <td class="px-6 py-4 text-gray-900">{{ $item->menuItem->name }}</td>
                                <td class="px-6 py-4 text-center">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 text-right">₱{{ number_format($item->menuItem->price, 2) }}</td>
                                <td class="px-6 py-4 text-right font-semibold">
                                    ₱{{ number_format($item->menuItem->price * $item->quantity, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Total -->
            <div class="flex justify-end mt-6">
                <div class="text-right">
                    <p class="text-lg font-semibold text-gray-700">Total:</p>
                    <p class="text-2xl font-extrabold text-primary">₱{{ number_format($cartItems->sum(fn($item) => $item->menuItem->price * $item->quantity), 2) }}</p>
                </div>
            </div>

            
            <!-- Checkout Button & Payment Method -->
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf

                <!-- Payment Method -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Payment Method</label>
                    <div class="flex items-center gap-6">
                        <label class="inline-flex items-center">
                            <input type="radio" name="payment_method" value="cod" class="form-radio text-primary" checked>
                            <span class="ml-2">Cash on Delivery (COD)</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="payment_method" value="ewallet" class="form-radio text-primary">
                            <span class="ml-2">Gcash</span>
                        </label>
                    </div>
                    @error('payment_method')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-primary text-white py-3 rounded-2xl font-semibold hover:bg-primary_dark transition">
                    Place Order
                </button>
            </form>


        </div>
    @endif

</main>

</body>
</html>
