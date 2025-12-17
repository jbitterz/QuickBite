<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite Delivery - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Custom Tailwind Configuration for Colors --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#F28500', // Your primary color
                        'secondary': '#CC7722', // Your secondary color
                    }
                }
            }
        }
    </script>

</head>
<body class="font-sans antialiased">

    {{-- 1. Navigation Bar --}}
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- Logo/Brand --}}
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-gray-800">
                        <span class="text-primary">Quick</span>Bite
                    </span>
                </div>
                
                {{-- Navigation Links --}}
                <div class="flex items-center space-x-4">
                    <a href="/login" class="text-gray-600 hover:text-primary transition duration-150">Login</a>
                    <a href="/register" 
                       class="px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-secondary transition duration-150 shadow-md">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- 2. Hero Section --}}
    <header class="bg-gray-50 pt-16 pb-24 sm:pt-24 sm:pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-12 items-center">
            
            {{-- Left Column: Headline and CTA --}}
            <div class="space-y-6">
                <span class="inline-block px-3 py-1 text-sm font-semibold text-primary bg-yellow-100 rounded-full">Fast. Fresh. Delivered.</span>
                
                <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-gray-900 leading-tight">
                    The simplest way to <span class="text-primary">order food</span> online.
                </h1>
                
                <p class="text-xl text-gray-600 max-w-lg">
                    Browse the best local restaurants, track your order in real-time, and get meals delivered right to your door.
                </p>
                
                {{-- Call-to-Action Buttons --}}
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 pt-4">
                    <a href="/register" 
                       class="px-8 py-3 text-lg font-bold text-white bg-primary rounded-lg shadow-xl hover:bg-secondary transition duration-300 transform hover:scale-105 text-center">
                        Start Ordering Now
                    </a>
                    <a href="/restaurants" 
                       class="px-8 py-3 text-lg font-medium text-gray-700 bg-white border border-gray-300 rounded-lg shadow-md hover:bg-gray-100 transition duration-300 text-center">
                        See Restaurants
                    </a>
                </div>
            </div>

            {{-- Right Column: Image Placeholder --}}
            <div class="hidden md:block">
                {{-- 

[Image of high-quality food delivery app interface]
 --}}
                <div class="bg-gray-200 rounded-2xl h-96 flex items-center justify-center shadow-2xl">
                    <p class="text-gray-500 text-lg font-medium">Hero Image Placeholder</p>
                </div>
            </div>
            
        </div>
    </header>

    {{-- 3. Features Section --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-12">Built for Everyone.</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                {{-- Feature 1: Customer --}}
                <div class="p-6 bg-gray-50 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                    <svg class="w-10 h-10 mx-auto mb-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Customers: Easy Ordering</h3>
                    <p class="text-gray-600">Quickly browse menus, customize orders, and track your delivery status from preparation to arrival.</p>
                </div>

                {{-- Feature 2: Restaurant --}}
                <div class="p-6 bg-gray-50 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                    <svg class="w-10 h-10 mx-auto mb-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Restaurants: Manage Orders</h3>
                    <p class="text-gray-600">A dedicated dashboard to confirm incoming orders, update item availability, and manage your menu in one place.</p>
                </div>

                {{-- Feature 3: Rider --}}
                <div class="p-6 bg-gray-50 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                    <svg class="w-10 h-10 mx-auto mb-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19L3 6l12-3M9 19h12M9 6l-6 3v13l6-3"></path></svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Riders: Efficient Delivery</h3>
                    <p class="text-gray-600">Quickly view available delivery requests and update status with simple, clear actions on the road.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Footer --}}
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy; 2025 QuickBite Delivery. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>