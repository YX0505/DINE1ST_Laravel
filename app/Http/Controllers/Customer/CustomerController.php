<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use App\Models\Customer;
use App\Models\CustomerDailyMeals;
use App\Models\Feedback;

class CustomerController extends Controller{

    public function register(Request $request){
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:customers',
            'phone' => 'required|string|max:15',
            'email' => 'required|email|unique:customers',
            'password' => 'required|string|min:8',
            'firebase_uid' => 'required|string|unique:customers,firebase_uid',
        ]);
        $validatedData['password'] = bcrypt($validatedData['password']); 

        $customers = Customer::create($validatedData);

        return response()->json(['message' => 'Customer registered successfully!', 'customers' => $customers], 201);
    }
    
    public function getCustomerID(Request $request){
        $request->validate([
            'firebase_uid' => 'required|string',
        ]);

        $customer = Customer::where('firebase_uid', $request->firebase_uid)->first();

        if ($customer) {
            return response()->json([
                'customerID' => $customer->id,
            ], 200);
        } else {
            return response()->json([
                'error' => 'Customer not found',
            ], 404);
        }
    }

    public function getCustomerInfo($id){
        $customer = Customer::find($id);
        
        if ($customer) {
            return response()->json([
                'name' => $customer->name,
                'username' => $customer->username,
                'phone' => $customer->phone,
                'email' => $customer->email,
            ]);
        } else {
            return response()->json(['error' => 'Customer not found'], 404);
        }
    }

    public function updateCustomerInfo(Request $request) {
        $validated = $request->validate([
            'id' => 'required|integer|exists:customers,id',
            'name' => 'nullable|string|max:255',
            'username' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:255'
        ]);
    
        $customer = Customer::find($request->id);

        if ($customer) {
            $customer->update($validated);

            return response()->json(['success' => true, 'message' => 'Customer Info updated successfully'], 200);
        } else {
            return response()->json(['error' => 'Customer not found'], 404);
        }
    }

    public function saveRecords(Request $request){
        $validated = $request->validate([
            'customerID' => 'required|integer',
            'restaurantID' => 'nullable|integer',
            'menuID' => 'nullable|integer',
            'recipeID' => 'nullable|integer',
        ]);
    
        $customer = Customer::find($validated['customerID']);
        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }
        
        $records = CustomerDailyMeals::create($validated);
    
        return response()->json(['message' => 'Records saved successfully!', 'data' => $records], 201);
    }

    public function getRecords($customerID){
        $records = CustomerDailyMeals::where('customerID', $customerID)->get();
        
        if ($records) {
            return response()->json([
                'data' => $records,
            ]);
        } else {
            return response()->json(['error' => 'Records not found'], 404);
        }
    }

    public function saveFeedback(Request $request){
        $validated = $request->validate([
            'customerID' => 'required|integer',
            'improvement' => 'nullable|string|max:50',
            'bugs' => 'nullable|string|max:50',
            'rating' => 'nullable|string|max:10',
            'status' => ['Pending Review'],
        ]);
    
        $customer = Customer::find($validated['customerID']);
        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }
        
        $feedback = Feedback::create($validated);
    
        return response()->json(['message' => 'Feedback saved successfully!', 'data' => $feedback], 201);
    }

}
