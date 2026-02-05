<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    public $timestamps = false;
    protected $fillable = ['id', 'user_id', 'title', 'category_id', 'ingredients', 'method', 'tips', 'created_at', 'updated_at'];
}
