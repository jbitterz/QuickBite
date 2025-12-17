<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite | Order Confirmed</title>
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
        }
    </script>
</head>
<body class="bg-gray-50 font-sans">

    <nav class="bg-white shadow-md sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">
            <a class="text-3xl font-extrabold tracking-tight">
                <span class="text-primary">Quick</span>Bite
            </a>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-20 text-center space-y-6">
        <div class="bg-soft_orange p-10 rounded-3xl border border-orange-200 shadow-lg">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">🎉 Order Placed!</h1>
            <p class="text-gray-700 text-lg mb-6">We're Processing your Order..</p>
            <p class="text-gray-800 font-semibold text-xl">Total: ₱{{ number_format($total, 2) }}</p>
        </div>

        <a href="{{ route('customer.dashboard') }}" 
           class="inline-block mt-6 bg-primary text-white px-8 py-3 rounded-2xl font-semibold hover:bg-primary_dark transition">
            Back to Dashboard
        </a>
    </main>

</body>
</html>
