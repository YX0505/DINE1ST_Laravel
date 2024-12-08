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

Route::post('/register', [AdminController::class, 'register']);

Route::get('/customers', [AdminController::class, 'index']);

Route::get('/customersCalculation', [AdminController::class, 'customersCalculation']);

// Route::get('/total-customers', [AdminController::class, 'totalCustomers']);

Route::post('/saveGeneralPreferences', [CustomerController::class, 'saveGeneralPreferences']);

Route::post('/saveExtendedPreferences', [CustomerController::class, 'saveExtendedPreferences']);

Route::get('/getPreferences/{customerID}', [CustomerController::class, 'getPreferences']);

Route::post('/getCustomerID', [CustomerController::class, 'getCustomerID']);

Route::post('/calculateBMI/{customerID}', [CustomerController::class, 'calculateBMI']);

Route::post('/getNutritionSuggestions/{customerID}', [CustomerController::class, 'getNutritionSuggestions']);

Route::post('/updateBMI', [CustomerController::class, 'updateBMI']);

Route::post('/saveFeedback', [CustomerController::class, 'saveFeedback']);
