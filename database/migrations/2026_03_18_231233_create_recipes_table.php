<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('instructions')->nullable();
            $table->integer('cooking_time')->nullable(); // in minutes
            $table->integer('prep_time')->nullable(); // in minutes
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            $table->string('image')->nullable();
            $table->float('rating', 3, 1)->default(0);
            $table->string('dietary_tags')->nullable(); // comma separated
            
            $table->string('youtube_video_id')->nullable();
            
            // For MVP Phase 1 AI generated recipes cache
            $table->boolean('is_ai_generated')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
