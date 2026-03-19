@extends('layouts.guest')
@section('title', 'Verdant Table — Sign In')

@section('content')
<main class="flex-1 relative flex items-center justify-center py-12 px-6">
    <!-- Background -->
    <div class="absolute inset-0 overflow-hidden">
        <img src="{{ asset('images/seasonal_prep.png') }}" alt="" class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-b from-sage-50/80 via-sage-50/50 to-sage-50/90"></div>
    </div>

    <!-- Login Card -->
    <div class="relative bg-white rounded-3xl shadow-xl p-8 md:p-10 w-full max-w-md z-10">
        <h1 class="font-display text-3xl font-bold text-center mb-2">Welcome Back</h1>
        <p class="text-sm text-gray-500 text-center mb-8">Please enter your details to sign in.</p>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-4 text-sm text-forest-700 bg-sage-100 rounded-xl p-3 text-center">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="text-sm font-semibold text-gray-700 mb-1.5 block">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="hello@verdanttable.com" class="w-full bg-sage-50 rounded-xl border-0 px-4 py-3.5 text-sm placeholder-gray-400 focus:ring-2 focus:ring-forest-700 outline-none">
                @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label for="password" class="text-sm font-semibold text-gray-700">Password</label>
                    <a href="{{ route('password.request') }}" class="text-sm font-semibold text-forest-700 hover:underline">Forgot Password?</a>
                </div>
                <div class="relative">
                    <input id="password" name="password" type="password" required placeholder="••••••••" class="w-full bg-sage-50 rounded-xl border-0 px-4 py-3.5 text-sm placeholder-gray-400 focus:ring-2 focus:ring-forest-700 outline-none pr-12">
                    <button type="button" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition" onclick="const i=this.parentElement.querySelector('input');i.type=i.type==='password'?'text':'password'">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
                @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-forest-700 focus:ring-forest-700">
                <label for="remember_me" class="ms-2 text-sm text-gray-600">Remember me</label>
            </div>

            <button type="submit" class="w-full bg-forest-700 hover:bg-forest-800 text-white font-semibold text-base py-4 rounded-xl transition shadow-md">Sign In</button>
        </form>

        <!-- Divider -->
        <div class="flex items-center gap-4 my-6">
            <div class="flex-1 h-px bg-gray-200"></div>
            <span class="text-[11px] uppercase tracking-wider text-gray-400 font-medium">Or Continue With</span>
            <div class="flex-1 h-px bg-gray-200"></div>
        </div>

        <!-- Social -->
        <div class="grid grid-cols-2 gap-3">
            <button class="flex items-center justify-center gap-2 bg-white border border-gray-200 rounded-xl py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                <svg class="w-5 h-5" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                Google
            </button>
            <button class="flex items-center justify-center gap-2 bg-white border border-gray-200 rounded-xl py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                Apple
            </button>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-semibold text-forest-700 hover:underline ml-1">Join Now</a>
        </p>
    </div>
</main>
@endsection
