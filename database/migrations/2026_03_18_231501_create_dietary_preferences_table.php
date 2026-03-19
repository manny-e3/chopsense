<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dietary_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('preference'); // e.g., 'Vegan', 'Gluten-Free'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dietary_preferences');
    }
};
