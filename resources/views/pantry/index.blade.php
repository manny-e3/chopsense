@extends('layouts.app')
@section('title', 'Verdant Table — Pantry')

@section('content')
<section class="max-w-7xl mx-auto px-6 lg:px-12 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Left Sidebar -->
        <div class="lg:col-span-4 space-y-6">
            <h2 class="font-display text-3xl font-bold">My Pantry</h2>

            <!-- Quick Add -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-display font-bold text-lg mb-4">Quick Add</h3>
                <form action="{{ route('pantry.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input name="name" type="text" placeholder="Ingredient name…" class="w-full bg-sage-50 rounded-xl border-0 px-4 py-3 text-sm placeholder-gray-400 focus:ring-2 focus:ring-forest-700">
                    <div class="grid grid-cols-2 gap-3">
                        <input name="quantity" type="text" placeholder="Quantity" class="bg-sage-50 rounded-xl border-0 px-4 py-3 text-sm placeholder-gray-400 focus:ring-2 focus:ring-forest-700">
                        <select name="category" class="bg-sage-50 rounded-xl border-0 px-4 py-3 text-sm text-gray-500 focus:ring-2 focus:ring-forest-700">
                            <option>Category</option>
                            <option>Fresh Produce</option>
                            <option>Grains & Legumes</option>
                            <option>Oils & Condiments</option>
                            <option>Dairy</option>
                            <option>Protein</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-forest-700 hover:bg-forest-800 text-white font-semibold text-sm py-3 rounded-xl transition">+ Add to Pantry</button>
                </form>
            </div>

            <!-- Stats -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-sm font-bold mb-4">Pantry Stats</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm"><span class="text-gray-500">Total Items</span><span class="font-bold">{{ $pantryItems->count() }}</span></div>
                    <div class="flex justify-between text-sm"><span class="text-gray-500">Expiring Soon</span><span class="font-bold text-burnt-500">{{ $pantryItems->where('expires_at', '<=', now()->addDays(3))->where('expires_at', '>=', now())->count() }}</span></div>
                    <div class="flex justify-between text-sm"><span class="text-gray-500">Categories</span><span class="font-bold">{{ $pantryItems->unique('category')->count() }}</span></div>
                </div>
            </div>

            <!-- Scan Receipt CTA -->
            <div class="bg-forest-700 rounded-2xl p-6 text-white text-center">
                <div class="w-12 h-12 bg-white/20 rounded-2xl mx-auto flex items-center justify-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h4 class="font-display font-bold text-lg">Scan a Receipt</h4>
                <p class="text-sm text-white/70 mt-1">Instantly add items from your grocery receipt.</p>
                <button class="mt-4 bg-white text-forest-700 font-semibold text-sm px-6 py-2.5 rounded-full hover:bg-gray-100 transition">Open Scanner</button>
            </div>
        </div>

        <!-- Right: Ingredients -->
        <div class="lg:col-span-8">
            @php
                $categories = $pantryItems->groupBy(function($item) {
                    return $item->ingredient->category ?? 'Other';
                });
            @endphp
            @foreach($categories as $category => $items)
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display text-lg font-bold">{{ $category }}</h3>
                    <span class="text-xs text-gray-400">{{ $items->count() }} items</span>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($items as $item)
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center gap-3 hover:shadow-md transition-shadow">
                        <div class="w-12 h-12 bg-sage-100 rounded-xl flex items-center justify-center text-lg">🥬</div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-semibold text-sm truncate">{{ $item->ingredient->name }}</h4>
                            <p class="text-xs text-gray-400">{{ $item->quantity }}</p>
                        </div>
                        <form action="{{ route('pantry.destroy', $item) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-gray-300 hover:text-red-400 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach

            @if($pantryItems->isEmpty())
            <div class="text-center py-16">
                <p class="text-gray-400">Your pantry is empty. Add some ingredients to get started!</p>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection
