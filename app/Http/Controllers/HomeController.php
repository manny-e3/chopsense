<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get 4 random recipes for the seasonal picks section
        $recipes = Recipe::inRandomOrder()->take(4)->get();
        
        return view('home', compact('recipes'));
    }
}
