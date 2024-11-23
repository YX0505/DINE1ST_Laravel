<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller{

   // app/Http/Controllers/CustomerController.php
public function store(Request $request){
    // Validate the request data
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:customers',
        'phone' => 'required|string|max:15',
        'email' => 'required|email|unique:customers',
        'password' => 'required|string|min:8',
    ]);
    $validatedData['password'] = bcrypt($validatedData['password']); 

    $customers = Customer::create($validatedData);

    return response()->json(['message' => 'Customer registered successfully!', 'customers' => $customers], 201);
}

    public function index(){
        $customers = Customer::all();
        return response()->json($customers);
    }

    public function adminIndex(){
        $customers = Customer::all();
        return view('admin.customer', ['customers' => $customers]);
    }

    public function customersToday(){
        $today = now()->startOfDay();
        $count = Customer::where('created_at', '>=', $today)->count();

        return response()->json(['total_customers_today' => $count], 200);
    }
}
