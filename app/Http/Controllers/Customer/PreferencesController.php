<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use App\Models\Customer;
use App\Models\CustomerData;
use App\Models\CustomerGeneralPreferences;
use App\Models\CustomerExtendedPreferences;

class PreferencesController extends Controller{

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
            return response()->json(['preferences' => $preferences], 200);
        }

        return response()->json(['preferences' => null, 'message' => 'Preferences not set yet'], 200);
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
            ->select('weight_(kg) as weight', 'height_(m) as height', 'gender', 'age', 'activity_levels', 'goal')
            ->first();

        if (!$preferences) {
            return response()->json(['error' => 'Preferences not found for this customer.'], 404);
        }

        $weight = $preferences->weight;
        $height = $preferences->height;
        $gender = $preferences->gender;
        $age = $preferences->age;
        $activity_levels = $preferences->activity_levels;
        $goal = $preferences->goal;

        if ($height <= 0) {
            return response()->json(['error' => 'Invalid height value'], 400);
        }

        $bmi = $weight / ($height * $height);
        $bmi = round($bmi, 2);
            
        if ($bmi < 18.5){
            if($goal == 'Gain Weight'){
                $suggestion = "You are underweight, good to gain weight. Increase caloric intake with nutrient-dense foods like nuts and lean proteins.";
            } 
            elseif($goal == 'Lose Weight'){
                $suggestion = "You are underweight, not suggest to lose weight. Increase caloric intake with nutrient-dense foods like nuts and lean proteins.";
            }
            elseif($goal == 'Maintain Weight'){
                $suggestion = "You are underweight, not suggest to maintain weight. Increase caloric intake with nutrient-dense foods like nuts and lean proteins.";
            }
            else{
                $suggestion = "You are underweight. Increase caloric intake with nutrient-dense foods like nuts and lean proteins.";
            }
        } 
        elseif ($bmi >= 18.5 && $bmi <= 24.9){
            if($goal == 'Gain Weight'){
                $suggestion = "Your BMI is normal, not suggest to gain weight. Maintain a balanced diet with vegetables, lean protein, and complex carbs.";
            }
            elseif($goal == 'Lose Weight'){
                $suggestion = "Your BMI is normal, not suggest to lose weight. Maintain a balanced diet with vegetables, lean protein, and complex carbs.";
            }
            elseif($goal == 'Maintain Weight'){
                $suggestion = "Your BMI is normal, good to maintain weight. Maintain a balanced diet with vegetables, lean protein, and complex carbs.";
            }
            else{
                $suggestion = "Your BMI is normal. Maintain a balanced diet with vegetables, lean protein, and complex carbs.";
            }
        } 
        elseif ($bmi >= 25 && $bmi <= 29.9){
            if($goal == 'Gain Weight'){
                $suggestion = "You are overweight, not suggest to gain weight. Focus on high-fiber foods, lean proteins, and portion control.";
            }
            elseif($goal == 'Lose Weight'){
                $suggestion = "You are overweight, good to lose weight. Focus on high-fiber foods, lean proteins, and portion control.";
            }
            elseif($goal == 'Maintain Weight'){
                $suggestion = "You are overweight, not suggest to maintain weight. Focus on high-fiber foods, lean proteins, and portion control.";
            }
            else{
                $suggestion = "You are overweight. Focus on high-fiber foods, lean proteins, and portion control.";
            }
        } 
        else{
            if($goal == 'Gain Weight'){
                $suggestion = "You are obese, not suggest to gain weight. Reduce processed carbs, increase high-fiber foods, exercises regularly.";
            }
            elseif($goal == 'Lose Weight'){
                $suggestion = "You are obese, good to lose weight. Reduce processed carbs, increase high-fiber foods, exercises regularly.";
            }
            elseif($goal == 'Maintain Weight'){
                $suggestion = "You are obese, not suggest to maintain weight. Reduce processed carbs, increase high-fiber foods, exercises regularly.";
            }
            else{
                $suggestion = "You are obese. Reduce processed carbs, increase high-fiber foods, exercises regularly.";
            }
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
    
}
