<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Chioma Adebayo',
            'email' => 'chioma@example.com',
            'password' => Hash::make('password'),
            'location' => 'Lagos, NG',
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // Demo Dietary Preferences
        $user->dietaryPreferences()->createMany([
            ['preference' => 'Spicy Food Lover'],
            ['preference' => 'Traditional'],
        ]);

        // Helper to grab or create ingredient ID
        $getIngredientId = function($name, $category = 'Other') {
            return Ingredient::firstOrCreate(['name' => $name], ['category' => $category])->id;
        };

        // Demo Pantry Items (Nigerian Staples)
        $user->pantryItems()->createMany([
            ['ingredient_id' => $getIngredientId('Rice', 'Grains & Legumes'), 'quantity' => '10 kg bag', 'expires_at' => now()->addMonths(12)],
            ['ingredient_id' => $getIngredientId('Beans', 'Grains & Legumes'), 'quantity' => '5 kg (Oloyin)', 'expires_at' => now()->addMonths(12)],
            ['ingredient_id' => $getIngredientId('Garri', 'Grains & Legumes'), 'quantity' => '1 Paint rubber', 'expires_at' => now()->addMonths(6)],
            ['ingredient_id' => $getIngredientId('Palm Oil', 'Oils & Condiments'), 'quantity' => '2 Liters', 'expires_at' => now()->addMonths(12)],
            ['ingredient_id' => $getIngredientId('Vegetable Oil', 'Oils & Condiments'), 'quantity' => '3 Liters', 'expires_at' => now()->addMonths(6)],
            ['ingredient_id' => $getIngredientId('Maggi', 'Pantry Staples'), 'quantity' => '2 Packs', 'expires_at' => now()->addMonths(24)],
            ['ingredient_id' => $getIngredientId('Crayfish', 'Pantry Staples'), 'quantity' => '1 big nylon', 'expires_at' => now()->addMonths(6)],
            ['ingredient_id' => $getIngredientId('Plantain', 'Fresh Produce'), 'quantity' => '1 Bunch (Ripe)', 'expires_at' => now()->addDays(5)],
            ['ingredient_id' => $getIngredientId('Onion', 'Fresh Produce'), 'quantity' => 'Basket', 'expires_at' => now()->addDays(14)],
            ['ingredient_id' => $getIngredientId('Scotch Bonnet (Ata Rodo)', 'Fresh Produce'), 'quantity' => 'Medium bowl', 'expires_at' => now()->addDays(7)],
        ]);

        // Demo Saved Recipes (attach existing recipes)
        $recipeIds = \App\Models\Recipe::pluck('id')->toArray();
        if (!empty($recipeIds)) {
            $saves = array_rand(array_flip($recipeIds), min(4, count($recipeIds)));
            foreach ((array)$saves as $id) {
                $user->savedRecipes()->create(['recipe_id' => $id]);
            }
        }
    }
}
