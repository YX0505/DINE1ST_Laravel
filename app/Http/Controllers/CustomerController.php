<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\Customer;
use App\Models\CustomerData;
use App\Models\CustomerGeneralPreferences;
use App\Models\CustomerExtendedPreferences;
use App\Models\Restaurant;
use App\Models\Menu;
use App\Models\Feedback;
use App\Models\ReviewRating;
use App\Models\FavouriteRestaurant;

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
    
    public function saveGeneralPreferences(Request $request){
        $validated = $request->validate([
            'customerID' => 'required|integer',
            'gender' => 'required|string|max:20',
            'age' => 'required|integer',
            'weight_(kg)' => 'required|numeric',
            'height_(m)' => 'required|numeric',
            'occupation' => 'nullable|string|max:50',
            'meal_times_in_a_day' => 'nullable|string|max:20',
            'activity_levels' => 'required|string|max:50',
            'goal' => 'nullable|string|max:50',
            'preferred_flavour' => 'nullable|string|max:50',
            'preferred_flavour_level' => 'nullable|integer',
            'favourite_cuisine1' => 'nullable|string|max:50',
            'favourite_cuisine2' => 'nullable|string|max:50',
            'favourite_cuisine3' => 'nullable|string|max:50',
            'favourite_food' => 'nullable|string|max:50',
            'diet_restrictions' => 'nullable|string|max:50',
            'allergies' => 'nullable|string|max:50',
        ]);

        $customer = Customer::find($validated['customerID']);
        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }
        
        $preferences = CustomerGeneralPreferences::create($validated);

        return response()->json(['message' => 'General Preferences saved successfully!', 'data' => $preferences], 201);
    }

    public function saveExtendedPreferences(Request $request){
        $validated = $request->validate([
            'customerID' => 'required|integer',
            'social_dining_preference' => 'nullable|string|max:50',
            'dining_option1' => 'nullable|string|max:50',
            'dining_option2' => 'nullable|string|max:50',
            'dining_option3' => 'nullable|string|max:50',
            'preferred_dining_location' => 'nullable|string|max:50',
            'occasion' => 'nullable|string|max:50',
            'ambiance' => 'nullable|string|max:50',
            'specific_requirements' => 'nullable|string|max:50',
            'acceptable_price_range' => 'nullable|string|max:50',
            'interested_recipe' => 'nullable|string|max:50',
            'cooking_skills' => 'nullable|string|max:50',
            'cooking_goals' => 'nullable|string|max:50',
            'unwanted_ingredients' => 'nullable|string|max:50',
            'kitchen_tools' => 'nullable|string|max:50',
        ]);

        $customer = Customer::find($validated['customerID']);
            if (!$customer) {
                return response()->json(['error' => 'Customer not found'], 404);
            }

        $preferences = CustomerExtendedPreferences::create($validated);

        return response()->json(['message' => 'All Preferences saved successfully!', 'data' => $preferences], 201);
    }

    public function getPreferences($customerID){
        $preferences = CustomerGeneralPreferences::where('customerID', $customerID)->first();

        if ($preferences) {
            return response()->json($preferences, 200);
        }

        return response()->json(['message' => 'Preferences not found'], 404);
    }

    public function getExtendedPreferences($customerID){
        $preferences = CustomerExtendedPreferences::where('customerID', $customerID)->first();

        if ($preferences) {
            return response()->json($preferences, 200);
        }

        return response()->json(['message' => 'Preferences not found'], 404);
    }

    public function updatePreferences(Request $request){
        $validated = $request->validate([
            'customerID' => 'required|integer',
            'gender' => 'nullable|string|max:20',
            'age' => 'nullable|integer',
            'weight_(kg)' => 'nullable|numeric',
            'height_(m)' => 'nullable|numeric',
            'occupation' => 'nullable|string|max:50',
            'meal_times_in_a_day' => 'nullable|string|max:20',
            'activity_levels' => 'nullable|string|max:50',
            'goal' => 'nullable|string|max:50',
            'preferred_flavour' => 'nullable|string|max:50',
            'preferred_flavour_level' => 'nullable|integer',
            'favourite_cuisine1' => 'nullable|string|max:50',
            'favourite_cuisine2' => 'nullable|string|max:50',
            'favourite_cuisine3' => 'nullable|string|max:50',
            'favourite_food' => 'nullable|string|max:50',
            'diet_restrictions' => 'nullable|string|max:50',
            'allergies' => 'nullable|string|max:50',
        ]);

        $preferences = CustomerGeneralPreferences::where('customerID', $validated['customerID'])->first();

        if ($preferences) {
            $preferences->update($validated);

            return response()->json(['success' => true, 'message' => 'Preferences updated successfully'], 200);
        } else {
            return response()->json(['error' => 'Preferences not found'], 404);
        }
    }

    public function updateExtendedPreferences(Request $request){
        $validated = $request->validate([
            'customerID' => 'required|integer',
            'social_dining_preference' => 'nullable|string|max:50',
            'dining_option1' => 'nullable|string|max:50',
            'dining_option2' => 'nullable|string|max:50',
            'dining_option3' => 'nullable|string|max:50',
            'preferred_dining_location' => 'nullable|string|max:50',
            'occasion' => 'nullable|string|max:50',
            'ambiance' => 'nullable|string|max:50',
            'specific_requirements' => 'nullable|string|max:50',
            'acceptable_price_range' => 'nullable|string|max:50',
            'interested_recipe' => 'nullable|string|max:50',
            'cooking_skills' => 'nullable|string|max:50',
            'cooking_goals' => 'nullable|string|max:50',
            'unwanted_ingredients' => 'nullable|string|max:50',
            'kitchen_tools' => 'nullable|string|max:50',
        ]);

        $preferences = CustomerExtendedPreferences::where('customerID', $validated['customerID'])->first();

        if ($preferences) {
            $preferences->update($validated);

            return response()->json(['success' => true, 'message' => 'Preferences updated successfully'], 200);
        } else {
            return response()->json(['error' => 'Preferences not found'], 404);
        }
    }

    public function calculateBMI($customerID){
        $preferences = CustomerGeneralPreferences::where('customerID', $customerID)
            ->select('weight_(kg) as weight', 'height_(m) as height')
            ->first();

        if (!$preferences) {
            return response()->json(['error' => 'Preferences not found for this customer.'], 404);
        }

        $weight = $preferences->weight;
        $height = $preferences->height;
        $gender = $preferences->gender;
        $age = $preferences->age;
        $activity_levels = $preferences->activity_levels;

        if ($height <= 0) {
            return response()->json(['error' => 'Invalid height value'], 400);
        }

        $bmi = $weight / ($height * $height);
        $bmi = round($bmi, 2);
            
        if ($bmi < 18.5){
            $suggestion = "You are underweight. Increase caloric intake with nutrient-dense foods like nuts, seeds, and lean proteins.";
        } 
        elseif ($bmi >= 18.5 && $bmi <= 24.9){
            $suggestion = "Your BMI is normal. Maintain a balanced diet with vegetables, lean protein, and complex carbs.";
        } 
        elseif ($bmi >= 25 && $bmi <= 29.9){
            $suggestion = "You are overweight. Focus on high-fiber foods, lean proteins, and portion control.";
        } 
        else{
            $suggestion = "You are obese. Reduce processed carbs, increase high-fiber foods, and aim for a calorie deficit. Focus on cardio, strength training, and flexibility exercises regularly.";
        }

        if ($gender = 'Male'){
            $bmr = 10*$weight+6.25*($height*100)-5*$age+5;
        }
        elseif ($gender = 'Female'){
            $bmr = 10*$weight+6.25*($height*100)-5*$age-161;
        }

        if ($activity_levels = 'Sedentary'){
            $tdee = $bmr*1.2;
        }
        elseif ($activity_levels = 'Lightly Active'){
            $tdee = $bmr*1.375;
        }
        elseif ($activity_levels = 'Moderately Active'){
            $tdee = $bmr*1.55;
        }
        elseif ($activity_levels = 'Very Active'){
            $tdee = $bmr*1.725;
        }

        $calories = $tdee;
        $fats = round((($calories * 1.55) * 0.3) / 9, 2);
        $protein = round((($calories * 1.55) * 0.2) / 4, 2);
        $carbs = round((($calories * 1.55) * 0.5) / 4, 2);
    
        CustomerData::updateOrCreate(
            ['customerID' => $customerID],
            [
                'bmi' => $bmi,
                'nutritional_suggestions' => $suggestion,
                'calories' => $calories,
                'fats' => $fats,
                'protein' => $protein,
                'carbs' => $carbs
            ]
        );
    
        return response()->json([
            'bmi' => $bmi,
            'suggestion' => $suggestion,
            'calories' => $calories,
            'fats' => $fats,
            'protein' => $protein,
            'carbs' => $carbs,
            'message' => 'BMI stored successfully in CustomerData.'
        ], 200);
    }
    
    public function getBMI(){
        $bmi = $this->calculateBMI();
        return response()->json(['bmi' => $bmi], 200);
    }

    public function updateBMI(Request $request){
        $weight = $request->input('weight');
        $height = $request->input('height');

        $bmi = $this->calculateBMI($weight, $height);
        $nutritionSuggestion = $this->getNutritionSuggestion($bmi);

        $user->update([
            'bmi' => $bmi,
            'nutrition_suggestion' => $nutritionSuggestion,
        ]);

        return response()->json([
            'bmi' => $bmi,
            'nutrition_suggestion' => $nutritionSuggestion,
        ]);
    }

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
            ->orWhere('cuisine', 'LIKE', '%' . $query . '%')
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

    public function addToFavouriteRestaurant(Request $request) {
        $request->validate([
            'restaurantID' => 'required|integer',
            'customerID' => 'required|integer',
        ]);
    
        $favorite = new FavouriteRestaurant();
        $favorite->restaurantID = $request->restaurantID;
        $favorite->customerID = $request->customerID;
        $favorite->save();
    
        return response()->json(['message' => 'Restaurant added to favorites'], 200);
    }

    public function removeFromFavouriteRestaurant(Request $request){
        $validated = $request->validate([
            'restaurantID' => 'required|integer',
            'customerID' => 'required|integer',
        ]);

        $favorite = FavouriteRestaurant::where('restaurantID', $request->restaurantID)
                            ->where('customerID', $request->customerID)
                            ->first();

        if ($favorite) {
            $favorite->delete();

            return response()->json(['message' => 'Restaurant removed from favorites'], 200);
        } else {
            return response()->json(['message' => 'Favorite not found'], 404);
        }
    }

    public function getFavouriteRestaurants($customerID){
        $favorite = FavouriteRestaurant::where('customerID', $customerID)->first();

        if ($favorite) {
            return response()->json($favorite, 200);
        }

        return response()->json(['message' => 'No Favourite Restaurants'], 404);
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
