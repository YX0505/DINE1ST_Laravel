<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\CustomerGeneralPreferences;
use App\Models\CustomerExtendedPreferences;

class CustomerController extends Controller{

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

public function saveGeneralPreferences(Request $request){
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

        $preferences = CustomerExtendedPreferences::create($validated);

        return response()->json(['message' => 'All Preferences saved successfully!', 'data' => $preferences], 201);
    }

    public function getPreferences($id){
        $preferences = DB::table('customer_general_preferences')->where('customer_id', $id)->first();

        if ($preferences) {
            return response()->json($preferences, 200);
        }

        return response()->json(['message' => 'Preferences not found'], 404);
    }

    // public function calculateBMI($weight, $height){
    //     $bmi = $weight / ($height * $height);
    //     return round($bmi, 2);
    // }

    public function calculateBMI($customerId)
{
    // Fetch weight and height from CustomerGeneralPreferences
    $preferences = CustomerGeneralPreferences::where('customer_id', $customerId)->first();

    if (!$preferences) {
        return response()->json(['error' => 'Preferences not found for this customer.'], 404);
    }

    $weight = $preferences->weight; // Assuming weight is in kg
    $height = $preferences->height; // Assuming height is in meters

    // Ensure height is non-zero to prevent division by zero
    if ($height <= 0) {
        return response()->json(['error' => 'Invalid height value.'], 400);
    }

    // Calculate BMI
    $bmi = $weight / ($height * $height);
    $bmi = round($bmi, 2);

    // Update or create the CustomerData record with BMI
    $customerData = CustomerData::updateOrCreate(
        ['customer_id' => $customerId],
        ['bmi' => $bmi]
    );

    return response()->json(['success' => 'BMI updated successfully!', 'bmi' => $bmi]);
}

    
    public function getBMI($weight, $height){
        $bmi = $this->calculateBMI($weight, $height);
        return response()->json(['bmi' => $bmi], 200);
    }

    public function getNutritionSuggestion($bmi){
        if ($bmi < 18.5) {
            return "You are underweight. Increase caloric intake with nutrient-dense foods like nuts, seeds, and lean proteins.";
        } elseif ($bmi >= 18.5 && $bmi <= 24.9) {
            return "Your BMI is normal. Maintain a balanced diet with vegetables, lean protein, and complex carbs.";
        } elseif ($bmi >= 25 && $bmi <= 29.9) {
            return "You are overweight. Focus on high-fiber foods, lean proteins, and portion control.";
        } else {
            return "You are obese. Reduce processed carbs, increase high-fiber foods, and aim for a calorie deficit.";
        }
    }

    public function updateBMI(Request $request){
        // $user = auth()->user();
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

}
