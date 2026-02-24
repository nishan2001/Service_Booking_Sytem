<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class authController extends Controller
{
    // Show login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
        
            $role = Auth::user()->role;
            return match ($role) {
                'admin' => redirect('/admin/dashboard'),
                'provider' => redirect('/provider/dashboard'),
                default => redirect('/user/dashboard'),
            };
        }
        

        return back()->withErrors([
            'email' => 'Invalid credentials provided.',
        ]);
    }
    

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
