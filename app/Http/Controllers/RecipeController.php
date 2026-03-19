<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Services\RecipeAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        // Base Query
        $query = Recipe::with('ingredients');

        // Simple filtering
        if ($request->has('prep_time')) {
            $query->where('prep_time', '<=', $request->prep_time);
        }
        if ($request->has('dietary')) {
            $query->where('dietary_tags', 'LIKE', '%' . $request->dietary . '%');
        }

        // If specific IDs are requested (e.g. from just-generated AI recipes)
        if ($request->has('ids')) {
            $ids = explode(',', $request->ids);
            // Filter invalid IDs
            $ids = array_filter($ids, 'is_numeric');
            if(!empty($ids)) {
                $query->whereIn('id', $ids);
            }
        }

        $recipes = $query->latest()->paginate(9);

        // Calculate Match % for each recipe relative to the user's pantry
        if (Auth::check()) {
            $userIngredientIds = Auth::user()->pantryItems()->pluck('ingredient_id')->toArray();

            $recipes->getCollection()->transform(function ($recipe) use ($userIngredientIds) {
                $requiredIds = $recipe->ingredients->pluck('id')->toArray();
                
                if (empty($requiredIds)) {
                    $recipe->match_percent = 0;
                    return $recipe;
                }

                $matches = array_intersect($requiredIds, $userIngredientIds);
                $percent = (count($matches) / count($requiredIds)) * 100;
                
                $recipe->match_percent = round($percent);
                return $recipe;
            });
        }

        return view('recipes.index', compact('recipes'));
    }

    public function show(Recipe $recipe)
    {
        $recipe->load('ingredients');
        return view('recipes.show', compact('recipe'));
    }

    /**
     * AI Recipe Generator Endpoint
     */
    public function generate(Request $request, RecipeAIService $aiService)
    {
        $ingredientsToUse = [];

        // 1. Manual ingredients from request (e.g. from the home page submit)
        if ($request->has('ingredients') && !empty(trim($request->ingredients))) {
            $manualIngredients = array_map('trim', explode(',', $request->ingredients));
            $ingredientsToUse = array_merge($ingredientsToUse, $manualIngredients);
        }

        // 2. Pantry items (if authenticated)
        if (Auth::check()) {
            $pantryIngredientNames = Auth::user()->pantryItems()
                ->with('ingredient')
                ->get()
                ->pluck('ingredient.name')
                ->toArray();
            $ingredientsToUse = array_merge($ingredientsToUse, $pantryIngredientNames);
        }

        $ingredientsToUse = array_unique(array_filter($ingredientsToUse));

        // If no ingredients provided manually or in pantry
        if (empty($ingredientsToUse)) {
            return response()->json(['error' => 'Please provide some ingredients or add items to your pantry!'], 400);
        }

        // Call Gemini
        $generatedData = $aiService->generateRecipesFromIngredients($ingredientsToUse);

        if (empty($generatedData)) {
            return response()->json(['error' => 'AI could not generate recipes at this time.'], 500);
        }

        $newRecipes = [];

        // Save generated recipes to database
        foreach ($generatedData as $data) {
            // Get REAL YouTube video ID
            $youtubeId = null;
            if (isset($data['title'])) {
                $youtubeService = app(\App\Services\YoutubeService::class);
                // We append " recipe" to guarantee cooking tutorials
                $youtubeId = $youtubeService->searchVideoId($data['title'] . ' recipe');
            }

            // Build an AI image generation URL
            $urlTitle = urlencode(($data['title'] ?? 'Delicious Meal') . ' beautiful food photography high resolution');
            $pollinationsUrl = 'https://image.pollinations.ai/prompt/' . $urlTitle . '?width=800&height=600&nologo=true';

            $recipe = Recipe::create([
                'title' => $data['title'] ?? 'Generated Recipe',
                'description' => $data['description'] ?? '',
                'instructions' => isset($data['instructions']) ? (is_array($data['instructions']) ? implode("\n", $data['instructions']) : $data['instructions']) : '',
                'cooking_time' => $data['cooking_time'] ?? 0,
                'prep_time' => $data['prep_time'] ?? 10,
                'difficulty' => strtolower($data['difficulty'] ?? 'medium'),
                'dietary_tags' => isset($data['dietary_tags']) ? (is_array($data['dietary_tags']) ? implode(", ", $data['dietary_tags']) : $data['dietary_tags']) : '',
                'image' => $pollinationsUrl,
                'youtube_video_id' => $youtubeId,
                'is_ai_generated' => true,
                'rating' => 5.0,
            ]);

            // Sync generated ingredients
            if (!empty($data['ingredients']) && is_array($data['ingredients'])) {
                $ingredientIds = [];
                foreach ($data['ingredients'] as $ingName) {
                    $ingModel = Ingredient::firstOrCreate(
                        ['name' => ucwords(strtolower(trim($ingName)))],
                        ['category' => 'Other']
                    );
                    $ingredientIds[] = $ingModel->id;
                }
                $recipe->ingredients()->sync($ingredientIds);
            }

            $recipe->load('ingredients');
            
            // Calculate 100% match since it just generated it from our pantry
            $recipe->match_percent = 100;

            $newRecipes[] = $recipe;
        }

        $newRecipeIds = collect($newRecipes)->pluck('id')->toArray();
        $redirectUrl = route('recipes.index', ['ids' => implode(',', $newRecipeIds)]);

        return response()->json(['recipes' => $newRecipes, 'redirect_url' => $redirectUrl], 200);
    }
}
