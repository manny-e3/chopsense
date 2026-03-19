@extends('layouts.app')
@section('title', 'Verdant Table — Meal Plan Builder')

@section('content')
<section class="max-w-3xl mx-auto px-6 lg:px-12 py-10">
    <div class="text-center mb-10">
        <span class="text-[11px] uppercase tracking-widest font-semibold text-forest-700 mb-2 block">Step-By-Step Builder</span>
        <h1 class="font-display text-4xl md:text-5xl font-bold">Build Your Meal Plan</h1>
        <p class="text-gray-500 mt-2">Customize your weekly menu around your lifestyle and preferences.</p>
    </div>

    <form action="{{ route('mealplan.store') }}" method="POST" class="space-y-10">
        @csrf

        <!-- Step 1: Dietary Focus -->
        <div>
            <h2 class="font-display text-xl font-bold mb-1">Dietary Focus</h2>
            <p class="text-sm text-gray-500 mb-4">Choose one or more dietary frameworks.</p>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach(['Plant-Based', 'Mediterranean', 'High-Protein', 'Paleo', 'Keto', 'Balanced'] as $diet)
                <label class="cursor-pointer">
                    <input type="checkbox" name="dietary_focus[]" value="{{ $diet }}" class="peer hidden">
                    <div class="border-2 border-gray-200 rounded-2xl p-4 text-center font-medium text-sm text-gray-600 peer-checked:border-forest-700 peer-checked:bg-forest-700 peer-checked:text-white transition hover:border-gray-400">
                        {{ $diet }}
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- Step 2: Diners -->
        <div>
            <h2 class="font-display text-xl font-bold mb-1">Number of Diners</h2>
            <p class="text-sm text-gray-500 mb-4">How many people will you be cooking for?</p>
            <div class="flex items-center gap-6">
                <button type="button" onclick="updateDiners(-1)" class="w-12 h-12 rounded-full border-2 border-gray-200 text-gray-500 text-xl flex items-center justify-center hover:border-forest-700 transition">−</button>
                <span id="diner-count" class="text-4xl font-display font-bold text-forest-700">2</span>
                <input type="hidden" name="diners" id="diners-input" value="2">
                <button type="button" onclick="updateDiners(1)" class="w-12 h-12 rounded-full border-2 border-gray-200 text-gray-500 text-xl flex items-center justify-center hover:border-forest-700 transition">+</button>
            </div>
        </div>

        <!-- Step 3: Duration -->
        <div>
            <h2 class="font-display text-xl font-bold mb-1">Plan Duration</h2>
            <div class="flex gap-3 mt-3">
                @foreach(['3 Days', '5 Days', '7 Days'] as $i => $dur)
                <label class="cursor-pointer">
                    <input type="radio" name="duration" value="{{ [3,5,7][$i] }}" class="peer hidden" {{ $i === 2 ? 'checked' : '' }}>
                    <div class="border-2 border-gray-200 rounded-full px-6 py-2.5 text-sm font-medium text-gray-600 peer-checked:border-forest-700 peer-checked:bg-forest-700 peer-checked:text-white transition">{{ $dur }}</div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- Step 4: Budget -->
        <div>
            <h2 class="font-display text-xl font-bold mb-1">Weekly Budget</h2>
            <p class="text-sm text-gray-500 mb-4">Approximate grocery budget for this plan.</p>
            <div class="flex items-center gap-4">
                <input type="range" name="budget" min="30" max="200" value="85" id="budget-slider" class="flex-1 h-1 bg-sage-200 rounded-full appearance-none [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-forest-700 [&::-webkit-slider-thumb]:border-2 [&::-webkit-slider-thumb]:border-white [&::-webkit-slider-thumb]:shadow">
                <span id="budget-value" class="text-lg font-bold text-forest-700 min-w-[4rem] text-right">$85</span>
            </div>
        </div>

        <!-- Step 5: Avoidances -->
        <div>
            <h2 class="font-display text-xl font-bold mb-1">Avoidances</h2>
            <p class="text-sm text-gray-500 mb-4">Any ingredients or allergens to avoid?</p>
            <div class="flex flex-wrap gap-2">
                @foreach(['Gluten', 'Dairy', 'Nuts', 'Soy', 'Shellfish', 'Eggs'] as $avoid)
                <label class="cursor-pointer">
                    <input type="checkbox" name="avoidances[]" value="{{ $avoid }}" class="peer hidden">
                    <div class="border border-gray-200 rounded-full px-4 py-2 text-sm font-medium text-gray-500 peer-checked:border-red-400 peer-checked:bg-red-50 peer-checked:text-red-600 transition hover:border-gray-400">{{ $avoid }}</div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- Step 6: Regional Cuisine -->
        <div>
            <h2 class="font-display text-xl font-bold mb-1">Regional Cuisine</h2>
            <p class="text-sm text-gray-500 mb-4">Would you uniquely prefer dishes from a specific region?</p>
            <div class="flex gap-3 flex-wrap mt-3">
                @foreach(['Global (Any)', 'Nigerian', 'Ghanaian', 'American (USA)', 'Asian', 'Latin American'] as $i => $region)
                <label class="cursor-pointer">
                    <input type="radio" name="cuisine" value="{{ $region }}" class="peer hidden" {{ $i === 0 ? 'checked' : '' }}>
                    <div class="border-2 border-gray-200 rounded-full px-5 py-2 text-sm font-medium text-gray-600 peer-checked:border-forest-700 peer-checked:bg-forest-700 peer-checked:text-white transition">{{ $region }}</div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- Generate -->
        <button type="submit" class="w-full bg-forest-700 hover:bg-forest-800 text-white font-semibold text-base py-4 rounded-xl transition shadow-lg flex items-center justify-center gap-2">
            Generate My Meal Plan
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </button>
    </form>
</section>
@endsection

@push('scripts')
<script>
    function updateDiners(delta) {
        const el = document.getElementById('diner-count');
        const input = document.getElementById('diners-input');
        let val = parseInt(el.textContent) + delta;
        if (val < 1) val = 1;
        if (val > 12) val = 12;
        el.textContent = val;
        input.value = val;
    }
    document.getElementById('budget-slider')?.addEventListener('input', function() {
        document.getElementById('budget-value').textContent = '$' + this.value;
    });
</script>
@endpush
