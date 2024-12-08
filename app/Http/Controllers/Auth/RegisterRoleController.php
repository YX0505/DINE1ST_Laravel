<?php

namespace App\Http\Controllers\Auth;

use App\Models\Customer;
use App\Models\Admin;
use App\Models\RestaurantOwner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class RegisterRoleController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
            'role' => 'required|in:admin,restaurantOwner',
        ]);

        // Based on the role, store the data in the correct table
        switch ($validated['role']) {
            case 'admin':
                $user = new Admin();
                break;
            case 'restaurantOwner':
                $user = new RestaurantOwner();
                break;
            case 'customer':
                $user = new Customer();
                break;
            default:
                return back()->withErrors(['role' => 'Invalid role selected']);
        }

        // Store user data
        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->phone = $validated['phone'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->password_confirmation = Hash::make($validated['password_confirmation']);
        $user->save();

        if ($validated['password'] !== $validated['password_confirmation']) {
            return back()->withErrors(['password' => 'Passwords do not match']);
        }

        // After registration, log the user in and redirect them
        auth()->login($user);

        // Redirect to the correct dashboard based on the role
        return redirect()->route("login");
    }
}

