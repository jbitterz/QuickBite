<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $restaurant->name }} | Menu</title>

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
        };
    </script>

    <style>
        .menu-card {
            transition: 0.25s ease;
        }
        .menu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 25px rgba(242, 133, 0, 0.25);
            border-color: #F28500;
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
                <a href="{{ route('cart.index') }}" class="nav-icon text-2xl" title="Cart">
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

    

<!-- Success Notification -->
@if(session('success'))
    <div id="success-notif" 
         class="fixed top-20 right-6 bg-primary text-white px-6 py-3 rounded-2xl shadow-lg font-semibold flex items-center space-x-2 z-50">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>

    <script>
        setTimeout(() => {
            const notif = document.getElementById('success-notif');
            if (notif) {
                notif.classList.add('transition', 'duration-500', 'opacity-0');
                setTimeout(() => notif.remove(), 500); // remove from DOM after fade
            }
        }, 3000); // hide after 3 seconds
    </script>
@endif


<header class="max-w-7xl mx-auto px-6 mt-10 mb-8">

        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ url('/dashboard') }}" 
            class="inline-block bg-gray-200 text-gray-800 px-6 py-2 rounded-2xl hover:bg-gray-300 font-semibold transition">
            ← Back to Dashboard
            </a>
        </div>
    </header>


    <!-- RESTAURANT INFO BANNER -->
    <section class="max-w-5xl mx-auto mt-10 mb-10 bg-soft_orange p-10 rounded-3xl border border-orange-200 shadow-lg">
        <h2 class="text-4xl font-extrabold mb-2 text-gray-900">{{ $restaurant->name }}</h2>
        <p class="text-gray-700 text-lg mb-1">{{ $restaurant->address ?? 'No address' }}</p>
    </section>

    <!-- MENU ITEMS -->
    <main class="max-w-5xl mx-auto px-6 pb-20">

        <h2 class="text-2xl font-bold mb-6">Menu</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            @forelse($menuItems as $item)
                <div class="menu-card bg-white border border-gray-200 rounded-3xl p-6 shadow-md">

                    <!-- Image -->
                    <div class="h-48 w-full rounded-xl overflow-hidden mb-4">
                        <img 
                            src="{{ $item->image ?? 'https://via.placeholder.com/500x350?text=Menu+Item' }}"
                            class="w-full h-full object-cover"
                        >
                    </div>

                    <!-- Info -->
                    <h3 class="text-2xl font-extrabold text-gray-900">{{ $item->name }}</h3>
                    <p class="text-gray-600 text-sm mt-1">{{ $item->description }}</p>

                    <p class="text-primary font-extrabold text-xl mt-3">
                        ₱{{ number_format($item->price, 2) }}
                    </p>

                    <form action="{{ route('cart.add', $item->id) }}" method="POST" class="mt-4">
                        @csrf
                        <button type="submit"
                            class="bg-primary text-white w-full py-3 rounded-xl font-semibold hover:bg-primary_dark transition">
                            Add to Cart
                        </button>
                    </form>

                </div>
            @empty
                <p class="text-gray-600">This restaurant has no menu items yet.</p>
            @endforelse

        </div>

    </main>

</body>
</html>
