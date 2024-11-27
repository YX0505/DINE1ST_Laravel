<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\CustomerGeneralPreferences;
use App\Models\CustomerExtendedPreferences;

class CustomerController extends Controller{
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

    public function getPreferences($userId){
        $preferences = DB::table('user_preferences')->where('user_id', $userId)->first();

        if ($preferences) {
            return response()->json($preferences, 200);
        }

        return response()->json(['message' => 'Preferences not found'], 404);
    }

}
