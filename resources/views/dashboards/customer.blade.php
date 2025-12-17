<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite | Restaurants & Orders</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#F28500",
                        primary_dark: "#cc6d00",
                        soft_orange: "#FFF4E5"
                    }
                }
            }
        }
    </script>

    <style>
        .restaurant-card {
            transition: all 0.25s ease-in-out;
        }
        .restaurant-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px rgba(242, 133, 0, 0.25);
            border-color: #F28500;
        }
        .nav-icon:hover {
            color: #F28500;
        }
    </style>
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

                <!-- Cart Icon -->
                <a href="/cart" class="nav-icon text-2xl" title="Cart">
                    🛒
                </a>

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
    <header class="max-w-7xl mx-auto px-6 mt-10 mb-10">
        <div class="bg-soft_orange p-10 rounded-3xl border border-orange-200 shadow-lg">
            <h1 class="text-4xl font-extrabold text-gray-900">
                Restaurants Near You
            </h1>
            <p class="text-gray-700 mt-2 text-lg">
                Choose from the best food spots in your area.
            </p>
        </div>
    </header>

    <!-- RESTAURANTS & TRACK ORDERS -->
    <main class="max-w-7xl mx-auto px-6 pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">


            <!-- Restaurant Section Title -->
            <h1 class="text-2xl font-bold mb-6 col-span-full">Restaurants</h1>

            <!-- 2-Column Wide Restaurant Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 col-span-2">

                @foreach($restaurants as $restaurant)
                    <div class="restaurant-card bg-white rounded-3xl border border-orange-200 shadow-md overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">

                        <!-- Image -->
                        <div class="h-56 w-full">
                            <img 
                                src="{{ $restaurant->image 
                                    ? asset('storage/restaurant_images/' . $restaurant->image)  
                                    : 'https://via.placeholder.com/500x300?text=Restaurant+Image' }}"
                                class="w-full h-full object-cover"
                            >
                        </div>

                        <!-- Info -->
                        <div class="p-7 space-y-2">
                            <h3 class="text-2xl font-extrabold text-gray-900">{{ $restaurant->name }}</h3>

                            <p class="text-gray-600 text-sm">
                                {{ $restaurant->address ?? 'No address provided' }}
                            </p>
                            <a href="{{ route('customer.restaurant.menu', $restaurant->id) }}" 
                            class="mt-4 inline-block bg-primary text-white px-5 py-2 rounded-xl hover:bg-primary_dark transition">
                                View Menu →
                            </a>
                        </div>

                    </div>
                @endforeach

            </div>




            <!-- Right: Track Orders (1/3 width) -->
            <div class="bg-white rounded-2xl shadow-xl p-6 border-l-8 border-primary flex-1 flex flex-col">

                    <h2 class="text-2xl font-bold mb-4 flex items-center space-x-2">
                        <span>🛒</span>
                        <span>Track Orders</span>
                    </h2>

            @forelse($orders as $order)
                <div class="bg-gray-100 p-5 rounded-xl flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-lg">Order #{{ $order->id }}</p>

                        <!-- Show restaurant + items -->
                        <p class="text-gray-600 text-sm">
                            @foreach($order->items as $item)
                                {{ $item->menuItem->restaurant->name ?? 'Restaurant' }} • 
                                {{ $item->quantity }}x {{ $item->menuItem->name }}
                                @if(!$loop->last), @endif
                            @endforeach
                        </p>

                        <p class="text-gray-500 text-xs">
                            Status: 
                            <span class="text-primary font-bold">{{ ucfirst($order->status) }}</span>
                        </p>
                    </div>
                </div>
            @empty
                <p class="text-gray-600 text-sm">No orders yet.</p>
            @endforelse

            </div>


        </div>
    </main>
</body>
</html>
