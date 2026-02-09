<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'user_id', 
        'title', 
        'slug',
        'category_id', 
        'ingredients', 
        'method', 
        'tips',
        'thumbnail',
        'created_at', 
        'updated_at'
    ];

    /**
     * Relasi Recipe dimiliki oleh Category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi Recipe dimiliki oleh User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi Recipe memiliki banyak Comment
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
