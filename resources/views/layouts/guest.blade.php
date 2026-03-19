<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Verdant Table')</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-sage-50 text-gray-900 min-h-screen flex flex-col">
        <!-- Guest Navbar -->
        <nav class="flex items-center justify-between px-6 lg:px-12 py-4 bg-white border-b border-gray-100">
            <a href="{{ route('home') }}" class="text-xl font-display font-bold tracking-tight text-forest-700">Verdant Table</a>
            <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="#" class="text-gray-500 hover:text-forest-700 transition">Explore</a>
                <a href="#" class="text-gray-500 hover:text-forest-700 transition">Meal Plans</a>
                <a href="#" class="text-gray-500 hover:text-forest-700 transition">Groceries</a>
                <a href="#" class="text-gray-500 hover:text-forest-700 transition">About</a>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-forest-700 transition {{ request()->routeIs('login') ? 'font-semibold text-forest-700 border-b-2 border-forest-700 pb-0.5' : '' }}">Login</a>
                <a href="{{ route('register') }}" class="bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold px-5 py-2 rounded-full transition">Sign Up</a>
            </div>
        </nav>

        @yield('content')

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-100 mt-auto">
            <div class="max-w-7xl mx-auto px-6 lg:px-12 py-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <div>
                    <span class="font-display font-bold text-sm text-forest-700">Verdant Table</span>
                    <p class="text-[11px] text-gray-400 mt-0.5">© {{ date('Y') }} Verdant Table. Nourishing your life, organically.</p>
                </div>
                <div class="flex flex-wrap items-center gap-6 text-[11px] text-gray-400 font-medium">
                    <a href="#" class="hover:text-forest-700 underline transition">Privacy Policy</a>
                    <a href="#" class="hover:text-forest-700 underline transition">Terms of Service</a>
                    <a href="#" class="hover:text-forest-700 transition">Cookie Settings</a>
                    <a href="#" class="hover:text-forest-700 transition">Contact Us</a>
                </div>
            </div>
        </footer>

        @stack('scripts')
    </body>
</html>
