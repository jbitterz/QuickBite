<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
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
<body class="bg-gray-50">

<div class="flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-xl shadow-2xl border border-gray-100">
        
        <div class="text-center">
            <svg class="w-12 h-12 mx-auto text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243m10.121-10.121L13.414 3.1a1.998 1.998 0 00-2.828 0L6.343 7.343m10.121 10.121L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243m10.121-10.121L13.414 3.1a1.998 1.998 0 00-2.828 0L6.343 7.343"></path>
            </svg>
            <h2 class="mt-4 text-3xl font-extrabold text-gray-900">
                Sign in to QuickBite
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Enter your credentials to continue.
            </p>
        </div>

        {{-- Show Validation Errors --}}
        @if ($errors->any())
            <div class="p-3 text-sm font-medium text-red-700 bg-red-100 border border-red-200 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Login Form --}}
        <form class="space-y-6" method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email Field --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <div class="mt-1">
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm appearance-none
                                  focus:outline-none focus:ring-primary focus:border-primary sm:text-sm
                                  @error('email') border-red-500 @enderror">
                </div>
            </div>

            {{-- Password Field --}}
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <div class="mt-1">
                    <input id="password" name="password" type="password" required
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm appearance-none
                                  focus:outline-none focus:ring-primary focus:border-primary sm:text-sm
                                  @error('password') border-red-500 @enderror">
                </div>
            </div>

            {{-- Remember Me & Forgot Password --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember_me" name="remember" type="checkbox"
                           class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary">
                    <label for="remember_me" class="ml-2 text-sm text-gray-900">Remember me</label>
                </div>

                <div class="text-sm">
                    <a href="/forgot-password" class="font-medium text-primary hover:text-secondary">
                        Forgot your password?
                    </a>
                </div>
            </div>

            {{-- Submit Button --}}
            <div>
                <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm
                               text-sm font-medium text-white bg-primary hover:bg-secondary
                               focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-150 ease-in-out">
                    Sign in
                </button>
            </div>
        </form>

        {{-- Registration Link --}}
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-primary hover:text-secondary">
                    Sign up here
                </a>
            </p>
        </div>

    </div>
</div>

</body>
</html>
