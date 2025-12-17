<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite | Edit Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#F28500",
                        primary_dark: "#cc6d00",
                        soft_orange: "#FFF4E5",
                        light_orange: "#FFE8CC",
                        accent_green: "#10B981"
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans">

<!-- NAVBAR -->
<nav class="bg-white shadow-md sticky top-0 z-20">
    <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">
        <a class="text-3xl font-extrabold tracking-tight">
            <span class="text-primary">Quick</span>Bite
        </a>
        <div class="flex items-center gap-6 text-gray-700">
            <a href="/restaurants" class="text-2xl hover:text-primary transition">🍽️</a>
            <a href="/profile" class="text-2xl hover:text-primary transition">👤</a>
        </div>
    </div>
</nav>

<main class="max-w-4xl mx-auto px-6 py-12">
    <div class="bg-white rounded-3xl border border-gray-200 shadow-xl p-10 space-y-8">
       
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ url('/profile') }}" 
            class="inline-block bg-gray-200 text-gray-800 px-6 py-2 rounded-2xl hover:bg-gray-300 font-semibold transition">
            ← Back to Profile
            </a>
        </div>

        <h1 class="text-4xl font-extrabold text-gray-900">Edit Your Profile ✏️</h1>

        {{-- Success Notification --}}
        @if(session('success'))
            <div class="bg-accent_green/20 border-l-4 border-accent_green text-green-900 px-6 py-4 rounded-xl mb-6 animate-bounce">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/profile/update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Common Fields --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label class="font-semibold text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ $user->username }}" 
                           class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary focus:border-transparent transition" required>
                </div>
                <div class="flex flex-col">
                    <label class="font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ $user->email }}" 
                           class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary focus:border-transparent transition" required>
                </div>
            </div>

            {{-- Role-specific Fields --}}
            @if($user->role === 'restaurant')
                <h2 class="text-2xl font-bold text-primary mt-8 mb-4">Restaurant Details 🍽️</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="flex flex-col">
                        <label class="font-semibold text-gray-700 mb-1">Restaurant Name</label>
                        <input type="text" name="restaurant_name" value="{{ $user->restaurant_name }}" 
                               class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary transition" required>
                    </div>
                    <div class="flex flex-col">
                        <label class="font-semibold text-gray-700 mb-1">Cuisine</label>
                        <input type="text" name="cuisine" value="{{ $user->cuisine }}" 
                               class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary transition">
                    </div>
                    <div class="flex flex-col">
                        <label class="font-semibold text-gray-700 mb-1">Address</label>
                        <input type="text" name="address" value="{{ $user->address }}" 
                               class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary transition">
                    </div>
                    <div class="flex items-center mt-6">
                        <input type="checkbox" name="is_open" id="is_open" class="mr-2" {{ $user->is_open ? 'checked' : '' }}>
                        <label for="is_open" class="font-semibold text-gray-700">Open Now?</label>
                    </div>
                </div>
            @elseif($user->role === 'customer')
                <h2 class="text-2xl font-bold text-primary mt-8 mb-4">Customer Details 🛍️</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="flex flex-col">
                        <label class="font-semibold text-gray-700 mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ $user->phone }}" 
                               class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary transition">
                    </div>
                    <div class="flex flex-col">
                        <label class="font-semibold text-gray-700 mb-1">Address</label>
                        <input type="text" name="address" value="{{ $user->address }}" 
                               class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary transition">
                    </div>
                </div>
            @elseif($user->role === 'rider')
                <h2 class="text-2xl font-bold text-primary mt-8 mb-4">Rider Details 🏍️</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="flex flex-col">
                        <label class="font-semibold text-gray-700 mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ $user->phone }}" 
                               class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary transition">
                    </div>
                    <div class="flex flex-col">
                        <label class="font-semibold text-gray-700 mb-1">Vehicle Type</label>
                        <input type="text" name="vehicle_type" value="{{ $user->vehicle_type }}" 
                               class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-primary transition">
                    </div>
                    <div class="flex items-center mt-6">
                        <input type="checkbox" name="is_available" id="is_available" class="mr-2" {{ $user->is_available ? 'checked' : '' }}>
                        <label for="is_available" class="font-semibold text-gray-700">Available?</label>
                    </div>
                </div>
            @endif

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-primary text-white px-6 py-3 rounded-2xl hover:bg-primary_dark font-semibold transition">
                    Save Changes
                </button>
            </div>

        </form>
    </div>
</main>

</body>
</html>
