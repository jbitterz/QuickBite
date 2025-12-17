<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite | Profile</title>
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
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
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

                <!-- Cart Icon -->
                <a href="/#" class="nav-icon text-2xl" title="Cart">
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

<main class="max-w-5xl mx-auto px-6 py-12">
    
    <div class="bg-white rounded-3xl border border-gray-200 shadow-xl p-10 space-y-8">

        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ url('/dashboard') }}" 
            class="inline-block bg-gray-200 text-gray-800 px-6 py-2 rounded-2xl hover:bg-gray-300 font-semibold transition">
            ← Back to Dashboard
            </a>
        </div>

        <div class="flex items-center justify-between">
            <h1 class="text-4xl font-extrabold text-gray-900">Your Profile</h1>
            <a href="{{ url('/profile/edit') }}" 
               class="bg-primary text-white px-6 py-3 rounded-2xl hover:bg-primary_dark font-semibold transition">
               Edit Profile
            </a>
        </div>

        
        {{-- Common Info --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-soft_orange p-6 rounded-2xl shadow-md flex flex-col items-center space-y-2 hover:scale-105 transform transition">
                <span class="text-3xl">👤</span>
                <p class="font-semibold text-gray-700">Username</p>
                <p class="text-gray-900 text-lg">{{ $user->username }}</p>
            </div>
            <div class="bg-soft_orange p-6 rounded-2xl shadow-md flex flex-col items-center space-y-2 hover:scale-105 transform transition">
                <span class="text-3xl">📧</span>
                <p class="font-semibold text-gray-700">Email</p>
                <p class="text-gray-900 text-lg">{{ $user->email }}</p>
            </div>
            <div class="bg-soft_orange p-6 rounded-2xl shadow-md flex flex-col items-center space-y-2 hover:scale-105 transform transition">
                <span class="text-3xl">🏷️</span>
                <p class="font-semibold text-gray-700">Role</p>
                <p class="text-gray-900 text-lg">{{ ucfirst($user->role) }}</p>
            </div>
        </div>

        {{-- Role-specific info --}}
        @if($user->role === 'restaurant')
            <h2 class="text-2xl font-bold text-primary">Restaurant Details 🍽️</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-light_orange p-6 rounded-2xl shadow-md hover:scale-105 transform transition">
                    <p class="font-semibold text-gray-700">Restaurant Name</p>
                    <p class="text-gray-900 text-lg">{{ $user->name }}</p>
                </div>
                <div class="bg-light_orange p-6 rounded-2xl shadow-md hover:scale-105 transform transition">
                    <p class="font-semibold text-gray-700">Address</p>
                    <p class="text-gray-900 text-lg">{{ $user->address }}</p>
                </div>
            </div>
        @elseif($user->role === 'customer')
            <h2 class="text-2xl font-bold text-primary">Customer Details 🛍️</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-light_orange p-6 rounded-2xl shadow-md hover:scale-105 transform transition">
                    <p class="font-semibold text-gray-700">Phone</p>
                    <p class="text-gray-900 text-lg">{{ $user->phone }}</p>
                </div>
                <div class="bg-light_orange p-6 rounded-2xl shadow-md hover:scale-105 transform transition">
                    <p class="font-semibold text-gray-700">Address</p>
                    <p class="text-gray-900 text-lg">{{ $user->address }}</p>
                </div>
            </div>
        @elseif($user->role === 'rider')
            <h2 class="text-2xl font-bold text-primary">Rider Details 🏍️</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-light_orange p-6 rounded-2xl shadow-md hover:scale-105 transform transition">
                    <p class="font-semibold text-gray-700">Phone</p>
                    <p class="text-gray-900 text-lg">{{ $user->phone }}</p>
                </div>
                <div class="bg-light_orange p-6 rounded-2xl shadow-md hover:scale-105 transform transition">
                    <p class="font-semibold text-gray-700">Vehicle</p>
                    <p class="text-gray-900 text-lg">{{ $user->rider?->vehicle_type ?? 'Not specified' }}</p>
                </div>
            </div>
        @endif

            {{-- Logout Button --}}
    <div class="mt-8">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="bg-red-500 text-white px-6 py-3 rounded-2xl hover:bg-red-600 font-semibold transition">
                Log Out
            </button>
        </form>
    </div>


    </div>
</main>

</body>
</html>
