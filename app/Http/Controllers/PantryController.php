<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\PantryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PantryController extends Controller
{
    public function index()
    {
        $pantryItems = Auth::user()
            ->pantryItems()
            ->with('ingredient')
            ->get()
            ->sortBy(function($item) {
                return $item->ingredient->name;
            });
            
        return view('pantry.index', compact('pantryItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:50',
        ]);

        $category = $request->category === 'Category' ? 'Other' : $request->category;

        // Find or create the central ingredient
        $ingredient = Ingredient::firstOrCreate(
            ['name' => ucwords(strtolower(trim($request->name)))],
            ['category' => $category]
        );

        // Check if user already has it in pantry
        $exists = Auth::user()->pantryItems()->where('ingredient_id', $ingredient->id)->exists();
        
        if ($exists) {
            return back()->with('error', 'Item already exists in your pantry!');
        }

        Auth::user()->pantryItems()->create([
            'ingredient_id' => $ingredient->id,
            'quantity' => $request->quantity,
            'purchased_at' => now(),
            'expires_at' => now()->addDays(rand(2, 14)), // dummy expiration
        ]);

        return back()->with('success', 'Item added to pantry!');
    }

    public function destroy(PantryItem $pantryItem)
    {
        if ($pantryItem->user_id !== Auth::id()) {
            abort(403);
        }

        $pantryItem->delete();
        return back()->with('success', 'Item removed.');
    }
}
