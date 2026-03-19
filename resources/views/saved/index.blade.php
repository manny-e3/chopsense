@extends('layouts.app')
@section('title', 'Verdant Table — Your Culinary Archive')

@section('content')
<!-- Page Header -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 pt-10 pb-4">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-4xl md:text-5xl font-bold">Your Culinary Archive</h1>
            <p class="text-gray-500 text-sm mt-2">{{ $savedRecipes->total() }} recipes saved for your next kitchen adventure.</p>
        </div>
        <button class="inline-flex items-center gap-2 bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold px-5 py-3 rounded-full transition self-start md:self-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Collection
        </button>
    </div>
</section>

<!-- Category Tabs -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 pb-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mt-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('saved.index') }}" class="px-5 py-2 rounded-full text-sm font-semibold border-2 border-gray-900 bg-white text-gray-900">All Recipes</a>
            @foreach(['Breakfast', 'Dinner', 'Quick & Easy', 'Vegetarian'] as $tab)
            <a href="{{ route('saved.index', ['category' => $tab]) }}" class="px-5 py-2 rounded-full text-sm font-medium text-gray-500 bg-white border border-gray-200 hover:border-gray-400 transition">{{ $tab }}</a>
            @endforeach
        </div>
    </div>
</section>

<!-- Recipe Cards -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 pb-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($savedRecipes as $saved)
        @php $recipe = $saved->recipe; @endphp
        <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow">
            <div class="relative h-44 overflow-hidden">
                <img src="{{ asset($recipe->image) }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <form action="{{ route('saved.destroy', $saved) }}" method="POST" class="absolute top-3 right-3">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-8 h-8 rounded-lg bg-forest-700 flex items-center justify-center shadow-md hover:bg-forest-800 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                    </button>
                </form>
                <span class="absolute bottom-3 left-3 bg-forest-700/90 text-white text-[10px] font-bold px-2.5 py-1 rounded-full">{{ $recipe->prep_time }} MIN</span>
            </div>
            <div class="p-4">
                <div class="flex items-center gap-1 text-xs mb-1.5">
                    <span class="text-amber-400">★</span>
                    <span class="font-semibold text-gray-900">{{ number_format($recipe->rating, 1) }}</span>
                    <span class="text-gray-400">({{ rand(40, 250) }} reviews)</span>
                </div>
                <h3 class="font-display font-bold text-sm leading-snug mb-1">{{ $recipe->title }}</h3>
                <p class="text-xs text-gray-500 leading-relaxed line-clamp-2">{{ $recipe->description }}</p>
                <div class="flex items-center justify-between mt-3">
                    <div class="flex gap-1">
                        @foreach(explode(',', $recipe->dietary_tags) as $tag)
                        <span class="w-5 h-5 rounded-full bg-forest-700 text-white text-[8px] flex items-center justify-center font-bold">{{ strtoupper(substr(trim($tag), 0, 1)) }}</span>
                        @endforeach
                    </div>
                    <a href="#" class="text-[10px] uppercase tracking-wider font-bold text-forest-700 hover:underline flex items-center gap-1">
                        View Recipe
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
        @endforeach

        <!-- New Collection CTA -->
        <div class="bg-sage-100 rounded-2xl p-8 flex flex-col items-center justify-center text-center border-2 border-dashed border-sage-300 hover:border-forest-700/40 transition cursor-pointer">
            <div class="w-14 h-14 bg-forest-700 rounded-2xl flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <h3 class="font-display font-bold text-base mb-1.5">New Collection</h3>
            <p class="text-xs text-gray-500 leading-relaxed mb-4">Organize your saved recipes into personalized folders.</p>
            <button class="bg-gray-900 text-white text-[10px] uppercase tracking-wider font-bold px-5 py-2.5 rounded-full hover:bg-gray-700 transition">Create Now</button>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $savedRecipes->links() }}
    </div>
</section>
@endsection
