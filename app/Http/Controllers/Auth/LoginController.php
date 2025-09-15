<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('login');
    }

    // Override default username field (email)
    public function username()
    {
        return 'login';
    }

    // Override credentials to allow email OR contact_num
    protected function credentials(Request $request)
    {
        $login = $request->input('login');

        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'contact_num';

        return [
            $field => $login,
            'password' => $request->input('password'),
        ];
    }

    // Process login form
    public function login(Request $request)
{
    $request->validate([
        'login' => 'required|string',
        'password' => 'required|string',
    ], [
        'login.required' => 'Email or Contact Number is required.',
        'password.required' => 'Password is required.',
    ]);

    // Check kung email or contact number ang nilagay
    if (filter_var($request->login, FILTER_VALIDATE_EMAIL)) {
        // Email ang gamit → check sa users table (admin) OR drivers table
        $user = \App\Models\User::where('email', $request->login)->first();
        $driver = \App\Models\Driver::where('email', $request->login)->first();
    } else {
        // Contact number ang gamit → check lang sa drivers table
        $user = null;
        $driver = \App\Models\Driver::where('contact_num', $request->login)->first();
    }

    // Kung may nahanap na User
    if ($user && \Hash::check($request->password, $user->password)) {
        Auth::login($user);
        return redirect()->intended('/admin/dashboard');
    }

    // Kung may nahanap na Driver
    if ($driver && \Hash::check($request->password, $driver->password)) {
        Auth::login($driver);
        return redirect()->intended('/driver/dashboard');
    }

    // Kung wala tumama
    return back()->withErrors([
        'login' => 'The provided credentials do not match our records.',
    ]);
}

}
