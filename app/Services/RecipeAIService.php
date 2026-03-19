<?php

namespace App\Services;

use App\Models\Ingredient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecipeAIService
{
    private string $apiKey;
    private string $endpoint;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', '');
        $this->endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';
    }

    /**
     * Generate recipe suggestions based on a list of ingredients.
     */
    public function generateRecipesFromIngredients(array $availableIngredients): array
    {
        if (empty($this->apiKey)) {
            Log::warning('Gemini API key is not configured.');
            return [];
        }

        $ingredientString = implode(', ', $availableIngredients);

        $prompt = "You are a creative professional chef specializing in Nigerian fusion cuisine. I have the following ingredients: {$ingredientString}. 
        Please suggest 3 different delicious recipes I can make. 
        
        CRITICAL RULE FOR VARIETY: If I provide multiple distinct main ingredients (like 'Rice, Beans'), your 3 suggestions MUST showcase variety:
        - Recipe 1 MUST masterfully mix those core ingredients together into one unified dish (e.g. Jollof Rice & Beans).
        - Recipe 2 MUST focus heavily on preparing one of the ingredients in a unique way.
        - Recipe 3 MUST focus heavily on another ingredient or be a completely different style of preparation.
        
        Prioritize Nigerian flavor profiles, but if the ingredients strictly point to classic international dishes (like cheesesteaks, pizzas, or pastas), you MUST create those international dishes perfectly.
        Return the response strictly as a JSON array of objects, with NO markdown formatting, NO backticks, and NO wrapping text. 
        Each object must have the exact following keys:
        - title (string, name of the dish)
        - description (string)
        - instructions (string, numbered list separated by \n)
        - cooking_time (integer, time in minutes)
        - prep_time (integer, time in minutes)
        - difficulty (string: 'easy', 'medium', or 'hard')
        - dietary_tags (string, comma separated)
        - ingredients (array of strings, just the strict ingredient names used from the available ingredients plus a few basic pantry staples if absolutely necessary. E.g. ['Palm Oil', 'Maggi', 'Scotch Bonnet', 'Salt'])";

        try {
            $response = Http::post($this->endpoint . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                ]
            ]);

            if ($response->successful()) {
                $content = $response->json('candidates.0.content.parts.0.text', '');
                
                // Clean up possible markdown fences just in case Gemini returns them
                $content = trim(str_replace(['```json', '```'], '', $content));

                $recipes = json_decode($content, true);
                
                return is_array($recipes) ? $recipes : [];
            } else {
                Log::error('Gemini API Error: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Error generating recipes: ' . $e->getMessage());
        }

        return [];
    }
}
