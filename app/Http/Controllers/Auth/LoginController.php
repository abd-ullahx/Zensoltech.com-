<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //

     /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        // If already logged in, redirect to dashboard
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('auth.login');   // your updated login.blade.php
    }

     /**
     * Handle login.
     */
    public function login(Request $request)
    {
        // Validate fields
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Prevent session fixation
            $request->session()->regenerate();

            // Redirect to dashboard
            return redirect()->route('admin.dashboard')->with('success', 'Login Successful! Welcome back.');
        }

        // If login fails
        return back()
            ->with('error', 'Invalid email or password!')
            ->withInput();
    }

      /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}
