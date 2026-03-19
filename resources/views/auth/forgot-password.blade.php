@extends('layouts.guest')
@section('title', 'Verdant Table — Reset Password')

@section('content')
<main class="flex-1 flex items-center justify-center px-6 py-16">
    <div class="bg-white rounded-3xl shadow-xl p-8 md:p-10 w-full max-w-md text-center">
        <!-- Lock Icon -->
        <div class="w-14 h-14 bg-sage-100 rounded-2xl mx-auto flex items-center justify-center mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>

        <h1 class="font-display text-2xl md:text-3xl font-bold mb-2">Reset Your Password</h1>
        <p class="text-sm text-gray-500 leading-relaxed mb-8 max-w-sm mx-auto">Enter the email associated with your account and we'll send a secure link to reset your password.</p>

        @if (session('status'))
            <div class="mb-4 text-sm text-forest-700 bg-sage-100 rounded-xl p-3">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5 text-left">
            @csrf

            <div>
                <label for="email" class="text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1.5 block">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="hello@example.com" class="w-full bg-sage-50 rounded-xl border-0 px-4 py-3.5 text-sm placeholder-gray-400 focus:ring-2 focus:ring-forest-700 outline-none">
                @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="w-full bg-forest-700 hover:bg-forest-800 text-white font-semibold text-base py-4 rounded-xl transition shadow-md flex items-center justify-center gap-2">
                Send Reset Link
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </form>

        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-forest-700 hover:underline mt-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Login
        </a>
    </div>
</main>

<div class="text-center pb-8">
    <p class="text-sm text-gray-400">Need help? <a href="#" class="text-forest-700 font-semibold hover:underline">Contact Support</a></p>
</div>
@endsection
