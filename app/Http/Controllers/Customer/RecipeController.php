<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use App\Models\Customer;
use App\Models\Recipe;

class RecipeController extends Controller{
    public function saveRecipe(Request $request){
        $validated = $request->validate([
            'customerID' => 'required|integer',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'cuisine' => 'required|string',
            'servings' => 'required|string',
            'ingredients' => 'required|string',
            'directions' => 'required|string',
            'prepTime' => 'required|string',
            'cookTime' => 'required|string',
            'calories' => 'required|integer',
            'protein' => 'required|integer',
            'carbs' => 'required|integer',
            'fats' => 'required|integer',
            'video' => 'nullable|string',
        ]);

        $customer = Customer::find($validated['customerID']);
        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }

        if ($request->hasFile('image')) {
            $request->validate([
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,mp4|max:102400',
            ]);
        
            $image = $request->file('image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('recipeImages'), $imageName);
            $imagePath = $imageName;
            
        } else {
            $imagePath = null;
        }

        $recipe = Recipe::create([
            'customerID' => $request->customerID,
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
            'cuisine' => $request->cuisine,
            'servings' => $request->servings,
            'ingredients' => $request->ingredients,
            'directions' => $request->directions,
            'prepTime' => $request->prepTime,
            'cookTime' => $request->cookTime,
            'calories' => $request->calories,
            'protein' => $request->protein,
            'carbs' => $request->carbs,
            'fats' => $request->fats,
            'image' => $imagePath,
            'video' => $request->video,
        ]);

        return response()->json(['message' => 'Recipe added successfully!', 'recipe' => $recipe], 200);
    }

    public function getAllRecipeInfo() {
        $recipes = Recipe::all();
        return response()->json($recipes);
    }

    public function getRecipeInfoByID($recipeID){
        $recipe = Recipe::where('id', $recipeID)->first();

        if ($recipe) {
            return response()->json($recipe, 200);
        }

        return response()->json(['message' => 'Recipe not found'], 404);
    }

    public function searchRecipe(Request $request){
        $query = $request->query('query');

        if (!$query) {
            return response()->json([], 200);
        }

        $recipes = Recipe::where('name', 'LIKE', '%' . $query . '%')
            ->orWhere('description', 'LIKE', '%' . $query . '%')
            ->get();

        return response()->json($recipes, 200);
    }

    public function deleteRecipe($recipeID){
        $recipe = Recipe::find($recipeID);

        if ($recipe) {
            if ($recipe->imagePath) {
                Storage::disk('public')->delete($recipe->imagePath);
            }

            $recipe->delete();

            return response()->json(['message' => 'Recipe deleted successfully'], 200);
        }

        return response()->json(['message' => 'Recipe not found'], 404);
    }

    public function recommendRecipes(Request $request){
        $customerID = $request->input('customerID');

        $GP = DB::table('customer_general_preferences')->where('customerID', $customerID)->first();
        $EP = DB::table('customer_extended_preferences')->where('customerID', $customerID)->first();
        $DATA = DB::table('customer_data')->where('customerID', $customerID)->first();

        if (!$GP || !$EP) {
            return response()->json(['error' => 'Preferences not found'], 404);
        }

        $allergies = $GP->allergies ? json_decode($GP->allergies, true) : [];
        $unwantedIngredients = $EP->unwanted_ingredients ? explode(',', $EP->unwanted_ingredients) : [];

        $recipes = DB::table('recipes')
            ->where(function ($query) use ($GP) {
                $query->where('cuisine', $GP->favourite_cuisine1)
                    ->orWhere('cuisine', $GP->favourite_cuisine2)
                    ->orWhere('cuisine', $GP->favourite_cuisine3);
            })
            ->when(!empty($allergies), function ($query) use ($allergies) {
                foreach ($allergies as $allergy) {
                    $query->where('ingredients', 'not like', '%' . $allergy . '%');
                }
            })
            ->when(!empty($unwantedIngredients), function ($query) use ($unwantedIngredients) {
                foreach ($unwantedIngredients as $ingredient) {
                    $query->where('ingredients', 'not like', '%' . trim($ingredient) . '%');
                }
            });

            if ($DATA->bmi >= 25) {
                $recipes->where('calories', '<=', 400);
            }
            
            $recommendedRecipes = $recipes->get();
        

        return response()->json($recommendedRecipes, 200);
    }

}
