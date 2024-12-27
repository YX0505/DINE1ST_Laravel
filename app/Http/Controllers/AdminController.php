<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use DB;
use Auth;
use App\Models\Customer;
use App\Models\Restaurant;
use App\Models\RestaurantOwner;
use App\Models\ReviewRating;
use App\Models\Feedback;
use Carbon\Carbon;

class AdminController extends Controller{

    public function __construct(){
        $this->middleware('auth');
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

        $currentYear = Carbon::now()->year;
        $monthlyCustomerCountCurrentYear = [];
            for ($month = 1; $month <= 12; $month++) {
                $monthlyCustomerCountCurrentYear[Carbon::createFromDate($currentYear, $month)
                    ->format('F')] = Customer::whereYear('created_at', $currentYear)
                                                    ->whereMonth('created_at', $month)
                                                    ->count();
            }

            $monthlyCustomerCountNextYear = [];
            $nextYear = $currentYear + 1;
            for ($month = 1; $month <= 12; $month++) {
                $monthlyCustomerCountNextYear[Carbon::createFromDate($nextYear, $month)
                    ->format('F')] = Customer::whereYear('created_at', $nextYear)
                                                    ->whereMonth('created_at', $month)
                                                    ->count();
            }

        return [
            'todayCustomerCount' => $todayCustomerCount,
            'yesterdayCustomerCount' => $yesterdayCustomerCount,
            'totalCustomerCount' => $totalCustomerCount,
            'monthlyCustomerCountCurrentYear' => $monthlyCustomerCountCurrentYear,
            'monthlyCustomerCountNextYear' => $monthlyCustomerCountNextYear
        ];
    }

    public function restaurantOwnersCalculation(){
        $todayOwnerCount = RestaurantOwner::whereDate('created_at', Carbon::today())->count();
        $yesterdayOwnerCount = RestaurantOwner::whereDate('created_at', Carbon::yesterday())->count();
        $totalOwnerCount = RestaurantOwner::count();

        $currentYear = Carbon::now()->year;
        $monthlyOwnerCountCurrentYear = [];
            for ($month = 1; $month <= 12; $month++) {
                $monthlyOwnerCountCurrentYear[Carbon::createFromDate($currentYear, $month)
                    ->format('F')] = RestaurantOwner::whereYear('created_at', $currentYear)
                                                    ->whereMonth('created_at', $month)
                                                    ->count();
            }

            $monthlyOwnerCountNextYear = [];
            $nextYear = $currentYear + 1;
            for ($month = 1; $month <= 12; $month++) {
                $monthlyOwnerCountNextYear[Carbon::createFromDate($nextYear, $month)
                    ->format('F')] = RestaurantOwner::whereYear('created_at', $nextYear)
                                                    ->whereMonth('created_at', $month)
                                                    ->count();
            }

        return [
            'todayOwnerCount' => $todayOwnerCount,
            'yesterdayOwnerCount' => $yesterdayOwnerCount,
            'totalOwnerCount' => $totalOwnerCount,
            'monthlyOwnerCountCurrentYear' => $monthlyOwnerCountCurrentYear,
            'monthlyOwnerCountNextYear' => $monthlyOwnerCountNextYear
        ];
    }
    
    public function adminDashboard(){
        $ownersData = $this->restaurantOwnersCalculation();
        $todayOwnerCount = $ownersData['todayOwnerCount'];
        $yesterdayOwnerCount = $ownersData['yesterdayOwnerCount'];
        $totalOwnerCount = $ownersData['totalOwnerCount'];
        $monthlyOwnerCountCurrentYear = $ownersData['monthlyOwnerCountCurrentYear'];
        $monthlyOwnerCountNextYear = $ownersData['monthlyOwnerCountNextYear'];

        $customersData = $this->customersCalculation();
        $todayCustomerCount = $customersData['todayCustomerCount'];
        $yesterdayCustomerCount = $customersData['yesterdayCustomerCount'];
        $totalCustomerCount = $customersData['totalCustomerCount'];
        $monthlyCustomerCountCurrentYear = $customersData['monthlyCustomerCountCurrentYear'];
        $monthlyCustomerCountNextYear = $customersData['monthlyCustomerCountNextYear'];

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

        return view('admin.adminDashboard', compact('todayOwnerCount', 'yesterdayOwnerCount', 'ownerPercentageChange', 'totalOwnerCount', 'monthlyOwnerCountCurrentYear', 'monthlyOwnerCountNextYear', 
        'todayCustomerCount', 'yesterdayCustomerCount', 'customerPercentageChange', 'totalCustomerCount', 'monthlyCustomerCountCurrentYear', 'monthlyCustomerCountNextYear'));
    }

    public function customerAnalytics(){
        $customersData = $this->customersCalculation();
        $totalCustomerCount = $customersData['totalCustomerCount'];
        return view('admin.customerAnalytics', compact('totalCustomerCount'));
    }
    
