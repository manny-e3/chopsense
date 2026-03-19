@extends('layouts.app')
@section('title', 'Verdant Table — Recipe Results')
@section('description', 'Find recipes matching your pantry.')

@section('content')
<section class="max-w-7xl mx-auto px-6 lg:px-12 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Left Sidebar: Filters -->
        <div class="lg:col-span-3 space-y-6">
            <h2 class="font-display text-xl font-bold">Filters</h2>

            <form method="GET" action="{{ route('recipes.index') }}" class="space-y-6">
                <!-- Pantry Match -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="text-[11px] uppercase tracking-wider font-semibold text-gray-500">Pantry Match</label>
                        <span class="text-forest-700 font-bold text-sm" id="match-val">{{ request('match', 80) }}%+</span>
                    </div>
                    <input type="range" name="match" min="0" max="100" value="{{ request('match', 80) }}" class="w-full h-1 bg-sage-200 rounded-full appearance-none [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-forest-700" oninput="document.getElementById('match-val').textContent=this.value+'%+'">
                </div>

                <!-- Prep Time -->
                <div>
                    <label class="text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-3 block">Max Prep Time</label>
                    <div class="flex gap-2">
                        @foreach([15, 30, 45] as $time)
                        <label class="cursor-pointer">
                            <input type="radio" name="prep_time" value="{{ $time }}" class="peer hidden" {{ request('prep_time', 30) == $time ? 'checked' : '' }}>
                            <div class="px-4 py-2 rounded-full text-xs font-medium border border-gray-200 text-gray-600 bg-white peer-checked:border-2 peer-checked:border-forest-700 peer-checked:text-white peer-checked:bg-forest-700 transition">{{ $time === 45 ? '45+ min' : $time.' min' }}</div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Dietary -->
                <div>
                    <label class="text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-3 block">Dietary Needs</label>
                    <div class="space-y-2.5">
                        @foreach(['Plant-based', 'Gluten-Free', 'Low-Carb'] as $diet)
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" name="dietary[]" value="{{ $diet }}" class="w-5 h-5 rounded-full border-2 border-gray-300 text-forest-700 focus:ring-forest-700" {{ in_array($diet, request('dietary', [])) ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700">{{ $diet }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full bg-forest-700 text-white text-sm font-semibold py-2.5 rounded-xl hover:bg-forest-800 transition">Apply Filters</button>
            </form>

            <!-- Seasonal -->
            <div class="bg-sage-100 rounded-2xl p-5 mt-4">
                <span class="text-[10px] uppercase tracking-wider font-bold text-forest-700">Seasonal Update</span>
                <p class="text-sm text-gray-700 mt-2 leading-relaxed">Spring peas and asparagus are now in peak season.</p>
            </div>
        </div>

        <!-- Right: Recipe Grid -->
        <div class="lg:col-span-9">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6">
                <div>
                    <h1 class="font-display text-3xl md:text-4xl font-bold italic">Recipe Results</h1>
                    <p class="text-gray-500 text-sm mt-1">Found {{ $recipes->total() }} recipes matching your current pantry.</p>
                </div>
                <div class="flex items-center gap-4 mt-4 md:mt-0">
                    <button id="btn-generate-ai" class="flex items-center gap-2 bg-gradient-to-r from-forest-700 to-forest-600 hover:from-forest-800 hover:to-forest-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-md transition transform hover:-translate-y-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                        <span>Generate with AI</span>
                    </button>
                    
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-500 hidden sm:inline">Sort by:</span>
                        <select name="sort" class="text-sm font-semibold bg-transparent outline-none cursor-pointer border-0 focus:ring-0">
                            <option>Highest Match</option>
                            <option>Fastest Prep</option>
                            <option>Newest</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Loading Overlay -->
            <div id="ai-loading" class="hidden fixed inset-0 bg-white/80 backdrop-blur-sm z-50 flex flex-col items-center justify-center">
                <div class="w-16 h-16 border-4 border-sage-200 border-t-forest-700 rounded-full animate-spin mb-4"></div>
                <h2 class="font-display text-2xl font-bold text-gray-800">Chef AI is thinking...</h2>
                <p class="text-gray-500 mt-2">Analyzing your pantry and crafting custom recipes.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($recipes as $recipe)
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow">
                    <div class="relative h-48 overflow-hidden">
                        <img 
                            src="{{ empty($recipe->image) ? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80' : (str_starts_with($recipe->image, 'http') ? $recipe->image : asset((str_starts_with($recipe->image, '/') ? ltrim($recipe->image, '/') : $recipe->image))) }}" 
                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80';"
                            alt="{{ $recipe->title }}" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-forest-700 text-white text-[10px] font-bold px-3 py-1 rounded-full">✦ {{ $recipe->match_percent ?? 0 }}% MATCH</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center gap-3 text-xs text-gray-400 mb-2">
                            <span>⏱ {{ $recipe->prep_time }} MIN</span>
                            <span>🍴 {{ strtoupper($recipe->difficulty) }}</span>
                        </div>
                        <h3 class="font-display font-bold text-base leading-snug mb-3">{{ $recipe->title }}</h3>
                        <a href="{{ route('recipes.show', $recipe) }}" class="block w-full border-2 border-forest-700 text-forest-700 font-semibold text-sm py-2.5 rounded-xl hover:bg-forest-700 hover:text-white transition text-center">View Recipe</a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $recipes->links() }}
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btnGenerate = document.getElementById('btn-generate-ai');
        const loadingOverlay = document.getElementById('ai-loading');

        if(btnGenerate) {
            btnGenerate.addEventListener('click', async () => {
                loadingOverlay.classList.remove('hidden');
                
                try {
                    const response = await fetch("{{ route('recipes.generate') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });

                    const data = await response.json();

                    if(response.ok) {
                        // Redirect the page to show only the newly generated recipes
                        window.location.href = data.redirect_url || window.location.href;
                    } else {
                        loadingOverlay.classList.add('hidden');
                        alert(data.error || 'Failed to generate recipes. Try again.');
                    }
                } catch(err) {
                    loadingOverlay.classList.add('hidden');
                    alert('A network error occurred.');
                }
            });
        }
    });
</script>
@endsection
