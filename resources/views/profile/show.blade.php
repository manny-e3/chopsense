@extends('layouts.app')
@section('title', 'Verdant Table — Profile')

@section('content')
<!-- Profile Header -->
<section class="max-w-5xl mx-auto px-6 lg:px-12 pt-10 pb-6">
    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
        <div class="relative">
            <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-white shadow-lg">
                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b47c?w=200&h=200&fit=crop&crop=face" alt="{{ $user->name }}" class="w-full h-full object-cover">
            </div>
            <button class="absolute bottom-0 right-0 w-8 h-8 bg-forest-700 rounded-full flex items-center justify-center text-white shadow-md hover:bg-forest-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            </button>
        </div>
        <div class="flex-1">
            <h1 class="font-display text-3xl md:text-4xl font-bold">{{ $user->name }}</h1>
            <p class="flex items-center gap-1.5 text-sm text-gray-500 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-forest-700" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                {{ $user->location ?? 'San Francisco, CA' }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('profile.edit') }}" class="bg-forest-700 hover:bg-forest-800 text-white font-semibold text-sm px-6 py-2.5 rounded-full transition">Edit Profile</a>
            <button class="bg-white border border-gray-200 text-gray-700 font-medium text-sm px-6 py-2.5 rounded-full hover:bg-gray-50 transition">Share</button>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="max-w-5xl mx-auto px-6 lg:px-12 pb-8">
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 text-center border border-gray-100 shadow-sm">
            <span class="text-3xl font-bold text-forest-700 font-display">{{ $stats['saved'] }}</span>
            <div class="w-5 h-0.5 bg-burnt-500 mx-auto mt-2 mb-1 rounded-full"></div>
            <p class="text-[10px] uppercase tracking-wider font-semibold text-gray-500">Saved Recipes</p>
        </div>
        <div class="bg-white rounded-2xl p-5 text-center border border-gray-100 shadow-sm">
            <span class="text-3xl font-bold text-forest-700 font-display">{{ $stats['plans'] }}</span>
            <div class="w-5 h-0.5 bg-burnt-500 mx-auto mt-2 mb-1 rounded-full"></div>
            <p class="text-[10px] uppercase tracking-wider font-semibold text-gray-500">Meal Plans</p>
        </div>
        <div class="bg-white rounded-2xl p-5 text-center border border-gray-100 shadow-sm">
            <span class="text-3xl font-bold text-forest-700 font-display">{{ $stats['pantry'] }}</span>
            <div class="w-5 h-0.5 bg-burnt-500 mx-auto mt-2 mb-1 rounded-full"></div>
            <p class="text-[10px] uppercase tracking-wider font-semibold text-gray-500">Pantry Items</p>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="max-w-5xl mx-auto px-6 lg:px-12 pb-16">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
        <!-- Left Column -->
        <div class="lg:col-span-3 space-y-8">
            <!-- Dietary Preferences -->
            <div>
                <h2 class="font-display text-xl font-bold mb-4">Dietary Preferences</h2>
                <div class="flex flex-wrap items-center gap-2.5">
                    @foreach($preferences as $pref)
                    <span class="inline-flex items-center gap-1.5 bg-forest-700 text-white text-sm font-medium px-4 py-2 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        {{ $pref->preference }}
                    </span>
                    @endforeach
                    <span class="bg-white border border-gray-200 text-gray-600 text-sm font-medium px-4 py-2 rounded-full hover:border-gray-400 cursor-pointer transition">Low Carb</span>
                    <span class="bg-white border border-gray-200 text-gray-600 text-sm font-medium px-4 py-2 rounded-full hover:border-gray-400 cursor-pointer transition">Keto</span>
                    <button class="w-9 h-9 rounded-full border border-gray-200 text-gray-400 flex items-center justify-center hover:border-forest-700 hover:text-forest-700 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>
            </div>

            <!-- Account Settings -->
            <div>
                <h2 class="font-display text-xl font-bold mb-4">Account Settings</h2>
                <div class="space-y-3">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-4 bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
                        <div class="w-10 h-10 bg-sage-100 rounded-xl flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-sm">Personal Information</h4>
                            <p class="text-xs text-gray-500 mt-0.5">Manage your name, email, and bio</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-forest-700 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <div class="flex items-center gap-4 bg-sage-50 rounded-2xl p-5 border-2 border-sage-200 relative">
                        <span class="absolute top-3 right-4 bg-forest-700 text-white text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full">Active</span>
                        <div class="w-10 h-10 bg-amber-500 rounded-xl flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-sm">Subscription Plan <span class="text-forest-700 font-bold ml-1">Verdant Plus</span></h4>
                            <p class="text-xs text-gray-500 mt-0.5">Billing cycle ends on Dec 15, {{ date('Y') }}</p>
                        </div>
                    </div>

                    <a href="#" class="flex items-center gap-4 bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
                        <div class="w-10 h-10 bg-sage-100 rounded-xl flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-sm">App Settings</h4>
                            <p class="text-xs text-gray-500 mt-0.5">Notifications, privacy, and display mode</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-forest-700 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="#" class="flex items-center gap-4 bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
                        <div class="w-10 h-10 bg-sage-100 rounded-xl flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-sm">Help & Support</h4>
                            <p class="text-xs text-gray-500 mt-0.5">FAQs, contact us, and documentation</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-forest-700 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-forest-700 rounded-3xl p-6 text-white">
                <span class="text-[10px] uppercase tracking-wider font-bold bg-white/20 px-3 py-1 rounded-full">Chef's Recommendation</span>
                <h3 class="font-display text-xl font-bold mt-4 leading-snug">Invite friends & earn free recipes.</h3>
                <p class="text-sm text-white/80 mt-2 leading-relaxed">Get a curated seasonal cookbook for every 3 friends who join Verdant Table.</p>
                <button class="mt-5 bg-white text-forest-700 font-semibold text-sm px-6 py-3 rounded-full hover:bg-gray-100 transition w-full">Share Invitation Link</button>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm text-center">
                <p class="text-sm text-gray-500 mb-4">Logged in as {{ $user->email }}</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 border-2 border-gray-200 text-gray-600 font-semibold text-sm px-8 py-3 rounded-full hover:border-red-300 hover:text-red-500 transition w-full justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
