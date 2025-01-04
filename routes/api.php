<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\PreferencesController;
use App\Http\Controllers\Customer\RestaurantController;
use App\Http\Controllers\Customer\FavouriteController;
use App\Http\Controllers\Customer\ReservationController;
use App\Http\Controllers\Customer\RecipeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/register', [CustomerController::class, 'register']);

Route::post('/getCustomerID', [CustomerController::class, 'getCustomerID']);

Route::get('/getCustomerInfo/{customerID}', [CustomerController::class, 'getCustomerInfo']);

Route::post('/updateCustomerInfo', [CustomerController::class, 'updateCustomerInfo']);

Route::post('/saveRecords', [CustomerController::class, 'saveRecords']);

Route::get('/getRecords/{customerID}', [CustomerController::class, 'getRecords']);

Route::post('/saveFeedback', [CustomerController::class, 'saveFeedback']);

Route::post('/saveGeneralPreferences', [PreferencesController::class, 'saveGeneralPreferences']);

Route::post('/saveExtendedPreferences', [PreferencesController::class, 'saveExtendedPreferences']);

Route::get('/getPreferences/{customerID}', [PreferencesController::class, 'getPreferences']);

Route::get('/getExtendedPreferences/{customerID}', [PreferencesController::class, 'getExtendedPreferences']);

Route::post('/updatePreferences', [PreferencesController::class, 'updatePreferences']);

Route::post('/updateExtendedPreferences', [PreferencesController::class, 'updateExtendedPreferences']);

Route::post('/calculateBMI/{customerID}', [PreferencesController::class, 'calculateBMI']);

Route::post('/updateBMI', [PreferencesController::class, 'updateBMI']);

Route::get('/getAllRestaurantInfo', [RestaurantController::class, 'getAllRestaurantInfo']);

Route::get('/searchRestaurant', [RestaurantController::class, 'searchRestaurant']);

Route::get('/getRestaurantInfoByID/{restaurantID}', [RestaurantController::class, 'getRestaurantInfoByID']);

Route::get('/getRestaurantMenu/{restaurantID}', [RestaurantController::class, 'getRestaurantMenu']);

Route::get('/getMenuInfoByID/{menuID}', [RestaurantController::class, 'getMenuInfoByID']);

Route::post('/saveReviewRating', [RestaurantController::class, 'saveReviewRating']);

Route::post('/checkReview', [RestaurantController::class, 'checkReview']);

Route::get('/getReviewRating/{restaurantID}', [RestaurantController::class, 'getReviewRating']);

Route::post('/getReviewRatingByID', [RestaurantController::class, 'getReviewRatingByID']);

Route::post('/updateReviewRating', [RestaurantController::class, 'updateReviewRating']);

Route::post('/deleteReviewRating', [RestaurantController::class, 'deleteReviewRating']);

Route::get('/calculateAverageRating/{restaurantID}', [RestaurantController::class, 'calculateAverageRating']);

Route::get('/countTotalReviews/{restaurantID}', [RestaurantController::class, 'countTotalReviews']);

Route::post('/recommendRestaurants', [RestaurantController::class, 'recommendRestaurants']);

Route::post('/addToFavouriteRestaurant', [FavouriteController::class, 'addToFavouriteRestaurant']);

Route::post('/removeFromFavouriteRestaurant', [FavouriteController::class, 'removeFromFavouriteRestaurant']);

Route::get('/getFavouriteRestaurants/{customerID}', [FavouriteController::class, 'getFavouriteRestaurants']);

Route::get('/checkFavouriteRestaurant/{customerID}/{restaurantID}', [FavouriteController::class, 'checkFavouriteRestaurant']);

Route::post('/addToFavouriteRecipe', [FavouriteController::class, 'addToFavouriteRecipe']);

Route::post('/removeFromFavouriteRecipe', [FavouriteController::class, 'removeFromFavouriteRecipe']);

Route::get('/getFavouriteRecipes/{customerID}', [FavouriteController::class, 'getFavouriteRecipes']);

Route::get('/checkFavouriteRecipe/{customerID}/{recipeID}', [FavouriteController::class, 'checkFavouriteRecipe']);

Route::post('/saveReservation', [ReservationController::class, 'saveReservation']);

Route::get('/getReservations/{customerID}', [ReservationController::class, 'getReservations']);

Route::post('/deleteReservation/{reservationID}', [ReservationController::class, 'deleteReservation']);

Route::post('/saveRecipe', [RecipeController::class, 'saveRecipe']);

Route::get('/getAllRecipeInfo', [RecipeController::class, 'getAllRecipeInfo']);

Route::get('/getRecipeInfoByID/{recipeID}', [RecipeController::class, 'getRecipeInfoByID']);

Route::get('/searchRecipe', [RecipeController::class, 'searchRecipe']);

Route::post('/deleteRecipe/{recipeID}', [RecipeController::class, 'deleteRecipe']);

Route::post('/recommendRecipes', [RecipeController::class, 'recommendRecipes']);



