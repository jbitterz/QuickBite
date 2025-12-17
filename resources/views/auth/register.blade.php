<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#F28500',
                        'secondary': '#CC7722',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50" x-data="{ role: '{{ old('role') ?? 'customer' }}' }">

<div class="flex items-center justify-center min-h-screen py-12">
    <!-- Increased container width -->
    <div class="w-full max-w-2xl p-8 space-y-6 bg-white rounded-xl shadow-2xl border border-gray-100">

        <div class="text-center">
            <h2 class="mt-4 text-3xl font-extrabold text-gray-900">Create Your QuickBite Account</h2>
            <p class="mt-2 text-sm text-gray-600">Join us to start ordering or managing deliveries.</p>
        </div>

        <!-- Display validation errors -->
        @if ($errors->any())
            <div class="p-3 text-sm font-medium text-red-700 bg-red-100 border border-red-200 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="space-y-4" method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf

            <!-- Role Selection -->
            <div class="pb-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">I want to register as a:</label>
                <div class="flex space-x-4">
                    <label class="flex items-center p-3 w-1/3 bg-gray-100 rounded-lg cursor-pointer hover:bg-gray-200">
                        <input type="radio" name="role" value="customer" x-model="role">
                        <span class="ml-3 text-sm font-medium text-gray-700">Customer</span>
                    </label>
                    <label class="flex items-center p-3 w-1/3 bg-gray-100 rounded-lg cursor-pointer hover:bg-gray-200">
                        <input type="radio" name="role" value="restaurant" x-model="role">
                        <span class="ml-3 text-sm font-medium text-gray-700">Restaurant</span>
                    </label>
                    <label class="flex items-center p-3 w-1/3 bg-gray-100 rounded-lg cursor-pointer hover:bg-gray-200">
                        <input type="radio" name="role" value="rider" x-model="role">
                        <span class="ml-3 text-sm font-medium text-gray-700">Rider</span>
                    </label>
                </div>
            </div>

            <!-- Customer / Rider Name -->
            <div x-show="role != 'restaurant'" x-cloak>
                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">
            </div>

            <!-- Restaurant Name -->
            <div x-show="role == 'restaurant'" x-cloak>
                <label class="block text-sm font-medium text-gray-700">Restaurant Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">
            </div>


            <!-- Username -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">
            </div>

            <!-- Phone -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">
            </div>

            <!-- Address -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Address</label>
                <textarea name="address" rows="2"
                          class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">{{ old('address') }}</textarea>
            </div>

            <!-- Restaurant Fields -->
            <div x-show="role == 'restaurant'" x-cloak>
                <label class="block text-sm font-medium text-gray-700">Restaurant Image</label>
                <input type="file" name="image" accept="image/*"
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">
            </div>

            <!-- Rider Fields -->
            <div x-show="role == 'rider'" x-cloak>
                <label class="block text-sm font-medium text-gray-700">Vehicle Type</label>
                <input type="text" name="vehicle_type" value="{{ old('vehicle_type') }}"
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">

                <label class="block text-sm font-medium text-gray-700 mt-2">License Plate</label>
                <input type="text" name="license_plate" value="{{ old('license_plate') }}"
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mt-2">Password</label>
                <input type="password" name="password" required
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">

                <label class="block text-sm font-medium text-gray-700 mt-2">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-primary focus:border-primary">
            </div>

            <!-- Submit -->
            <div class="pt-2">
                <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm
                               text-sm font-medium text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Register Account
                </button>
            </div>

        </form>

        {{-- Login Link --}}
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Don't have an account?
                <a href="{{ route('login') }}" class="font-medium text-primary hover:text-secondary">
                    Sign in here
                </a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
