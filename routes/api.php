<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;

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

Route::post('/saveGeneralPreferences', [CustomerController::class, 'saveGeneralPreferences']);

Route::post('/saveExtendedPreferences', [CustomerController::class, 'saveExtendedPreferences']);

Route::get('/getPreferences/{customerID}', [CustomerController::class, 'getPreferences']);

Route::get('/getExtendedPreferences/{customerID}', [CustomerController::class, 'getExtendedPreferences']);

Route::post('/updatePreferences', [CustomerController::class, 'updatePreferences']);

Route::post('/updateExtendedPreferences', [CustomerController::class, 'updateExtendedPreferences']);

Route::post('/calculateBMI/{customerID}', [CustomerController::class, 'calculateBMI']);

Route::post('/getNutritionSuggestions/{customerID}', [CustomerController::class, 'getNutritionSuggestions']);

Route::post('/updateBMI', [CustomerController::class, 'updateBMI']);

Route::get('/getAllRestaurantInfo', [CustomerController::class, 'getAllRestaurantInfo']);

Route::get('/searchRestaurant', [CustomerController::class, 'searchRestaurant']);

Route::get('/getRestaurantInfoByID/{restaurantID}', [CustomerController::class, 'getRestaurantInfoByID']);

Route::post('/checkReview', [CustomerController::class, 'checkReview']);

Route::get('/getRestaurantMenu/{restaurantID}', [CustomerController::class, 'getRestaurantMenu']);

Route::post('/saveReviewRating', [CustomerController::class, 'saveReviewRating']);

Route::get('/getReviewRating/{restaurantID}', [CustomerController::class, 'getReviewRating']);

Route::post('/getReviewRatingByID', [CustomerController::class, 'getReviewRatingByID']);

Route::post('/updateReviewRating', [CustomerController::class, 'updateReviewRating']);

Route::post('/deleteReviewRating', [CustomerController::class, 'deleteReviewRating']);

Route::get('/calculateAverageRating/{restaurantID}', [CustomerController::class, 'calculateAverageRating']);

Route::get('/countTotalReviews/{restaurantID}', [CustomerController::class, 'countTotalReviews']);

Route::post('/addToFavouriteRestaurant', [CustomerController::class, 'addToFavouriteRestaurant']);

Route::post('/removeFromFavouriteRestaurant', [CustomerController::class, 'removeFromFavouriteRestaurant']);

Route::get('/getFavouriteRestaurants/{customerID}', [CustomerController::class, 'getFavouriteRestaurants']);

Route::post('/saveFeedback', [CustomerController::class, 'saveFeedback']);

