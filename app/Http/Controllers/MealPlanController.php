<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use App\Services\MealPlanAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MealPlanController extends Controller
{
    public function create()
    {
        return view('mealplan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'dietary_focus' => 'nullable|array',
            'diners'        => 'required|integer|min:1|max:12',
            'duration'      => 'required|integer|in:3,5,7',
            'budget'        => 'required|numeric',
            'avoidances'    => 'nullable|array',
            'cuisine'       => 'nullable|string',
        ]);

        $focus = $request->dietary_focus ? implode(', ', $request->dietary_focus) : 'Balanced';

        $mealPlan = Auth::user()->mealPlans()->create([
            'name'          => $focus . ' ' . $request->duration . '-Day Plan',
            'start_date'    => now()->next('Monday'),
            'end_date'      => now()->next('Monday')->addDays($request->duration - 1),
            'dietary_focus' => $focus,
            'diners'        => $request->diners,
            'budget'        => $request->budget,
            'cuisine'       => $request->cuisine ?? 'Global',
        ]);

        // Generate the AI meal plan
        $aiService = new MealPlanAIService();
        $aiMeals = $aiService->generateMealPlan([
            'dietary_focus' => $focus,
            'diners'        => $request->diners,
            'duration'      => $request->duration,
            'budget'        => $request->budget,
            'avoidances'    => $request->avoidances ?? [],
            'cuisine'       => $request->cuisine ?? 'Global',
        ]);

        if ($aiMeals && count($aiMeals) > 0) {
            // Group meals by day
            foreach ($aiMeals as $meal) {
                $mealPlan->days()->create([
                    'day'         => $meal['day'] ?? 'Monday',
                    'meal_type'   => $meal['meal_type'] ?? 'Breakfast',
                    'recipe_id'   => null,
                    // Store AI-generated details as JSON in the notes column
                    'ai_name'     => $meal['name'] ?? '',
                    'ai_desc'     => $meal['description'] ?? '',
                    'ai_prep'     => $meal['prep_time'] ?? 10,
                    'ai_cook'     => $meal['cook_time'] ?? 20,
                    'ai_emoji'    => $meal['emoji'] ?? '🍽️',
                ]);
            }
        } else {
            // Fallback: create placeholder days if AI fails
            $dayNames = array_slice(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 0, $request->duration);
            foreach ($dayNames as $day) {
                foreach (['Breakfast', 'Lunch', 'Dinner'] as $type) {
                    $mealPlan->days()->create([
                        'day'       => $day,
                        'meal_type' => $type,
                        'recipe_id' => null,
                        'ai_name'   => '',
                        'ai_desc'   => 'Could not generate meal. Please try again.',
                        'ai_prep'   => 0,
                        'ai_cook'   => 0,
                        'ai_emoji'  => '🍽️',
                    ]);
                }
            }
        }

        return redirect()->route('mealplan.show', $mealPlan);
    }

    public function show(MealPlan $mealPlan)
    {
        if ($mealPlan->user_id !== Auth::id()) {
            abort(403);
        }

        $mealPlan->load('days.recipe');
        return view('mealplan.show', compact('mealPlan'));
    }
}
