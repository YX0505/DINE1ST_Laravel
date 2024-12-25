<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use App\Models\FavouriteRestaurant;

class FavouriteController extends Controller{
    
    public function addToFavouriteRestaurant(Request $request) {
        $validated = $request->validate([
            'restaurantID' => 'required|integer',
            'customerID' => 'required|integer',
        ]);

        $exists = FavouriteRestaurant::where('customerID', $request->customerID)
        ->where('restaurantID', $request->restaurantID)
        ->exists();

        if ($exists) {
            return response()->json(['message' => 'Already in favorites'], 400);
        }

        FavouriteRestaurant::create($validated);

        return response()->json(['message' => 'Added to favorites'], 200);
    }

    public function removeFromFavouriteRestaurant(Request $request){
        $validated = $request->validate([
            'restaurantID' => 'required|integer',
            'customerID' => 'required|integer',
        ]);

        $favourite = FavouriteRestaurant::where('restaurantID', $request->restaurantID)
                            ->where('customerID', $request->customerID)
                            ->first();

        if ($favourite) {
            $favourite->delete();

            return response()->json(['message' => 'Restaurant removed from favorites'], 200);
        } else {
            return response()->json(['message' => 'Favorite not found'], 404);
        }
    }

    public function getFavouriteRestaurants($customerID){
        $favourite = FavouriteRestaurant::where('customerID', $customerID)->get();

        if ($favourite) {
            return response()->json($favourite, 200);
        }

        return response()->json(['message' => 'No Favourite Restaurants'], 404);
    }

    public function checkFavouriteRestaurant($customerID, $restaurantID){
        $exists = FavouriteRestaurant::where('customerID', $customerID)
            ->where('restaurantID', $restaurantID)
            ->exists();

        return response()->json(['isFavourite' => $exists], 200);
    }

}
