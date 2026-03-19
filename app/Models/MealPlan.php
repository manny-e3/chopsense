<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MealPlan extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'start_date',
        'end_date',
        'dietary_focus',
        'diners',
        'budget',
        'cuisine',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function days(): HasMany
    {
        return $this->hasMany(MealPlanDay::class);
    }

    /**
     * Dynamically estimate the daily target macros based on the user's selected dietary focus.
     */
    public function getTargetNutritionAttribute(): array
    {
        $focus = strtolower($this->dietary_focus ?? '');

        // Default Balanced Targets
        $cals = 2000;
        $protein = 75;
        $fiber = 28;

        if (str_contains($focus, 'high protein')) {
            $cals = 2200;
            $protein = 150;
            $fiber = 30;
        } elseif (str_contains($focus, 'low carb') || str_contains($focus, 'keto')) {
            $cals = 1800;
            $protein = 120;
            $fiber = 25;
        } elseif (str_contains($focus, 'weight loss')) {
            $cals = 1500;
            $protein = 100;
            $fiber = 35;
        } elseif (str_contains($focus, 'vegan') || str_contains($focus, 'vegetarian')) {
            $cals = 1900;
            $protein = 65;
            $fiber = 45;
        }

        return [
            'calories' => number_format($cals),
            'protein'  => $protein . 'g',
            'fiber'    => $fiber . 'g'
        ];
    }
}
