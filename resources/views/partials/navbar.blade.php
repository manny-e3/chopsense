@php
    $currentRoute = request()->route()?->getName() ?? '';
@endphp
<nav class="flex items-center justify-between px-6 lg:px-12 py-4 bg-white border-b border-gray-100">
    <a href="{{ route('home') }}" class="text-xl font-display font-bold tracking-tight"></a>
    <div class="hidden md:flex items-center gap-8 text-sm font-medium">
        <a href="{{ route('home') }}" class="{{ $currentRoute === 'home' ? 'text-forest-700 border-b-2 border-forest-700 pb-0.5' : 'text-gray-500 hover:text-forest-700 transition' }}">Home</a>
        <a href="{{ route('pantry.index') }}" class="{{ str_starts_with($currentRoute, 'pantry') ? 'text-forest-700 border-b-2 border-forest-700 pb-0.5' : 'text-gray-500 hover:text-forest-700 transition' }}">Pantry</a>
        <a href="{{ route('mealplan.create') }}" class="{{ str_starts_with($currentRoute, 'mealplan') ? 'text-forest-700 border-b-2 border-forest-700 pb-0.5' : 'text-gray-500 hover:text-forest-700 transition' }}">Meal Plan</a>
        <a href="{{ route('saved.index') }}" class="{{ str_starts_with($currentRoute, 'saved') ? 'text-forest-700 border-b-2 border-forest-700 pb-0.5' : 'text-gray-500 hover:text-forest-700 transition' }}">Saved</a>
    </div>
    <div class="flex items-center gap-3">
        @auth
            <button class="text-gray-500 hover:text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
            <a href="{{ route('profile.show') }}" class="w-9 h-9 rounded-full bg-forest-700 text-white flex items-center justify-center text-sm hover:bg-forest-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </a>
        @else
            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-forest-700 transition">Login</a>
            <a href="{{ route('register') }}" class="bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold px-5 py-2 rounded-full transition">Sign Up</a>
        @endauth
    </div>
</nav>