    public function restaurantOwnerIndex(){
        $restaurantOwners = RestaurantOwner::all();
        return view('admin.restaurantOwner', ['restaurantOwners' => $restaurantOwners]);
    }

    public function restaurantIndex(){
        $restaurants = Restaurant::all();
        return view('admin.restaurant', ['restaurants' => $restaurants]);
    }
    
    public function searchCustomer(){
        $r = request();
        $name = $r->input('name');
        $username = $r->input('username');
        $phone = $r->input('phone');
        $email = $r->input('email');
        $datetime = $r->input('datetime');

        $query = DB::table('customers');

        if ($name != null && $name != '') {
            $query->where('name', 'LIKE', '%' . $name . '%');
        }

        if ($username != null && $username != '') {
            $query->where('username', 'LIKE', '%' . $username . '%');
        }

        if ($phone != null && $phone != '') {
            $query->where('phone', 'LIKE', '%' . $phone . '%');
        }

        if ($email != null && $email != '') {
            $query->where('email', 'LIKE', '%' . $email . '%');
        }

        $startDate = substr($datetime, 0, 16);
        $endDate = substr($datetime, 20, 16);
        $startDate = date('Y-m-d H:i:s', strtotime($startDate));
        $endDate = date('Y-m-d H:i:s', strtotime($endDate));

        if ($datetime != null && $datetime != '') {
            $query->whereBetween('customers.created_at', [$startDate, $endDate]);
        }

        $customers = $query->get();

        return view('admin.customer', [
            'customers' => $customers,
        ]);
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

    public function deleteCustomer($id){
        $customers = Customer::find($id);
        $customers->delete();

        return redirect()->route('customer')->with('deleteSuccess', 'Customer deleted successfully!');
    }

    public function searchOwner(){
        $r = request();
        $name = $r->input('name');
        $username = $r->input('username');
        $phone = $r->input('phone');
        $email = $r->input('email');
        $datetime = $r->input('datetime');

        $query = DB::table('restaurant_owners');

        if ($name != null && $name != '') {
            $query->where('name', 'LIKE', '%' . $name . '%');
        }

        if ($username != null && $username != '') {
            $query->where('username', 'LIKE', '%' . $username . '%');
        }

        if ($phone != null && $phone != '') {
            $query->where('phone', 'LIKE', '%' . $phone . '%');
        }

        if ($email != null && $email != '') {
            $query->where('email', 'LIKE', '%' . $email . '%');
        }

        $startDate = substr($datetime, 0, 16);
        $endDate = substr($datetime, 20, 16);
        $startDate = date('Y-m-d H:i:s', strtotime($startDate));
        $endDate = date('Y-m-d H:i:s', strtotime($endDate));

        if ($datetime != null && $datetime != '') {
            $query->whereBetween('restaurant_owners.created_at', [$startDate, $endDate]);
        }

        $restaurantOwners = $query->get();

        return view('admin.restaurantOwner', [
            'restaurantOwners' => $restaurantOwners,
        ]);
    }

    public function editOwnerInfo($id) {
        $restaurantOwners = RestaurantOwner::all()->where('id',$id);
        return view('admin.editOwnerInfo')->with('restaurantOwners', $restaurantOwners);
    }
    
    public function updateOwnerInfo() {
        $r = request();
        $restaurantOwners = RestaurantOwner::find($r->id);

        if (!$restaurantOwners) {
            return redirect()->route('admin.restaurantOwner')->with('error', 'Restaurant Owner not found.');
        }
    
        $restaurantOwners->name = $r->name;
        $restaurantOwners->phone = $r->phone;
        $restaurantOwners->email = $r->email;
        $restaurantOwners->save();
    
        return redirect()->route('restaurantOwner')->with('editSuccess', 'Restaurant Owner Info edited successfully!');
    }

    public function deleteOwner($id){
        $restaurantOwners = RestaurantOwner::find($id);
        $restaurantOwners->delete();

        return redirect()->route('restaurantOwner')->with('deleteSuccess', 'Restaurant Owner deleted successfully!');
    }

    public function searchRestaurant(){
        $r = request();

        $name = $r->input('name');
        $cuisine = $r->input('cuisine');
        $offday = $r->input('offday');
        $address = $r->input('address');

        $query = DB::table('restaurants');

        if ($name != null && $name != '') {
            $query->where('name', 'LIKE', '%' . $name . '%');
        }

        if ($cuisine != null && $cuisine != '') {
            $query->where('restaurants.cuisine', '=', $cuisine);
        }

        if ($offday != null && $offday != '') {
            $query->where('restaurants.offday', '=', $offday);
        }

        if ($address != null && $address != '') {
            $query->where('address', 'LIKE', '%' . $address . '%');
        }

        $restaurants = $query->get();

        return view('admin.restaurant', [
            'restaurants' => $restaurants,
        ]);
    }

    public function editRestaurantInfo($id) {
        $restaurants = Restaurant::all()->where('id',$id);
        return view('admin.editRestaurantInfo')->with('restaurants', $restaurants);
    }
    
    public function updateRestaurantInfo() {
        $r = request();
        $restaurants = Restaurant::find($r->id);

        if (!$restaurants) {
            return redirect()->route('admin.restaurant')->with('error', 'Restaurant not found.');
        }
    
        $r->validate([
            'occasion' => 'array',
            'occasion.*' => 'string',
        ]); 

        $r->validate([
            'requirement' => 'array',
            'requirement.*' => 'string',
        ]); 

        if ($r->hasFile('image')) {
            $image = $r->file('image');
            $image->move('restaurantImages', $image->getClientOriginalName());
            $imageName = $image->getClientOriginalName();
            $restaurants->image = $imageName;
        }
    
        $restaurants->name = $r->name;
        $restaurants->description = $r->description;
        $restaurants->phone = $r->phone;
        $restaurants->address = $r->address;
        $restaurants->offday = $r->offday;
        $restaurants->opening_hour_start = $r->opening_hour_start;
        $restaurants->opening_hour_end = $r->opening_hour_end;
        $restaurants->cuisine = $r->cuisine;
        $restaurants->ambiance = $r->ambiance;
        $restaurants->occasion = $r->input('occasion') ? json_encode($r->input('occasion')) : null;
        $restaurants->requirement = $r->input('requirement') ? json_encode($r->input('requirement')) : null;
        $restaurants->website_link = $r->website_link;
        $restaurants->save();
    
        return redirect()->route('restaurant')->with('editSuccess', 'Restaurant Info edited successfully!');
    }

    public function deleteRestaurant($id){
        $restaurants = Restaurant::find($id);
        $restaurants->delete();

        return redirect()->route('restaurant')->with('deleteSuccess', 'Restaurant deleted successfully!');
    }

    public function showReviewRating(){
        $reviews = ReviewRating::all();
        return view('admin.content')->with('reviews', $reviews);        
    }

    public function searchReviewRating(){
        $r = request();

        $customerID = $r->input('customerID');
        $restaurantID = $r->input('restaurantID');
        $review = $r->input('review');
        $rating = $r->input('rating');

        $query = DB::table('review_ratings');

        if ($customerID != null && $customerID != '') {
            $query->where('customerID', 'LIKE', '%' . $customerID . '%');
        }

        if ($restaurantID != null && $restaurantID != '') {
            $query->where('restaurantID', 'LIKE', '%' . $restaurantID . '%');
        }

        if ($review != null && $review != '') {
            $query->where('review', 'LIKE', '%' . $review . '%');
        }

        if ($rating != null && $rating != '') {
            $query->where('restaurants.rating', '=', $rating);
        }

        $reviews = $query->get();

        return view('admin.content', [
            'reviews' => $reviews,
        ]);
    }

    public function deleteReviewRating($id){
        $reviews = ReviewRating::find($id);
        $reviews->delete();

        return redirect()->route('content')->with('deleteSuccess', 'Review deleted successfully!');
    }

    public function showFeedback(){
        $feedbacks = Feedback::all();
        return view('admin.feedback', ['feedbacks' => $feedbacks]);
    }

    public function searchFeedback(){
        $r = request();
        $improvement = $r->input('improvement');
        $bugs = $r->input('bugs');
        $rating = $r->input('rating');
        $status = $r->input('status');
        $datetime = $r->input('datetime');

        $query = DB::table('feedback');

        if ($improvement != null && $improvement != '') {
            $query->where('improvement', 'LIKE', '%' . $improvement . '%');
        }

        if ($bugs != null && $bugs != '') {
            $query->where('bugs', 'LIKE', '%' . $bugs . '%');
        }

        if ($rating != null && $rating != '') {
            $query->where('feedback.rating', '=', $rating);
        }

        if ($status != null && $status != '') {
            $query->where('feedback.status', '=', $status);
        }

        $startDate = substr($datetime, 0, 16);
        $endDate = substr($datetime, 20, 16);
        $startDate = date('Y-m-d H:i:s', strtotime($startDate));
        $endDate = date('Y-m-d H:i:s', strtotime($endDate));

        if ($datetime != null && $datetime != '') {
            $query->whereBetween('feedback.created_at', [$startDate, $endDate]);
        }

        $feedbacks = $query->get();

        return view('admin.feedback', [
            'feedbacks' => $feedbacks,
        ]);
    }

    public function updateStatus(Request $request){
        $feedback = Feedback::find($request->id);
        $feedback->status = $request->status;
        $feedback->save();

        return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
    }
}
