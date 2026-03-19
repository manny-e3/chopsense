<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\PantryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\SavedController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Recipe Routes (Public)
Route::post('/recipes/generate', [RecipeController::class, 'generate'])->name('recipes.generate');
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');

Route::middleware(['auth'])->group(function () {
    // Pantry Routes
    Route::get('/pantry', [PantryController::class, 'index'])->name('pantry.index');
    Route::post('/pantry', [PantryController::class, 'store'])->name('pantry.store');
    Route::delete('/pantry/{pantryItem}', [PantryController::class, 'destroy'])->name('pantry.destroy');

    // Meal Plan Routes
    Route::get('/mealplan/create', [MealPlanController::class, 'create'])->name('mealplan.create');
    Route::post('/mealplan', [MealPlanController::class, 'store'])->name('mealplan.store');
    Route::get('/mealplan/{mealPlan}', [MealPlanController::class, 'show'])->name('mealplan.show');

    // Saved Recipes Routes
    Route::get('/saved', [SavedController::class, 'index'])->name('saved.index');
    Route::delete('/saved/{savedRecipe}', [SavedController::class, 'destroy'])->name('saved.destroy');

    // Profile Routes (Breeze + Custom)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
