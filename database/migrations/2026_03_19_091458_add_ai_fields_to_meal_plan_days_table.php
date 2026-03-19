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
        Schema::table('meal_plan_days', function (Blueprint $table) {
            $table->string('ai_name')->nullable()->after('recipe_id');
            $table->text('ai_desc')->nullable()->after('ai_name');
            $table->integer('ai_prep')->default(0)->after('ai_desc');
            $table->integer('ai_cook')->default(0)->after('ai_prep');
            $table->string('ai_emoji', 10)->default('🍽️')->after('ai_cook');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meal_plan_days', function (Blueprint $table) {
            $table->dropColumn(['ai_name', 'ai_desc', 'ai_prep', 'ai_cook', 'ai_emoji']);
        });
    }
};
