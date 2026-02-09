<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:1000',    
        ]);

        $validated['recipe_id'] = $recipe->id;
        $validated['user_id'] = Auth::id(); 

        Comment::create($validated);

        return redirect()->route('recipes.show', $recipe->slug)
            ->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function destroy(Comment $comment)
    {
        $recipe = $comment->recipe;
        
        if (Auth::id() === $comment->user_id) {
            $comment->delete();
        }

        return redirect()->route('recipes.show', $recipe->slug)
            ->with('success', 'Komentar berhasil dihapus!');
    }
}
