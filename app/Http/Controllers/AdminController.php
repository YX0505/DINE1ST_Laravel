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

    public function customersCalculation(){
        $today = now()->startOfDay();
        $todayCustomerCount = Customer::where('created_at', '>=', $today)->count();

        $yesterday = now()->subDay()->startOfDay();
        $yesterdayCustomerCount = Customer::whereBetween('created_at', [$yesterday, $today])->count();

        $totalCustomerCount = Customer::count();

        return [
            'todayCustomerCount' => $todayCustomerCount,
            'yesterdayCustomerCount' => $yesterdayCustomerCount,
            'totalCustomerCount' => $totalCustomerCount
        ];
    }

    public function restaurantOwnersCalculation(){
        $todayOwnerCount = RestaurantOwner::whereDate('created_at', Carbon::today())->count();
        $yesterdayOwnerCount = RestaurantOwner::whereDate('created_at', Carbon::yesterday())->count();
        $totalOwnerCount = RestaurantOwner::count();

        return [
            'todayOwnerCount' => $todayOwnerCount,
            'yesterdayOwnerCount' => $yesterdayOwnerCount,
            'totalOwnerCount' => $totalOwnerCount
        ];
    }
    
    public function adminDashboard(){
        $ownersData = $this->restaurantOwnersCalculation();
        $todayOwnerCount = $ownersData['todayOwnerCount'];
        $yesterdayOwnerCount = $ownersData['yesterdayOwnerCount'];
        $totalOwnerCount = $ownersData['totalOwnerCount'];

        $customersData = $this->customersCalculation();
        $todayCustomerCount = $customersData['todayCustomerCount'];
        $yesterdayCustomerCount = $customersData['yesterdayCustomerCount'];
        $totalCustomerCount = $customersData['totalCustomerCount'];

        if ($yesterdayOwnerCount > 0) {
            $ownerPercentageChange = (($todayOwnerCount - $yesterdayOwnerCount) / $yesterdayOwnerCount) * 100;
        } else {
            $ownerPercentageChange = $todayOwnerCount > 0 ? 100 : 0; 
        }

        if ($yesterdayCustomerCount > 0) {
            $customerPercentageChange = (($todayCustomerCount - $yesterdayCustomerCount) / $yesterdayCustomerCount) * 100;
        } else {
            $customerPercentageChange = $todayCustomerCount > 0 ? 100 : 0;
        }

        return view('admin.adminDashboard', compact('todayOwnerCount', 'yesterdayOwnerCount', 'ownerPercentageChange', 'totalOwnerCount', 'todayCustomerCount', 'yesterdayCustomerCount', 'customerPercentageChange', 'totalCustomerCount'));
    }

    public function restaurantOwnerIndex(){
        $restaurantOwners = RestaurantOwner::all();
        return view('admin.restaurantOwner', ['restaurantOwners' => $restaurantOwners]);
    }

    public function restaurantIndex(){
        $restaurants = Restaurant::all();
        return view('admin.restaurant', ['restaurants' => $restaurants]);
    }

    public function searchCustomer(Request $request){
        $search = $request->input('query');
        $customers = Customer::where('name', 'LIKE', "%{$search}%")->get();
        return view ('admin.customer')->with('customers', $customers);
    }

    public function editCustomerInfo($id) {
        $customers = Customer::all()->where('id',$id);
        return view('admin.editCustomerInfo')->with('customers', $customers);
    }
    
    public function updateCustomerInfo() {
        $r = request();
        $customers = Customer::find($r->id);

        if (!$customers) {
            return redirect()->route('admin.customer')->with('error', 'Customer not found.');
        }
    
        $customers->name = $r->name;
        $customers->username = $r->username;
        $customers->phone = $r->phone;
        $customers->email = $r->email;
        $customers->save();
    
        return redirect()->route('customer')->with('editSuccess', 'Customer Info edited successfully!');
    }

    public function showFeedback(){
        $feedbacks = Feedback::all();
        return view('admin.feedback', ['feedbacks' => $feedbacks]);
    }
}
