<?php

namespace App\Http\Controllers;

use App\Models\SavedRecipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavedController extends Controller
{
    public function index(Request $request)
    {
        $savedRecipes = Auth::user()
            ->savedRecipes()
            ->with('recipe')
            ->paginate(12);

        return view('saved.index', compact('savedRecipes'));
    }

    public function destroy(SavedRecipe $savedRecipe)
    {
        if ($savedRecipe->user_id !== Auth::id()) {
            abort(403);
        }

        $savedRecipe->delete();
        return back()->with('success', 'Recipe removed from saved collection.');
    }
}
