<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    protected $fillable = [
        'title',
        'description',
        'instructions',
        'cooking_time',
        'prep_time',
        'difficulty',
        'image',
        'rating',
        'dietary_tags',
        'youtube_video_id',
        'is_ai_generated',
    ];

    public function savedBy(): HasMany
    {
        return $this->hasMany(SavedRecipe::class);
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'recipe_ingredient');
    }
}
