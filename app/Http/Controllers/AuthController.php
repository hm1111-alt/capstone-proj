<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show login form
    public function showLogin()
    {
        return view('login'); // Make sure this view exists: resources/views/login.blade.php
    }

    // Handle login form submission

public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('dashboard');
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->onlyInput('email');
}

    // Logout user and invalidate session
public function logout(Request $request)
{
    Auth::logout(); // Explicitly use the Auth facade to log out the user

    $request->session()->invalidate(); // Invalidate the current session

    $request->session()->regenerateToken(); // Regenerate CSRF token to prevent CSRF attacks

    return redirect('/'); // Redirect to homepage or wherever you want
}

}
