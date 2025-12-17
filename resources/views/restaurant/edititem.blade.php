<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite | Edit Menu Item</title>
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
<body class="bg-gray-50 font-sans">

<!-- NAV -->
<nav class="bg-white shadow px-8 py-5 flex justify-between items-center">
    <h1 class="text-3xl font-bold">
        <span class="text-primary">Quick</span>Bite Owner
    </h1>

    <div class="flex items-center space-x-8 text-2xl">
        <a title="Confirm Orders" class="text-gray-700 hover:text-primary">🛒</a>
        <a title="Menu" class="text-gray-700 hover:text-primary">🍽️</a>
        <a title="Profile" class="text-gray-700 hover:text-primary">👤</a>
    </div>
</nav>

<main class="max-w-4xl mx-auto px-8 py-12">

    <div class="bg-white rounded-3xl border border-gray-200 shadow-xl p-10 space-y-8">

        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('restaurant.dashboard') }}" 
               class="inline-block bg-gray-200 text-gray-800 px-6 py-2 rounded-2xl hover:bg-gray-300 font-semibold transition">
               ← Back to Dashboard
            </a>
        </div>

        <h1 class="text-4xl font-extrabold text-gray-900 mb-6">Edit Menu Item 🍽️</h1>

        @if(session('success'))
            <div class="bg-success text-white px-6 py-3 rounded-xl mb-6 w-max">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('restaurant.updateitem', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label class="font-semibold text-gray-700 mb-1">Item Name</label>
                    <input type="text" name="name" value="{{ old('name', $item->name) }}"
                           class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary focus:border-transparent transition" required>
                </div>

                <div class="flex flex-col">
                    <label class="font-semibold text-gray-700 mb-1">Price (₱)</label>
                    <input type="number" name="price" value="{{ old('price', $item->price) }}"
                           class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary focus:border-transparent transition" required>
                </div>

                <div class="flex flex-col sm:col-span-2">
                    <label class="font-semibold text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="4"
                              class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary focus:border-transparent transition">{{ old('description', $item->description) }}</textarea>
                </div>

                <div class="flex flex-col sm:col-span-2">
                    <label class="font-semibold text-gray-700 mb-1">Current Image</label>
                    @if($item->image)
                        <img src="{{ asset('storage/menu_images/'.$item->image) }}" alt="{{ $item->name }}" class="h-32 w-32 object-cover rounded-xl mb-2">
                    @else
                        <p class="text-gray-500">No image uploaded</p>
                    @endif
                    <label class="font-semibold text-gray-700 mb-1 mt-2">Upload New Image</label>
                    <input type="file" name="image" accept="image/*"
                           class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary focus:border-transparent transition">
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('restaurant.dashboard') }}" 
                   class="px-6 py-3 bg-gray-200 text-gray-800 rounded-2xl font-semibold hover:bg-gray-300 transition">
                   Cancel
                </a>
                <button type="submit" 
                        class="bg-primary text-white px-6 py-3 rounded-2xl hover:bg-primarydark font-semibold transition">
                    Update Item
                </button>
            </div>
        </form>

    </div>

</main>

</body>
</html>
