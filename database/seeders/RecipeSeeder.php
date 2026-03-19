<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        // Define common ingredients first
        $ingredientsList = [
            'Rice' => 'Grains & Legumes',
            'Beans' => 'Grains & Legumes',
            'Plantain' => 'Fresh Produce',
            'Yam' => 'Fresh Produce',
            'Palm Oil' => 'Oils & Condiments',
            'Vegetable Oil' => 'Oils & Condiments',
            'Maggi' => 'Pantry Staples',
            'Salt' => 'Pantry Staples',
            'Onion' => 'Fresh Produce',
            'Garlic' => 'Fresh Produce',
            'Scotch Bonnet (Ata Rodo)' => 'Fresh Produce',
            'Tomatoes' => 'Fresh Produce',
            'Red Bell Pepper (Tatashe)' => 'Fresh Produce',
            'Beef' => 'Protein',
            'Chicken' => 'Protein',
            'Fish (Titus)' => 'Protein',
            'Crayfish' => 'Pantry Staples',
            'Egusi (Melon Seeds)' => 'Pantry Staples',
            'Spinach (Ugu or Efo)' => 'Fresh Produce',
            'Garri' => 'Grains & Legumes',
        ];

        // Ensure ingredients exist
        $ingModels = [];
        foreach ($ingredientsList as $name => $category) {
            $ingModels[$name] = Ingredient::firstOrCreate(['name' => $name], ['category' => $category]);
        }

        $recipes = [
            [
                'title' => 'Classic Smoky Jollof Rice',
                'description' => 'The legendary West African dish. Rich, spicy, and perfectly cooked tomato rice with that authentic smoky party flavor.',
                'instructions' => "1. Blend tomatoes, onions, tatashe (red bell peppers), and scotch bonnet into a smooth puree.\n2. Heat vegetable oil in a large pot and fry sliced onions until translucent, then stir in tomato paste and fry for 5 minutes.\n3. Pour in the blended pepper mix, add Maggi, salt, and spices. Fry until the oil floats to the top.\n4. Add washed parboiled rice and chicken broth, stirring well. Cover tightly with foil to trap steam.\n5. Cook on very low heat for 30-40 minutes until the rice is tender and the bottom is slightly burnt (for the smoky flavor).",
                'prep_time' => 20,
                'cooking_time' => 60,
                'difficulty' => 'medium',
                'image' => 'images/jollof.jpg',
                'rating' => 5.0,
                'dietary_tags' => 'Staple, High-Carb',
                'ingredients' => ['Rice', 'Tomatoes', 'Red Bell Pepper (Tatashe)', 'Scotch Bonnet (Ata Rodo)', 'Onion', 'Vegetable Oil', 'Maggi', 'Salt']
            ],
            [
                'title' => 'Egusi Soup with Spinach',
                'description' => 'A rich, hearty Nigerian melon seed soup cooked with palm oil, crayfish, and leafy greens. Best served with Pounded Yam or Eba.',
                'instructions' => "1. Blend the Egusi seeds with a little onion and water to form a thick paste.\n2. Heat palm oil in a pot and fry chopped onions. Then add the Egusi paste, frying gently for 10 minutes.\n3. Pour in beef/chicken stock, ground crayfish, and pepper mix. Simmer for 15 minutes.\n4. Add boiled beef or fish, season with Maggi and salt.\n5. Stir in chopped spinach (Efo) or Ugu leaves. Simmer for 3 minutes and remove from heat.",
                'prep_time' => 15,
                'cooking_time' => 35,
                'difficulty' => 'medium',
                'image' => 'images/egusi.jpg',
                'rating' => 4.8,
                'dietary_tags' => 'High-Protein, Traditional',
                'ingredients' => ['Egusi (Melon Seeds)', 'Palm Oil', 'Spinach (Ugu or Efo)', 'Crayfish', 'Beef', 'Maggi', 'Scotch Bonnet (Ata Rodo)']
            ],
            [
                'title' => 'Fried Plantain (Dodo)',
                'description' => 'Sweet, ripe plantains sliced and fried to golden perfection with crispy edges.',
                'instructions' => "1. Peel the ripe plantains and cut them diagonally into oval slices.\n2. Lightly salt the slices if desired.\n3. Heat vegetable oil in a frying pan over medium heat.\n4. Fry the plantain slices on each side until golden brown and caramelized (about 2-3 minutes per side).\n5. Remove and drain excess oil on paper towels. Serve hot.",
                'prep_time' => 5,
                'cooking_time' => 10,
                'difficulty' => 'easy',
                'image' => 'images/plantain.jpg', 
                'rating' => 4.9,
                'dietary_tags' => 'Vegetarian, Side Dish',
                'ingredients' => ['Plantain', 'Vegetable Oil', 'Salt']
            ],
            [
                'title' => 'Ewa Agoyin (Beans & Pepper Sauce)',
                'description' => 'Melt-in-your-mouth extremely soft beans paired with a dark, deeply caramelized and spicy onion-pepper sauce.',
                'instructions' => "1. Pick and wash the beans. Boil them on medium heat until extremely soft and mushy (about 1.5 - 2 hours).\n2. For the sauce, blend dried chiles and lots of onions roughly.\n3. Heat a generous amount of palm oil until it bleaches slightly. Add chopped onions and fry until browned.\n4. Pour in the pepper blend and fry on low heat for 30 minutes until the sauce darkens significantly.\n5. Add crayfish, Maggi, and salt. Serve hot over the mashed beans.",
                'prep_time' => 10,
                'cooking_time' => 120,
                'difficulty' => 'hard',
                'image' => 'images/ewa_agoyin.jpg',
                'rating' => 4.7,
                'dietary_tags' => 'Plant-Based, High-Protein',
                'ingredients' => ['Beans', 'Palm Oil', 'Onion', 'Scotch Bonnet (Ata Rodo)', 'Crayfish', 'Maggi']
            ],
            [
                'title' => 'Boiled Yam & Egg Sauce',
                'description' => 'A classic Nigerian breakfast. Flaky tuber yam boiled soft, served with a spicy scrambled egg and tomato sauce.',
                'instructions' => "1. Peel the yam, cut into thick slices, wash, and boil with salt until fork-tender (about 15-20 mins).\n2. Dice tomatoes, onions, and scotch bonnet peppers.\n3. Heat vegetable oil in a pan, sauté the onions and peppers for 5 minutes.\n4. Whisk eggs in a bowl with a pinch of salt and Maggi.\n5. Pour eggs into the sauce, let it set slightly, then scramble gently. Serve hot with the boiled yam.",
                'prep_time' => 10,
                'cooking_time' => 20,
                'difficulty' => 'easy',
                'image' => 'images/yam_egg.jpg',
                'rating' => 4.6,
                'dietary_tags' => 'Breakfast, High-Protein',
                'ingredients' => ['Yam', 'Tomatoes', 'Onion', 'Scotch Bonnet (Ata Rodo)', 'Vegetable Oil', 'Salt']
            ]
        ];

        foreach ($recipes as $data) {
            $requiredIngredients = $data['ingredients'];
            unset($data['ingredients']);

            $recipe = Recipe::create($data);

            // Attach ingredients
            $idsToAttach = array_map(fn($name) => $ingModels[$name]->id, $requiredIngredients);
            $recipe->ingredients()->sync($idsToAttach);
        }
    }
}
