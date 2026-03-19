@extends('layouts.app')
@section('title', 'Verdant Table — Home')
@section('description', 'Tell us what ingredients you have, and we\'ll craft the perfect seasonal meal plan.')

@section('content')
<!-- Hero -->
<section class="relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="text-[11px] uppercase tracking-widest font-semibold text-forest-700 mb-4 block">Farm-to-Table Intelligence</span>
            <h1 class="font-display text-5xl md:text-6xl font-bold leading-tight">Tell us what you have, We'll tell you <span class="italic text-forest-700">what to cook.</span></h1>
            <p class="text-gray-500 mt-5 leading-relaxed max-w-md">Transform your pantry staples into inspired seasonal meals with our AI-powered recipe engine.</p>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 mt-8">
                <div class="flex flex-wrap items-center bg-white rounded-3xl sm:rounded-full pl-5 pr-2 py-2 shadow-md gap-2 w-full max-w-lg min-h-[56px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    
                    <div id="tags-container" class="flex flex-wrap gap-2 items-center"></div>
                    
                    <input type="text" id="hero-ingredients" placeholder="Type ingredient and press Enter..." class="bg-transparent text-sm outline-none placeholder-gray-400 flex-1 min-w-[150px] border-0 focus:ring-0">
                    
                    <button id="btn-hero-generate" class="bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold px-6 py-3 rounded-full transition whitespace-nowrap ml-auto w-full sm:w-auto mt-2 sm:mt-0">Find Recipes</button>
                </div>
            </div>
            <div class="flex items-center gap-3 mt-5 text-xs text-gray-400">
                <span>Popular:</span>
                <span class="bg-sage-100 px-3 py-1 rounded-full cursor-pointer hover:bg-sage-200 transition text-forest-700 popular-tag">Plantain</span>
                <span class="bg-sage-100 px-3 py-1 rounded-full cursor-pointer hover:bg-sage-200 transition text-forest-700 popular-tag">Yam</span>
                <span class="bg-sage-100 px-3 py-1 rounded-full cursor-pointer hover:bg-sage-200 transition text-forest-700 popular-tag">Garri</span>
                <span class="bg-sage-100 px-3 py-1 rounded-full cursor-pointer hover:bg-sage-200 transition text-forest-700 popular-tag">Palm Oil</span>
            </div>
        </div>
        <div class="relative hidden lg:block">
            <div class="w-80 h-80 mx-auto rounded-full overflow-hidden shadow-2xl">
                <img src="{{ asset('images/hero_bowl.png') }}" alt="Beautiful food bowl" class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</section>

<!-- Seasonal Picks -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 pb-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <h2 class="font-display text-3xl font-bold">Seasonal Picks</h2>
            <p class="text-gray-500 text-sm mt-1">Curated recipes from this week's freshest produce.</p>
        </div>
        <a href="{{ route('recipes.index') }}" class="text-sm font-semibold text-forest-700 hover:underline hidden md:block">View All →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($recipes as $recipe)
        <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow">
            <div class="relative h-48 overflow-hidden">
                <img src="{{ asset($recipe->image) }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <span class="absolute top-3 left-3 bg-sage-100/90 text-forest-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">{{ $recipe->difficulty }}</span>
            </div>
            <div class="p-5">
                <div class="flex items-center gap-3 text-xs text-gray-400 mb-2">
                    <span>⏱ {{ $recipe->prep_time }} MIN</span>
                    <span class="text-amber-400">★ {{ number_format($recipe->rating, 1) }}</span>
                </div>
                <h3 class="font-display font-bold text-base leading-snug">{{ $recipe->title }}</h3>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Editorial -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 pb-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="group relative rounded-3xl overflow-hidden h-64">
            <img src="{{ asset('images/seasonal_prep.png') }}" alt="Seasonal Guide" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
            <div class="absolute bottom-6 left-6 right-6 text-white">
                <span class="text-[10px] uppercase tracking-widest font-bold">Editorial</span>
                <h3 class="font-display text-xl font-bold mt-1">The Spring Prep Guide: Maximizing Seasonal Flavors</h3>
            </div>
        </div>
        <div class="group relative rounded-3xl overflow-hidden h-64">
            <img src="{{ asset('images/inventory_insights.png') }}" alt="Inventory Insights" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
            <div class="absolute bottom-6 left-6 right-6 text-white">
                <span class="text-[10px] uppercase tracking-widest font-bold">Feature</span>
                <h3 class="font-display text-xl font-bold mt-1">Inventory Insights: AI-Powered Pantry Management</h3>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 pb-20">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
            <div class="w-12 h-12 bg-sage-100 rounded-2xl flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <h4 class="font-display font-bold text-base mb-2">Smart Pantry</h4>
            <p class="text-sm text-gray-500 leading-relaxed">Track every ingredient. From receipt scanning to manual entry — your virtual kitchen companion.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
            <div class="w-12 h-12 bg-sage-100 rounded-2xl flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h4 class="font-display font-bold text-base mb-2">Meal Planning</h4>
            <p class="text-sm text-gray-500 leading-relaxed">AI-generated weekly meal plans tailored to your dietary preferences, budget, and schedule.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
            <div class="w-12 h-12 bg-sage-100 rounded-2xl flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <h4 class="font-display font-bold text-base mb-2">Save & Share</h4>
            <p class="text-sm text-gray-500 leading-relaxed">Bookmark favorites, build collections, and share seasonal discoveries with friends & family.</p>
        </div>
    </div>
