<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $latestRecipes = recipe::all();
        $recipes = \App\Models\Recipe::latest()->paginate(9);
        $categories = \App\Models\Category::all();
        return view('recipes.index', compact('categories'), compact('recipes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('recipes.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'=> 'required|string',
            // 'user_id' => 'required|exists:users,id',
            'category_id'=> 'required|exists:categories,id',
            'ingredients'=> 'required',
            'method' => 'required',
            'tips' => 'required',
            'thumbnail' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        Recipe::create([
            'user_id' => Auth::id(),
            'title' => $request -> title,
            'method' => $request -> method,
            'slug' => Str::slug($request->title),
            'category_id' => $request -> category_id,
            'ingredients' => $request -> ingredients,
            'tips' => $request -> tips
        ]);


        // // slug otomatis
        // $validated['slug'] = Str::slug($request->title);

        // $validated['user_id'] = auth()->id();

        // if ($request->hasFile('thumbnail')) {
        // $validated['thumbnail'] = $request->file('thumbnail')->store('recipes', 'public');

        return redirect()->route('recipes.index')->with('success', 'Resep berhasil dibuat!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe)
    {
        //
    }
}
