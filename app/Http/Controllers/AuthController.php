<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' =>'required|string|max:200',
            'password' => 'required|string|min:8|confirmed',
            'email' => 'required|unique:users,email|email|max:100'
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($request->password)

        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat :D'); 
    }
    public function login(Request $request)
    {
            $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8'
        ]);

        if (Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->route('auth.welcome')->with('success', 'Login successful!');
        }
        
        return back()->withErrors([
            'email'=> 'email atau password nya salah tuh'
        ]);
        
    }
    
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }


    public function index(){
        $latestRecipes = \App\Models\recipe::all();
        $categories = \App\Models\Category::all();
        return view('auth.welcome', compact('categories'), compact('latestRecipes'));
    }

    public function ShowLoginForm(){
        return view('auth.login');
    }

    public function ShowRegisterForm(){
        return view('auth.register');
    }
}