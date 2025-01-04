<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use App\Models\Customer;
use App\Models\Restaurant;
use App\Models\Menu;
use App\Models\ReviewRating;

class RestaurantController extends Controller{

    public function getAllRestaurantInfo() {
        $restaurants = Restaurant::all();
        return response()->json($restaurants);
    }

    public function searchRestaurant(Request $request){
        $query = $request->query('query');

        if (!$query) {
            return response()->json([], 200);
        }

        $restaurants = Restaurant::where('name', 'LIKE', '%' . $query . '%')
            ->orWhere('description', 'LIKE', '%' . $query . '%')
            ->get();

        return response()->json($restaurants, 200);
    }

    public function getRestaurantInfoByID($restaurantID){
        $restaurant = Restaurant::where('id', $restaurantID)->first();

        if ($restaurant) {
            return response()->json($restaurant, 200);
        }

        return response()->json(['message' => 'Restaurant not found'], 404);
    }

    public function getRestaurantMenu($restaurantID){
        $menu = Menu::where('restaurantID', $restaurantID)->get();

        if ($menu) {
            return response()->json($menu, 200);
        }

        return response()->json(['message' => 'Menu not found'], 404);
    }

    public function getMenuInfoByID($menuID){
        $menu = Menu::where('id', $menuID)->first();

        if ($menu) {
            return response()->json($menu, 200);
        }

        return response()->json(['message' => 'Menu not found'], 404);
    }

    public function saveReviewRating(Request $request){
        $validated = $request->validate([
            'customerID' => 'required|integer',
            'restaurantID' => 'required|integer',
            'review' => 'nullable|string|max:50',
            'rating' => 'nullable|string|max:10',
        ]);

        if ($request->hasFile('image')) {
            $request->validate([
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,mp4|max:102400',
            ]);
        
            $image = $request->file('image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('reviewImages'), $imageName);
            $imagePath = $imageName;
            
        } else {
            $imagePath = null;
        }
    
        $review = Customer::find($validated['customerID']);
        if (!$review) {
            return response()->json(['error' => 'Customer not found'], 404);
        }

        $review = Restaurant::find($validated['restaurantID']);
        if (!$review) {
            return response()->json(['error' => 'Restaurant not found'], 404);
        }
        
        $review = ReviewRating::create([
            'customerID' => $request->customerID,
            'restaurantID' => $request->restaurantID,
            'review' => $request->review,
            'image' => $imagePath,
            'rating' => $request->rating,
        ]);

        return response()->json(['message' => 'Review and Rating saved successfully!', 'data' => $review], 201);
    }

    public function checkReview(Request $request){
        $customerID = $request->input('customerID');
        $restaurantID = $request->input('restaurantID');

        $existingReview = ReviewRating::where('customerID', $customerID)
                                ->where('restaurantID', $restaurantID)
                                ->first();

        if ($existingReview) {
            return response()->json(['exists' => true]);
        }

        return response()->json(['exists' => false]);
    }

    public function getReviewRating($restaurantID){
        $reviews = ReviewRating::where('restaurantID', $restaurantID)->get();

        if ($reviews) {
            return response()->json($reviews, 200);
        }

        return response()->json(['message' => 'Reviews not found'], 404);
    }

    public function getReviewRatingByID(Request $request){
        $restaurantID = $request->input('restaurantID');
        $customerID = $request->input('customerID');

        $validated = $request->validate([
            'restaurantID' => 'required|integer',
            'customerID' => 'required|integer',
        ]);

        $review = ReviewRating::where('restaurantID', $restaurantID)
                            ->where('customerID', $customerID)
                            ->first();

        if ($review) {
            return response()->json($review, 200);
        }

        return response()->json(['message' => 'Review not found'], 404);
    }

    public function updateReviewRating(Request $request){
        $validated = $request->validate([
            'restaurantID' => 'required|integer',
            'customerID' => 'required|integer',
            'review' => 'nullable|string',
            'rating' => 'nullable|numeric|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
        ]);

        $review = ReviewRating::where('restaurantID', $request->restaurantID)
                            ->where('customerID', $request->customerID)
                            ->first();

        if ($review) {
            $review->review = $request->review;
            $review->rating = $request->rating;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('reviewImages'), $imageName);
                $review->image = $imageName;
            }

            $review->save();

            return response()->json(['message' => 'Review updated successfully'], 200);
        }

        return response()->json(['message' => 'Review not found'], 404);
    }

    public function deleteReviewRating(Request $request){
        $validated = $request->validate([
            'restaurantID' => 'required|integer',
            'customerID' => 'required|integer',
        ]);

        $review = ReviewRating::where('restaurantID', $request->restaurantID)
                            ->where('customerID', $request->customerID)
                            ->first();

        if ($review) {
            if ($review->imagePath) {
                Storage::disk('public')->delete($review->imagePath);
            }

            $review->delete();

            return response()->json(['message' => 'Review deleted successfully'], 200);
        }

        return response()->json(['message' => 'Review not found'], 404);
    }

    public function calculateAverageRating($restaurantID){
        $ratings = ReviewRating::where('restaurantID', $restaurantID)->pluck('rating');
    
        if ($ratings->isEmpty()) {
            return response()->json(['message' => 'No ratings available for this restaurant.'], 404);
        }
    
        $averageRating = $ratings->avg();
    
        return response()->json([
            'restaurantID' => $restaurantID,
            'averageRating' => round($averageRating, 2)
        ], 200);
    }
    
    public function countTotalReviews($restaurantID){
        $totalReviews = ReviewRating::where('restaurantID', $restaurantID)->count();
        return response()->json(['totalReviews' => $totalReviews], 200);
    }

    public function recommendRestaurants(Request $request){
        $customerID = $request->input('customerID');

        $GP = DB::table('customer_general_preferences')->where('customerID', $customerID)->first();
        $EP = DB::table('customer_extended_preferences')->where('customerID', $customerID)->first();

        if (!$GP || !$EP) {
            return response()->json(['error' => 'Preferences not found'], 404);
        }

        $recommendedRestaurants = DB::table('restaurants')
            ->where(function ($query) use ($GP) {
                $query->where('cuisine', $GP->favourite_cuisine1)
                    ->orWhere('cuisine', $GP->favourite_cuisine2)
                    ->orWhere('cuisine', $GP->favourite_cuisine3);
            })
            ->orWhere('occasion', $EP->occasion)
            ->orWhere('ambiance', $EP->ambiance)
            ->where('requirement', $EP->specific_requirements)
            ->get();

        $restaurantIDs = $recommendedRestaurants->pluck('id')->toArray();

        $dietRestrictions = $GP->diet_restrictions ? json_decode($GP->diet_restrictions, true) : [];
        $allergies = $GP->allergies ? json_decode($GP->allergies, true) : [];

        $recommendedMenu = DB::table('menus')
            ->whereIn('restaurantID', $restaurantIDs)
            ->where(function ($query) use ($GP) {
                $query->where('cuisine', $GP->favourite_cuisine1)
                    ->orWhere('cuisine', $GP->favourite_cuisine2)
                    ->orWhere('cuisine', $GP->favourite_cuisine3);
            })
            ->when(!empty($dietRestrictions), function ($query) use ($dietRestrictions) {
                $query->whereJsonContains('diet_restrictions', $dietRestrictions);
            })
            ->when(!empty($allergies), function ($query) use ($allergies) {
                foreach ($allergies as $allergy) {
                    $query->where('ingredients', 'not like', '%' . $allergy . '%');
                }
            })
            ->get();

        return response()->json(['restaurants' => $recommendedRestaurants, 'menus' => $recommendedMenu], 200);
    }

}
