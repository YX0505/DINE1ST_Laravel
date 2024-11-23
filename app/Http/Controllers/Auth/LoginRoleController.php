<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;

class LoginRoleController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // Your login view
    }

    public function login(Request $request)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,restaurantOwner', // Add role field
        ]);

        // Capture the role from the form submission
        $role = $validated['role'];
        $credentials = $request->only('email', 'password');

        // Determine which guard to use based on the role
        if ($role === 'admin') {
            $guard = 'admin';
        } elseif ($role === 'restaurantOwner') {
            $guard = 'restaurantOwner';
        } elseif ($role === 'customer') {
            $guard = 'customer';
        } 
        else {
            return back()->withErrors(['role' => 'Invalid role selected.']);
        }

        // Attempt to authenticate the user
        if (Auth::guard($guard)->attempt($credentials)) {
            // If authentication is successful, redirect to the appropriate dashboard
            return redirect()->route("{$role}Dashboard");
        }

        // If authentication fails, redirect back with an error message
        return back()->withErrors(['email' => 'The provided credentials are incorrect.']);
    }

    
}
