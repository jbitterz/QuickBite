<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QuickBite | Sales Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            .print-only { display: block; }
        }
    </style>
</head>
<body class="bg-gray-50 p-10">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8 no-print">
            <h1 class="text-4xl font-bold text-gray-800">Sales Report</h1>
            <div class="flex gap-4">
                <button onclick="window.print()" class="bg-success text-white px-6 py-2 rounded-xl">Print Report</button>
                <a href="{{ url('/dashboard') }}" class="bg-gray-200 px-6 py-2 rounded-xl">Back to Dashboard</a>
            </div>
        </div>

        <!-- Category Filter Dropdown (No-Print) -->
        <div class="mb-6 no-print">
            <form method="GET" action="{{ route('restaurant.reports') }}" class="flex items-center gap-4">
                <label for="category" class="font-semibold text-gray-700">Filter by Category:</label>
                <select 
                    name="category" 
                    id="category" 
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                    onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $selectedCategory === $cat ? 'selected' : '' }}>
                            {{ ucfirst($cat) }}
                        </option>
                    @endforeach
                </select>
                @if($selectedCategory)
                    <a href="{{ route('restaurant.reports') }}" class="text-primary hover:underline font-semibold">
                        Clear Filter
                    </a>
                @endif
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-2xl shadow border-b-4 border-green-500">
                <p class="text-gray-500 text-sm uppercase">Total Revenue</p>
                <p class="text-3xl font-bold">₱{{ number_format($confirmedOrders->sum('total'), 2) }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow border-b-4 border-orange-500">
                <p class="text-gray-500 text-sm uppercase">Orders Completed</p>
                <p class="text-3xl font-bold">{{ $confirmedOrders->count() }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow border-b-4 border-blue-500">
                <p class="text-gray-500 text-sm uppercase">Pending Orders</p>
                <p class="text-3xl font-bold">{{ $pendingOrders->count() }}</p>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-2xl shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="p-4">Order ID</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Items</th>
                        <th class="p-4">Categories</th>
                        <th class="p-4">Date</th>
                        <th class="p-4 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($confirmedOrders as $order)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4 font-mono font-semibold">#{{ $order->id }}</td>
                        <td class="p-4">{{ $order->user->name }}</td>
                        <td class="p-4 text-sm text-gray-700">
                            @foreach($order->items as $item)
                                <div>{{ $item->quantity }}x {{ $item->menuItem->name }}</div>
                            @endforeach
                        </td>
                        <td class="p-4 text-sm">
                            @foreach($order->items as $item)
                                <span class="inline-block bg-primary text-white px-3 py-1 rounded-full text-xs mr-1 mb-1">
                                    {{ ucfirst($item->menuItem->category) }}
                                </span>
                            @endforeach
                        </td>
                        <td class="p-4 text-gray-600">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="p-4 text-right font-bold">₱{{ number_format($order->total, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">
                            @if($selectedCategory)
                                No orders found for the category "{{ ucfirst($selectedCategory) }}".
                            @else
                                No confirmed orders yet.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>