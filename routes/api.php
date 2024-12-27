<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\PreferencesController;
use App\Http\Controllers\Customer\RestaurantController;
use App\Http\Controllers\Customer\FavouriteController;
use App\Http\Controllers\Customer\ReservationController;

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

Route::post('/saveReviewRating', [RestaurantController::class, 'saveReviewRating']);

Route::post('/checkReview', [RestaurantController::class, 'checkReview']);

Route::get('/getReviewRating/{restaurantID}', [RestaurantController::class, 'getReviewRating']);

Route::post('/getReviewRatingByID', [RestaurantController::class, 'getReviewRatingByID']);

Route::post('/updateReviewRating', [RestaurantController::class, 'updateReviewRating']);

Route::post('/deleteReviewRating', [RestaurantController::class, 'deleteReviewRating']);

Route::get('/calculateAverageRating/{restaurantID}', [RestaurantController::class, 'calculateAverageRating']);

Route::get('/countTotalReviews/{restaurantID}', [RestaurantController::class, 'countTotalReviews']);

Route::post('/addToFavouriteRestaurant', [FavouriteController::class, 'addToFavouriteRestaurant']);

Route::post('/removeFromFavouriteRestaurant', [FavouriteController::class, 'removeFromFavouriteRestaurant']);

Route::get('/getFavouriteRestaurants/{customerID}', [FavouriteController::class, 'getFavouriteRestaurants']);

Route::get('/checkFavouriteRestaurant/{customerID}/{restaurantID}', [FavouriteController::class, 'checkFavouriteRestaurant']);

Route::post('/saveReservation', [ReservationController::class, 'saveReservation']);

Route::get('/getReservations/{customerID}', [ReservationController::class, 'getReservations']);

Route::post('/deleteReservation/{reservationID}', [ReservationController::class, 'deleteReservation']);

Route::post('/saveFeedback', [CustomerController::class, 'saveFeedback']);
