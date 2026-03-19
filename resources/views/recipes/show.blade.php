@extends('layouts.app')
@section('title', 'Verdant Table — ' . $recipe->title)
@section('description', $recipe->description ?? 'A delicious recipe crafted just for you.')

@section('content')
<!-- Soft Background Wrapper for Header -->
<div class="bg-[#F8F9F3] pt-12 pb-16 mb-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-8 items-center relative z-10 lg:pl-4">
            <!-- Left Text Content -->
            <div class="flex flex-col items-start pr-0">
                <!-- Rating Pill -->
                <div class="bg-amber-500 text-black text-[9px] font-black uppercase tracking-widest px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1.5 mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-black" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                    {{ number_format($recipe->rating, 1) }} RATING
                </div>

                @php
                    $rawTitle = $recipe->title;
                    $splitPos = strripos($rawTitle, ' with ');
                    if ($splitPos !== false) {
                        $mainTitle = substr($rawTitle, 0, $splitPos);
                        $subTitle = substr($rawTitle, $splitPos);
                    } else {
                        $mainTitle = $rawTitle;
                        $subTitle = '';
                    }
                @endphp

                <!-- Massive Typography -->
                <h1 class="font-display text-5xl lg:text-6xl font-extrabold tracking-tight text-[#1E1E1E] leading-[1.05] mb-0">
                    {{ $mainTitle }}
                </h1>
                
                @if($subTitle)
                <h2 class="font-display text-5xl lg:text-6xl font-extrabold tracking-tight text-[#086B27] italic leading-[1.05] mt-0 mb-10">
                    {{ trim($subTitle) }}
                </h2>
                @else
                <div class="mb-10"></div>
                @endif

                <!-- Stat Grid -->
                <div class="flex items-center gap-6">
                    <div class="flex flex-col">
                        <span class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-1.5">Prep Time</span>
                        <div class="flex items-center gap-1.5 text-black -mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#086B27]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="font-bold text-lg sm:text-xl leading-none">{{ $recipe->prep_time }}m</span>
                        </div>
                    </div>
                    <div class="flex flex-col border-l border-gray-300 pl-6 border-opacity-60">
                        <span class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-1.5">Cook Time</span>
                        <div class="flex items-center gap-1.5 text-black -mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#086B27]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 14v6m-3-3h6M6 10h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2zm10 0h2a2 2 0 002-2V6a2 2 0 00-2-2h-2a2 2 0 00-2 2v2a2 2 0 002 2zM6 20h2a2 2 0 002-2v-2a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2z" /></svg>
                            <span class="font-bold text-lg sm:text-xl leading-none">{{ $recipe->cooking_time }}m</span>
                        </div>
                    </div>
                    <div class="flex flex-col border-l border-gray-300 pl-6 border-opacity-60">
                        <span class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-1.5">Servings</span>
                        <div class="flex items-center gap-1.5 text-black -mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#086B27]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            <span class="font-bold text-lg sm:text-xl leading-none">4 People</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Image Container -->
            <div class="relative h-[380px] md:h-[460px] lg:h-[520px] w-full">
                <!-- Offset shadow background -->
                <div class="absolute inset-0 bg-[#D9E4D0] rounded-[3rem] translate-y-5 translate-x-5"></div>
                <!-- Actual food image -->
                <img 
                    src="{{ empty($recipe->image) ? asset('images/avocado_buddha_bowl.png') : (str_starts_with($recipe->image, 'http') ? $recipe->image : asset($recipe->image)) }}" 
                    alt="{{ $recipe->title }}" 
                    class="absolute inset-0 w-full h-full object-cover rounded-[3rem] shadow-xl z-10">
                @if($recipe->is_ai_generated)
                <span class="absolute top-6 right-6 z-20 bg-white/90 backdrop-blur text-green-800 text-[10px] font-black uppercase tracking-widest px-4 py-2 rounded-full shadow-lg">
                    AI Recipe
                </span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
        
        <!-- Left Sidebar: Ingredients Widget -->
        <div class="lg:col-span-4 sticky top-10">
            <div class="bg-[#F1F4EE] rounded-[2.5rem] p-8 md:p-10 shadow-sm relative overflow-hidden">
                <!-- Decorative subtle texture or vector could go here -->
                <div class="flex items-center gap-3 mb-8">
                    <h3 class="font-sans text-2xl font-bold text-gray-900">Ingredients</h3>
                    <span class="bg-[#DCE6D5] text-forest-700 text-xs font-bold px-3 py-1 rounded-full">{{ $recipe->ingredients->count() }} items</span>
                </div>
                
                <ul class="space-y-4 mb-10">
                    @foreach($recipe->ingredients as $ingredient)
                    <li class="flex items-start gap-4 group cursor-pointer">
                        <div class="mt-1 flex-shrink-0">
                            <!-- Empty circle that acts like a checkbox -->
                            <div class="w-6 h-6 rounded-full border-2 border-forest-600/40 group-hover:border-forest-600 transition-colors flex items-center justify-center bg-white shadow-sm"></div>
                        </div>
                        <div class="text-gray-700 leading-snug pt-1">
                            <!-- We don't have exact quantities stored per recipe in the pivot right now, so we render the ingredient name prominently -->
                            <span class="font-medium text-gray-900">{{ $ingredient->name }}</span>
                            @if($ingredient->category)
                            <span class="block text-xs text-gray-400 mt-0.5">{{ $ingredient->category }}</span>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ul>
                
                <button class="w-full bg-forest-700 hover:bg-forest-800 text-white font-bold py-4 rounded-full shadow-lg transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" /></svg>
                    Add to Grocery List
                </button>
            </div>
        </div>

        <!-- Right Content: Preparation & Video -->
        <div class="lg:col-span-8">
            <h3 class="font-sans text-3xl font-bold text-gray-900 mb-8 border-b-2 border-gray-100 pb-4 inline-block">Preparation Steps</h3>
            
            @php
                $rawInstructions = trim($recipe->instructions);
                // The AI sometimes returns a single block of text like "1. Do this. 2. Do that."
                // We use regex to inject a distinct newline before each number if one doesn't exist, to properly explode it.
                $rawInstructions = preg_replace('/(?<!\n)(\d+\.)/', "\n$1", $rawInstructions);
                $steps = array_values(array_filter(array_map('trim', explode("\n", $rawInstructions))));
            @endphp

            <!-- Steps List -->
            <div class="space-y-6 mb-16">
                @foreach($steps as $index => $step)
                    @php 
                        // Strip leading numbering from AI text output
                        $cleanStep = preg_replace('/^\d+\.\s*/', '', $step); 
                        
                        // Extract a potential title if the AI formatted it like "Step Name: description" or "Step Name - description"
                        $stepTitle = "Step " . ($index + 1);
                        $stepDesc = $cleanStep;
                        
                        if (preg_match('/^(.*?)(?::|-)(.*)$/', $cleanStep, $matches)) {
                            $stepTitle = trim($matches[1]);
                            $stepDesc = trim($matches[2]);
                        }
                        
                        $isActive = $index === 0; // Highlight the first step dynamically
                    @endphp

                    <div class="flex gap-4 md:gap-6 {{ $isActive ? 'bg-[#F1F4EE] rounded-[2rem] p-6 lg:p-8 -mx-6 lg:-mx-8 shadow-sm border border-sage-100/30' : 'py-2 px-0' }}">
                        
                        <div class="flex-shrink-0 mt-0.5">
                            <!-- Step Number Circle -->
                            <div class="w-9 h-9 lg:w-10 lg:h-10 rounded-full flex items-center justify-center font-bold text-[15px] lg:text-base border border-transparent shadow-sm transition-colors duration-300 {{ $isActive ? 'bg-forest-700 text-white border-forest-800' : 'bg-[#F3F4ED] text-gray-500 shadow-none' }}">
                                {{ $index + 1 }}
                            </div>
                        </div>
                        
                        <div class="pt-1 w-full">
                            <h4 class="font-bold text-lg md:text-xl mb-2 {{ $isActive ? 'text-forest-700' : 'text-gray-600' }}">{{ $stepTitle }}</h4>
                            <p class="{{ $isActive ? 'text-gray-700' : 'text-gray-500' }} leading-relaxed text-[15px] max-w-2xl">{{ $stepDesc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Video Tutorial Block (Matches Mockup) -->
            @if($recipe->youtube_video_id)
            <div class="mt-16">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="font-sans text-3xl font-bold text-gray-900">Video Tutorial</h3>
                    <span class="text-forest-700 text-sm font-bold flex items-center gap-1">Watch in 4K <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" /></svg></span>
                </div>
                
                <div class="relative w-full rounded-[2.5rem] overflow-hidden shadow-2xl bg-gray-900 group" style="aspect-ratio: 16/9;">
                    <iframe 
                        src="https://www.youtube.com/embed/{{ $recipe->youtube_video_id }}?autoplay=0&controls=1&showinfo=0&rel=0" 
                        title="YouTube video player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen
                        class="absolute inset-0 w-full h-full z-10"
                    ></iframe>
                    
                    <!-- Decorative Mockup Overlay items (If we wanted to fake the player UI, but since it's a real youtube iframe, we'll let YouTube handle play buttons natively. But to match the image exactly visually before play:) -->
                    <!-- We actually can't overlay a play button reliably over a live iframe because it blocks clicks to the iframe unless we use pointer-events-none, but YouTube natively provides a play button. I'll omit the fake play button overlay to preserve interactive functionality, but ensure the rounding is beautiful! -->
                </div>
            </div>
            @endif

        </div>
    </div>
</section>
@endsection
