<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite | Your Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#F28500",
                        primary_dark: "#cc6d00",
                        danger: "#ef4444",
                        soft_orange: "#FFF4E5"
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-gray-50 font-sans">

    <!-- TOP NAVIGATION BAR (ICONS ONLY) -->
    <nav class="bg-white/80 backdrop-blur-lg shadow-md border-b border-orange-100 sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">

            <!-- Logo -->
            <a class="text-3xl font-extrabold tracking-tight">
                <span class="text-primary">Quick</span><span class="text-gray-800">Bite</span>
            </a>

            <!-- Icons -->
            <div class="flex items-center gap-6 text-gray-700">


                <!-- Restaurants Icon -->
                <a href="/dashboard" class="nav-icon text-2xl" title="Restaurants">
                    🍽️
                </a>

                <!-- Profile Icon -->
                <a href="/profile" class="nav-icon text-2xl" title="Profile">
                    👤
                </a>

            </div>
        </div>
    </nav>

    
    <!-- PAGE HEADER -->
    <header class="max-w-7xl mx-auto px-6 mt-10 mb-8">

        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ url('/dashboard') }}" 
            class="inline-block bg-gray-200 text-gray-800 px-6 py-2 rounded-2xl hover:bg-gray-300 font-semibold transition">
            ← Back to Dashboard
            </a>
        </div>

        <div class="bg-soft_orange p-10 rounded-3xl border border-orange-200 shadow-lg">
            <h1 class="text-4xl font-extrabold text-gray-900">
                Your Cart 🛒
            </h1>
            <p class="text-gray-700 mt-2 text-lg">
                Review your items before checkout.
            </p>
        </div>
    </header>

    <!-- CART ITEMS -->
    <main class="max-w-7xl mx-auto px-6 pb-20">
        @if(session('success'))
            <div class="mb-6 bg-green-500 text-white px-6 py-3 rounded-xl shadow-md">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-500 text-white px-6 py-3 rounded-xl shadow-md">
                {{ session('error') }}
            </div>
        @endif

        @if($cartItems->isEmpty())
            <div class="text-center text-gray-500 mt-20">
                <p class="text-xl">Your cart is empty 😔</p>
                <a href="{{ route('dashboard') }}" class="mt-4 inline-block bg-primary text-white px-6 py-3 rounded-xl hover:bg-primary_dark transition">
                    Browse Restaurants
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($cartItems as $item)
                    <div class="bg-white rounded-2xl shadow-md p-6 flex flex-col justify-between">
                        <div>
                            <img src="{{ asset('uploads/menu_items/' . $item->menuItem->image) }}" class="w-full h-40 object-cover rounded-xl mb-4">
                            <h2 class="text-2xl font-bold text-gray-900">{{ $item->menuItem->name }}</h2>
                            <p class="text-gray-600 mt-1">₱{{ number_format($item->menuItem->price, 2) }}</p>
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}" class="bg-gray-200 text-gray-700 px-3 py-1 rounded-lg hover:bg-gray-300">-</button>
                                <input type="text" value="{{ $item->quantity }}" readonly class="w-12 text-center border rounded-lg px-2 py-1">
                                <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" class="bg-gray-200 text-gray-700 px-3 py-1 rounded-lg hover:bg-gray-300">+</button>
                            </form>

                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="bg-danger text-white px-4 py-2 rounded-xl hover:bg-red-600 transition">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- TOTAL & CHECKOUT -->
            <div class="mt-10 bg-white rounded-2xl shadow-md p-6 flex justify-between items-center">
                @php
                    $total = $cartItems->sum(fn($item) => $item->quantity * $item->menuItem->price);
                @endphp
                <h3 class="text-2xl font-bold text-gray-900">Total: ₱{{ number_format($total, 2) }}</h3>
                <a href="{{ route('checkout.show') }}" class="bg-primary text-white px-6 py-3 rounded-2xl hover:bg-primary_dark font-semibold transition">
                    Checkout
                </a>
            </div>
        @endif
    </main>
</body>
</html>