</section>

<!-- Loading Overlay -->
<div id="ai-loading" class="hidden fixed inset-0 bg-white/80 backdrop-blur-sm z-50 flex flex-col items-center justify-center">
    <div class="w-16 h-16 border-4 border-sage-200 border-t-forest-700 rounded-full animate-spin mb-4"></div>
    <h2 class="font-display text-2xl font-bold text-gray-800">Chef AI is thinking...</h2>
    <p class="text-gray-500 mt-2">Analyzing your ingredients and crafting custom recipes.</p>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btnGenerate = document.getElementById('btn-hero-generate');
        const inputIngredients = document.getElementById('hero-ingredients');
        const tagsContainer = document.getElementById('tags-container');
        const loadingOverlay = document.getElementById('ai-loading');
        const popularTags = document.querySelectorAll('.popular-tag');
        
        let ingredientsList = [];

        function renderTags() {
            if(!tagsContainer) return;
            tagsContainer.innerHTML = '';
            ingredientsList.forEach((tag, index) => {
                const tagEl = document.createElement('span');
                tagEl.className = 'bg-sage-100 border border-sage-200 text-forest-700 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-2 shadow-sm animate-fade-in-up';
                tagEl.innerHTML = `
                    ${tag}
                    <button type="button" class="hover:text-red-500 focus:outline-none font-bold text-sm leading-none" onclick="removeTag(${index})">
                        &times;
                    </button>
                `;
                tagsContainer.appendChild(tagEl);
            });
            
            // Adjust placeholder
            if (inputIngredients) {
                inputIngredients.placeholder = ingredientsList.length > 0 ? "Type another..." : "Type ingredient and press Enter...";
            }
        }

        window.removeTag = function(index) {
            ingredientsList.splice(index, 1);
            renderTags();
        };

        function addTag(val) {
            val = val.trim().replace(/^,+|,+$/g, ''); // strip leading/trailing commas
            if(val && !ingredientsList.includes(val)) {
                ingredientsList.push(val);
                renderTags();
            }
            if(inputIngredients) inputIngredients.value = '';
        }

        if(inputIngredients) {
            inputIngredients.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    addTag(this.value);
                } else if (e.key === 'Backspace' && this.value === '' && ingredientsList.length > 0) {
                    // Delete last tag if input is empty
                    ingredientsList.pop();
                    renderTags();
                }
            });
            
            inputIngredients.addEventListener('blur', function() {
                if(this.value.trim() !== '') {
                    addTag(this.value);
                }
            });
        }
        
        // Handle Popular Tags Clicks
        popularTags.forEach(tagBtn => {
            tagBtn.addEventListener('click', () => {
                addTag(tagBtn.innerText);
            });
        });

        if(btnGenerate) {
            btnGenerate.addEventListener('click', async () => {
                // Ensure any lingering text is added
                if(inputIngredients && inputIngredients.value.trim() !== '') {
                    addTag(inputIngredients.value);
                }

                if(ingredientsList.length === 0) {
                    alert('Please enter at least one ingredient to start!');
                    return;
                }

                loadingOverlay.classList.remove('hidden');
                const ingredientsString = ingredientsList.join(', ');
                
                try {
                    const response = await fetch("{{ route('recipes.generate') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ ingredients: ingredientsString })
                    });

                    const data = await response.json();

                    if(response.ok) {
                        window.location.href = data.redirect_url || "{{ route('recipes.index') }}";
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
