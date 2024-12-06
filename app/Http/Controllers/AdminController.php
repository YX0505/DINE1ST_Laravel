<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RestaurantOwner;
use App\Models\Restaurant;
use App\Models\Customer;
use App\Models\Feedback;
use Carbon\Carbon;

class AdminController extends Controller{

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
    
    public function index(){
        $customers = Customer::all();
        return response()->json($customers);
    }

    public function customersIndex(){
        $customers = Customer::all();
        return view('admin.customer', ['customers' => $customers]);
    }

    public function customersToday(){
        $today = now()->startOfDay();
        $count = Customer::where('created_at', '>=', $today)->count();

        return response()->json(['total_customers_today' => $count], 200);
    }

    public function restaurantOwnersCalculation(){
        $todayCount = RestaurantOwner::whereDate('created_at', Carbon::today())->count();
        $yesterdayCount = RestaurantOwner::whereDate('created_at', Carbon::yesterday())->count();

        return [
            'todayCount' => $todayCount,
            'yesterdayCount' => $yesterdayCount,
        ];
    }
    
    public function adminDashboard(){
        $ownersData = $this->restaurantOwnersCalculation();
        $todayCount = $ownersData['todayCount'];
        $yesterdayCount = $ownersData['yesterdayCount'];

        if ($yesterdayCount > 0) {
            $percentageChange = (($todayCount - $yesterdayCount) / $yesterdayCount) * 100;
        } else {
            $percentageChange = $todayCount > 0 ? 100 : 0; // Handle edge case
        }

        return view('admin.adminDashboard', compact('todayCount', 'yesterdayCount', 'percentageChange'));
    }

    public function restaurantOwnerIndex(){
        $restaurantOwners = RestaurantOwner::all();
        return view('admin.restaurantOwner', ['restaurantOwners' => $restaurantOwners]);
    }

    public function restaurantIndex(){
        $restaurants = Restaurant::all();
        return view('admin.restaurant', ['restaurants' => $restaurants]);
    }

    public function showFeedback(){
        $feedbacks = Feedback::all();
        return view('admin.feedback', ['feedbacks' => $feedbacks]);
    }
}
