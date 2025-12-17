<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rider Dashboard | QuickBite</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#f28500",
                        primarydark: "#cc6d00",
                        success: "#10b981",
                        danger: "#ef4444",
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-gray-50 font-sans">

    <!-- TOP NAVIGATION BAR -->
    <nav class="bg-white/80 backdrop-blur-lg shadow-md border-b border-orange-100 sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">
            <a class="text-3xl font-extrabold tracking-tight">
                <span class="text-primary">Quick</span><span class="text-gray-800">Bite</span>
            </a>
            <div class="flex items-center gap-6 text-gray-700">
                <a href="/dashboard" class="nav-icon text-2xl" title="Dashboard">🏍️</a>
                <a href="/profile" class="nav-icon text-2xl" title="Profile">👤</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-8 py-10">

        {{-- Flash Notifications --}}
        @if(session('success'))
            <div id="success-notif" class="block bg-success text-white px-4 py-2 rounded-xl mb-6 w-max shadow-md">
                {{ session('success') }}
            </div>
            <script>
                setTimeout(() => {
                    const notif = document.getElementById('success-notif');
                    if(notif) notif.style.opacity = 0;
                }, 4000);
            </script>
        @endif

        @if(session('error'))
            <div id="error-notif" class="block bg-danger text-white px-4 py-2 rounded-xl mb-6 w-max shadow-md">
                {{ session('error') }}
            </div>
            <script>
                setTimeout(() => {
                    const notif = document.getElementById('error-notif');
                    if(notif) notif.style.opacity = 0;
                }, 4000);
            </script>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT PANEL: Delivery Requests -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-xl p-8 border-l-8 border-primary flex flex-col">
                <h2 class="text-3xl font-bold mb-6 flex items-center space-x-2">
                    <span>📦</span>
                    <span>Delivery Requests</span>
                </h2>

                <div class="space-y-6 overflow-y-auto max-h-[700px] pr-2">
                    @forelse($preparingOrders as $order)
                        <div class="flex justify-between items-center bg-gray-100 p-6 rounded-xl">
                            <div>
                                <p class="font-semibold text-xl">Order #{{ $order->id }}</p>
                                <p class="text-gray-600 text-base">
                                    @foreach($order->items as $item)
                                        {{ $item->quantity }}x {{ $item->menuItem->name }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </p>
                                <p class="text-gray-500 text-sm">Pickup: {{ $order->items->first()->menuItem->restaurant->name }}</p>
                                <p class="text-gray-500 text-sm">Customer Address: {{ $order->user->address ?? 'No address provided' }}</p>
                            </div>
                            <form method="POST" action="{{ route('rider.accept', $order) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-primary text-white px-6 py-3 rounded-xl hover:bg-primarydark text-lg">
                                    Accept
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No delivery requests available at the moment.</p>
                    @endforelse
                </div>
            </div>

            <!-- RIGHT PANEL -->
            <div class="flex flex-col space-y-8">

                <!-- DELIVERY PROGRESS -->
                <div class="bg-white rounded-2xl shadow-xl p-6 border-l-8 border-primary flex-1 flex flex-col">
                    <h2 class="text-2xl font-bold mb-4 flex items-center space-x-2">
                        <span>🚚</span>
                        <span>Delivery Progress</span>
                    </h2>
                    <div class="space-y-4 overflow-y-auto flex-1 pr-2">
                        @forelse($pickedUpOrders as $order)
                            <div class="bg-gray-100 p-5 rounded-xl">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <p class="font-semibold text-lg">Order #{{ $order->id }}</p>
                                        <p class="text-gray-600 text-base">
                                            Status: <span class="text-primary font-bold">{{ $order->status }}</span>
                                        </p>
                                    </div>
                                    <form action="{{ route('rider.updateStatus', $order->id) }}" method="POST">
                                        @csrf
                                        <button class="bg-success text-white px-4 py-2 rounded-xl hover:bg-green-600 text-base">
                                            @if($order->status == 'picked_up')
                                                Start Delivery
                                            @elseif($order->status == 'delivering')
                                                Mark as Delivered
                                            @endif
                                        </button>
                                    </form>
                                </div>
                                <div class="text-sm text-gray-600">
                                    <p class="mb-1"><strong>Items:</strong>
                                        @foreach($order->items as $item)
                                            {{ $item->quantity }}x {{ $item->menuItem->name }}{{ !$loop->last ? ', ' : '' }}
                                        @endforeach
                                    </p>
                                    <p class="mb-1"><strong>Pickup:</strong> {{ $order->items->first()->menuItem->restaurant->name }}</p>
                                    <p><strong>Delivery to:</strong> {{ $order->user->address ?? 'No address provided' }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-8">No orders in progress.</p>
                        @endforelse
                    </div>
                </div>

                <!-- DELIVERY HISTORY -->
                <div class="bg-white rounded-2xl shadow-xl p-6 border-l-8 border-primary flex-1 flex flex-col">
                    <h2 class="text-2xl font-bold mb-4 flex items-center space-x-2">
                        <span>📄</span>
                        <span>Delivery History</span>
                    </h2>
                    <div class="space-y-4 overflow-y-auto flex-1 pr-2">
                        @forelse($deliveryHistory as $order)
                            <div class="bg-gray-100 p-5 rounded-xl">
                                <p class="font-semibold text-lg">Order #{{ $order->id }}</p>
                                <p class="text-gray-600 text-base">{{ ucfirst($order->status) }} • 
                                    @foreach($order->items as $item)
                                        {{ $item->quantity }}x {{ $item->menuItem->name }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </p>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-8">No past deliveries yet.</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </main>
</body>
</html>
