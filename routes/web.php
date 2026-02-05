<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RecipeController;

// Route::get('/home', function () {
//     return view('auth.welcome');
// });

// Auth & Home
 Route::get('/login', [App\Http\Controllers\AuthController::class, 'ShowLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register.post');
    Route::get('/register', [App\Http\Controllers\AuthController::class, 'ShowRegisterForm'])->name('register');
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
    Route::get('/home', [App\Http\Controllers\AuthController::class, 'index'])->name('auth.welcome');

// Recipe
Route::get('/recipe', [App\Http\Controllers\RecipeController::class, 'index'])->name('recipes.index')->middleware('auth');
Route::get('/recipe/create', [App\Http\Controllers\RecipeController::class, 'create'])->name('recipes.create')->middleware('auth');
Route::post('/recipe', [App\Http\Controllers\RecipeController::class, 'store'])->name('recipes.store')->middleware('auth');
Route::get('/recipe/{recipe}', [App\Http\Controllers\RecipeController::class, 'show'])->name('recipes.show')->middleware('auth');
Route::get('/recipe/edit/{recipe}', [App\Http\Controllers\RecipeController::class, 'edit'])->name('recipes.edit')->middleware('auth');
Route::put('/recipe/{recipe}', [App\Http\Controllers\RecipeController::class, 'update'])->name('recipes.update')->middleware('auth');
Route::delete('/recipe/{recipe}', [App\Http\Controllers\RecipeController::class, 'destroy'])->name('recipes.destroy')->middleware('auth');
// Route::resource('recipe', TestingController::class)->middleware('auth');

// Category
Route::get('/categories', [App\Http\Controllers\RecipeController::class, 'index'])->name('categories.index')->middleware('auth');
Route::get('/categories/create', [App\Http\Controllers\CategoryController::class, 'create'])->name('categories.create')->middleware('auth');
Route::post('/categories', [App\Http\Controllers\CategoryController::class, 'store'])->name('categories.store')->middleware('auth');
Route::get('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'show'])->name('categories.show')->middleware('auth');
Route::get('/categoris/edit/{category}', [App\Http\Controllers\CategoryController::class, 'edit'])->name('categories.edit')->middleware('auth');
Route::put('/categoris/{category}', [App\Http\Controllers\CategoryController::class, 'update'])->name('categories.update')->middleware('auth');
Route::delete('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'destroy'])->name('categories.destroy')->middleware('auth');