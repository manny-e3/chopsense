<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealPlanDay extends Model
{
    protected $fillable = [
        'meal_plan_id',
        'day',
        'meal_type',
        'recipe_id',
        'ai_name',
        'ai_desc',
        'ai_prep',
        'ai_cook',
        'ai_emoji',
    ];

    public function mealPlan(): BelongsTo
    {
        return $this->belongsTo(MealPlan::class);
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }
}
