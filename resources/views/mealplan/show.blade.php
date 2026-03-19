@extends('layouts.app')
@section('title', 'Verdant Table — Weekly Harvest')

@section('content')
<section class="max-w-7xl mx-auto px-6 lg:px-12 py-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8">
        <div>
            <span class="text-[11px] uppercase tracking-widest font-semibold text-forest-700 mb-2 block">Your Weekly Harvest</span>
            <h1 class="font-display text-4xl md:text-5xl font-bold italic">Week of {{ $mealPlan->start_date->format('M d') }}</h1>
        </div>
        <div class="flex items-center gap-3 mt-4 md:mt-0">
            <button class="border border-gray-200 text-gray-600 text-sm font-medium px-4 py-2 rounded-full hover:bg-white transition">Export Shopping List</button>
            <button class="bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold px-6 py-2.5 rounded-full transition">Start Week</button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Calendar Grid -->
        <div class="lg:col-span-8">
            <!-- Day Tabs -->
            <div class="flex gap-2 mb-6 overflow-x-auto pb-2">
                @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $i => $day)
                <button class="px-5 py-2 rounded-full text-sm font-semibold whitespace-nowrap {{ $i === 0 ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:border-gray-400' }} transition">{{ $day }}</button>
                @endforeach
            </div>

            <!-- Daily Meals -->
            @foreach($mealPlan->days->groupBy('day') as $day => $meals)
            <div class="mb-8">
                <h3 class="text-[11px] font-black text-gray-500 uppercase tracking-widest mb-4 flex items-center gap-2">
                    {{ $day }} <span class="flex-1 h-px bg-gray-200"></span>
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach(['Breakfast', 'Lunch', 'Dinner'] as $type)
                        @php $meal = $meals->where('meal_type', $type)->first(); @endphp
                        @if($meal && ($meal->ai_name || $meal->recipe_id))
                        <div class="bg-white rounded-[2rem] overflow-hidden shadow-sm hover:shadow-md transition-shadow border border-sage-100 flex flex-col h-full group">
                            <!-- Visual Element (Emoji) -->
                            <div class="h-[120px] bg-[#F8F9F3] flex items-center justify-center text-[4rem] group-hover:scale-105 transition-transform duration-500 relative">
                                {{ $meal->ai_emoji ?? '🍽️' }}
                                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent"></div>
                            </div>
                            <div class="p-6 pt-2 flex-1 flex flex-col relative z-10 bg-white">
                                <span class="text-[9px] uppercase tracking-widest font-black text-sage-400 mb-2">{{ $type }}</span>
                                <h4 class="font-display font-extrabold text-gray-900 text-[1.1rem] leading-snug mb-2">{{ $meal->ai_name ?? 'Delicious Meal' }}</h4>
                                <p class="text-[13px] text-gray-500 line-clamp-2 leading-relaxed mb-5 flex-1">{{ $meal->ai_desc ?? 'A carefully curated dish to meet your dietary goals.' }}</p>
                                
                                <div class="flex items-center gap-4 text-[11px] font-bold mt-auto border-t border-gray-100 pt-4">
                                    <div class="flex items-center gap-1.5 text-forest-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        {{ ($meal->ai_prep ?? 10) + ($meal->ai_cook ?? 20) }}m
                                    </div>
                                    <button class="ml-auto text-forest-700 hover:text-forest-800 transition flex items-center gap-1 uppercase tracking-widest font-black text-[9px]">
                                        Swap <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="bg-[#F8F9F3] rounded-[2rem] p-6 flex flex-col items-center justify-center border-2 border-dashed border-[#D9E4D0] min-h-[220px]">
                            <span class="text-[9px] uppercase tracking-widest font-black text-sage-400 mb-2">{{ $type }}</span>
                            <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm text-forest-700 font-bold mb-3 cursor-pointer hover:scale-110 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                            </div>
                            <span class="text-xs font-bold font-display text-gray-500">Plan Meal</span>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Plan Overview -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 mb-6">
                <h3 class="font-display font-extrabold text-[1.4rem] mb-6">Plan Overview</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                        <span class="text-xs font-black uppercase tracking-widest text-gray-400">Total Meals</span>
                        <span class="font-bold text-lg text-forest-700">{{ $mealPlan->days->whereNotNull('ai_name')->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                        <span class="text-xs font-black uppercase tracking-widest text-gray-400">Dietary Profile</span>
                        <span class="font-bold text-sm text-gray-900 bg-sage-100 px-3 py-1 rounded-full">{{ $mealPlan->dietary_focus }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black uppercase tracking-widest text-gray-400">Diners</span>
                        <span class="font-bold text-lg text-gray-900">{{ $mealPlan->diners }} People</span>
                    </div>
                </div>
            </div>

            <!-- Daily Averages -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 mb-6">
                <h3 class="text-[11px] font-black uppercase tracking-widest text-gray-500 mb-6">Daily Target Average</h3>
                <div class="grid grid-cols-3 gap-3 text-center">
                    <div>
                        <span class="text-2xl font-display font-extrabold text-forest-700 block">{{ $mealPlan->target_nutrition['calories'] }}</span>
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-1">Calories</p>
                    </div>
                    <div>
                        <span class="text-2xl font-display font-extrabold text-forest-700 block">{{ $mealPlan->target_nutrition['protein'] }}</span>
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-1">Protein</p>
                    </div>
                    <div>
                        <span class="text-2xl font-display font-extrabold text-forest-700 block">{{ $mealPlan->target_nutrition['fiber'] }}</span>
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-1">Fiber</p>
                    </div>
                </div>
            </div>

            <!-- Chef's Tip -->
            <div class="bg-sage-100 rounded-2xl p-5">
                <span class="text-[10px] uppercase tracking-wider font-bold text-forest-700">Chef's Tip</span>
                <p class="text-sm text-gray-700 mt-2 leading-relaxed">Prep Sunday evening: wash greens, roast root vegetables, and portion grains to save 2 hours during the week.</p>
            </div>
        </div>
    </div>
</section>
@endsection
