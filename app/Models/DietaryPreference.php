<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DietaryPreference extends Model
{
    protected $fillable = [
        'user_id',
        'preference',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
