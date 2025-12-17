<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite Owner Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#f28500",
                        primarydark: "#cc6d00",
                        accent: "#ffb56b",
                        success: "#10b981",
                        danger: "#ef4444",
                    }
                }
            }
        };
    </script>
</head>

<body class="bg-gray-50">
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
                <a href="/dashboard" class="nav-icon text-2xl" title="Dashboard">
                    🍽️
                </a>

                <!-- Profile Icon -->
                <a href="/profile" class="nav-icon text-2xl" title="Profile">
                    👤
                </a>

            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-8 py-10">

    {{-- Success Notification --}}
    @if(session('success'))
        <div id="success-notif" 
             class="block bg-success text-white px-4 py-2 rounded-xl mb-6 w-max shadow-md">
            {{ session('success') }}
        </div>

        <script>
            setTimeout(() => {
                const notif = document.getElementById('success-notif');
                if(notif) notif.style.opacity = 0;
            }, 4000); // hide after 4 seconds
        </script>
    @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT COLUMN – MENU LIST -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-xl p-8 border-l-8 border-primary flex flex-col">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-3xl font-bold flex items-center space-x-2">
                        <span>🍽️</span>
                        <span>Menu Items</span>
                    </h2>

                    <a href="{{ url('/restaurant/additem') }}" 
                    class="bg-primary text-white px-6 py-3 rounded-xl text-lg hover:bg-primarydark transition">
                        + Add Item
                    </a>
                </div>


                <!-- Menu List -->
                <div class="space-y-6 overflow-y-auto max-h-[700px] pr-2">
                    @forelse($menuItems as $item)
                        <div class="flex justify-between items-center bg-gray-100 p-6 rounded-xl">
                            <div>
                                <p class="font-semibold text-xl">{{ $item->name }}</p>
                                <p class="text-gray-600 text-base">₱{{ number_format($item->price, 2) }}</p>
                                @if($item->description)
                                    <p class="text-gray-500 text-sm">{{ $item->description }}</p>
                                @endif
                            </div>

                            <div class="flex space-x-3">
                                <a href="{{ url('/restaurant/edititem/'.$item->id) }}" class="px-4 py-2 bg-primary text-white rounded-xl hover:bg-primarydark text-base">Edit</a>
                                <form action="{{ url('/restaurant/deleteitem/'.$item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-danger text-white rounded-xl hover:bg-red-600 text-base">Delete</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">No menu items yet. Add one now!</p>
                    @endforelse
                </div>

            </div>

            <!-- RIGHT COLUMN – ORDERS -->
            <div class="flex flex-col space-y-8">

                <!-- CONFIRM ORDERS -->
                <div class="bg-white rounded-2xl shadow-xl p-6 border-l-8 border-primary flex-1 flex flex-col">
                    <h2 class="text-2xl font-bold mb-4 flex items-center space-x-2">
                        <span>🛒</span>
                        <span>Confirm Orders</span>
                    </h2>

                    <div class="space-y-4 overflow-y-auto flex-1 pr-2">

                    @forelse($pendingOrders as $order)
                        <div class="bg-gray-100 p-5 rounded-xl flex justify-between items-center">
                            <div>
                                <p class="font-semibold text-lg">Order #{{ $order->id }}</p>
                                <p class="text-gray-600 text-base">{{ $order->user->name }} • ₱{{ number_format($order->total, 2) }}</p>
                                <p class="text-gray-600 text-sm">
                                    @foreach($order->items as $item)
                                        {{ $item->quantity }}x {{ $item->menuItem->name }}@if(!$loop->last), @endif
                                    @endforeach
                                </p>
                                <p class="text-gray-500 text-xs">{{ $order->created_at->format('M d, Y H:i') }}</p>
                            </div>
                            <form action="{{ route('restaurant.confirm', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-success text-white px-4 py-2 rounded-xl text-base">Confirm</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-gray-500">No pending orders.</p>
                    @endforelse

                    </div>
                </div>

                <!-- ORDER HISTORY -->
                <div class="bg-white rounded-2xl shadow-xl p-6 border-l-8 border-primary flex-1 flex flex-col">
                    <h2 class="text-2xl font-bold mb-4 flex items-center space-x-2">
                        <span>📄</span>
                        <span>Order History</span>
                    </h2>

                    <div class="space-y-4 overflow-y-auto flex-1 pr-2">
                        @forelse($confirmedOrders as $order)
                            <div class="bg-gray-100 p-5 rounded-xl">
                                <p class="font-semibold text-lg">Order #{{ $order->id }}</p>
                                <p class="text-gray-600 text-base">{{ $order->user->name }} • ₱{{ number_format($order->total, 2) }}</p>
                                <p class="text-gray-600 text-sm">
                                    @foreach($order->items as $item)
                                        {{ $item->quantity }}x {{ $item->menuItem->name }}@if(!$loop->last), @endif
                                    @endforeach
                                </p>
                                <p class="text-gray-500 text-xs">{{ $order->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        @empty
                            <p class="text-gray-500">No confirmed orders yet.</p>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>

        
    </main>
</body>
</html>
