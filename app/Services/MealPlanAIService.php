<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MealPlanAIService
{
    private string $apiKey;
    private string $endpoint;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', '');
        $this->endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';
    }

    /**
     * Generate a full meal plan via Gemini AI.
     *
     * @param array $params  dietary_focus, diners, duration, budget, avoidances
     * @return array|null    Structured array of days with breakfast/lunch/dinner
     */
    public function generateMealPlan(array $params): ?array
    {
        if (empty($this->apiKey)) {
            Log::warning('Gemini API key is not configured for MealPlanAIService.');
            return null;
        }

        $focus     = $params['dietary_focus'] ?? 'Balanced';
        $cuisine   = $params['cuisine'] ?? 'Global';
        $diners    = $params['diners'] ?? 2;
        $duration  = $params['duration'] ?? 7;
        $budget    = $params['budget'] ?? 85;
        $avoidances = !empty($params['avoidances']) ? implode(', ', $params['avoidances']) : 'None';

        $dayLabels = array_slice(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 0, $duration);
        $dayList   = implode(', ', $dayLabels);

        $prompt = "You are a professional meal planner and chef. Generate a {$duration}-day meal plan with the following requirements:
- Regional Cuisine Preference: {$cuisine} (Ensure dishes heavily feature traditional flavors and dishes from this region where possible)
- Dietary Focus: {$focus}
- Number of Diners: {$diners}
- Weekly Budget: \${$budget}
- Ingredients/Allergens to Avoid: {$avoidances}
- Days: {$dayList}

For each day, provide Breakfast, Lunch, and Dinner.

Return ONLY a valid JSON array (no markdown, no backticks, no extra text). Each object in the array must represent one meal and have exactly these keys:
- day (string, e.g. \"Monday\")
- meal_type (string: \"Breakfast\", \"Lunch\", or \"Dinner\")
- name (string, dish name)
- description (string, 1-2 sentence description of the dish)
- prep_time (integer, minutes)
- cook_time (integer, minutes)
- emoji (string, a single food emoji that best represents the dish)

Generate exactly {$duration} days × 3 meals = " . ($duration * 3) . " objects total.";

        try {
            $response = Http::timeout(60)->post($this->endpoint . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.8,
                ]
            ]);

            if ($response->successful()) {
                $content = $response->json('candidates.0.content.parts.0.text', '');
                $content = trim(str_replace(['```json', '```'], '', $content));

                $meals = json_decode($content, true);

                if (is_array($meals)) {
                    return $meals;
                }

                Log::error('MealPlanAI: Could not decode JSON: ' . $content);
            } else {
                Log::error('MealPlanAI Gemini Error: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('MealPlanAI Exception: ' . $e->getMessage());
        }

        return null;
    }
}
