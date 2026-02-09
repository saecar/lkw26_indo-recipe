<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{

    public function index()
    {
        $recipes = Recipe::with(['category', 'user'])
            ->latest()
            ->paginate(9);
        
        $categories = Category::all();
        
        return view('recipes.index', compact('recipes', 'categories'));
    }

 
    public function create()
    {
        $categories = Category::all();
        return view('recipes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        
      $request->validate([
            'title'=>'required',
            'category_id' => 'required',
            'ingredients' => 'required',
            'method' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg|max:2048'
            
        ]);
        $path = null;
       if ($request->hasFile('thumbnail')) {
            // $path = $request->file('thumbnail')->store('thumbnails', 'public');
           
            $path=Storage::put('thumbnails', $request->file('thumbnail'));
          

       }   

       $slug = Str::slug($request->title);

        Recipe::create([
        'title' => $request->title,
        'slug' => $slug,
        'category_id' => $request->category_id,
        'user_id' => Auth::id(), 
        'ingredients' => $request->ingredients,
        'method' => $request->method,
        'tips' => $request->tips,
        'thumbnail' => $path
    ]);

    return redirect()->route('recipes.index')->with('success', 'Resep berhasil ditambahkan :D');
    }
    


    public function show($slug)
    {
        
        // $recipe->load(['category', 'user', 'comments.user']);
        $recipe = Recipe::where('slug', $slug)->firstOrFail();
        
        return view('recipes.show', compact('recipe'));
    }

 
    public function edit($slug)
    {
        $recipe = Recipe::where('slug', $slug)->firstOrFail();
        $categories = Category::all();
        return view('recipes.edit', compact('recipe', 'categories'));
    }

    public function update(Request $request, $slug)
    {
    // 1. Cari data resepnya dulu
    $recipe = Recipe::where('slug', $slug)->firstOrFail();

    // 2. Validasi input
    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'ingredients' => 'required|string',
        'method'      => 'required|string',
        'tips'        => 'nullable|string',
        'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // 3. Update Slug otomatis jika judul berubah
    $validated['slug'] = Str::slug($request->title);

    // 4. Handle Update Thumbnail (Hapus yang lama jika ada yang baru)
    if ($request->hasFile('thumbnail')) {
        if ($recipe->thumbnail) {
            Storage::disk('public')->delete($recipe->thumbnail);
        }
        $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
    }

    // 5. Simpan perubahan
    $recipe->update($validated);

    // 6. Redirect ke slug yang BARU
    return redirect()->route('recipes.show', $recipe->slug)
        ->with('success', 'Resep berhasil diperbarui!');
    }


    public function destroy($slug)
    {
        $recipe = Recipe::where('slug', $slug)->firstOrFail();
        $recipe->delete();

        // Hapus thumbnail
        if ($recipe->thumbnail) {
            Storage::disk('public')->delete($recipe->thumbnail);
        }

       

        return redirect()->route('recipes.index')
            ->with('success', 'Resep berhasil dihapus!');
    }
}
