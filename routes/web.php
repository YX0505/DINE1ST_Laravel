<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

use App\Http\Controllers\Auth\LoginRoleController;

Route::get('login', [LoginRoleController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginRoleController::class, 'login']);

use App\Http\Controllers\Auth\RegisterRoleController;

Route::get('register', [RegisterRoleController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterRoleController::class, 'register']);


Route::group(['middleware' => 'auth:admin'], function () {

    Route::get('/admin/adminDashboard', 
        [App\Http\Controllers\AdminController::class, 'adminDashboard'])
        ->name('adminDashboard');

    Route::get('/admin/customer', 
        [App\Http\Controllers\AdminController::class, 'customersIndex'])
        ->name('customer');

    Route::get('/admin/searchCustomer',
        [App\Http\Controllers\AdminController::class, 'searchCustomer'])
        ->name('searchCustomer');

    Route::get('/admin/editCustomerInfo/{id}',
        [App\Http\Controllers\AdminController::class,'editCustomerInfo'])
        ->name('editCustomerInfo');

    Route::post('/admin/editCustomerInfo',
        [App\Http\Controllers\AdminController::class,'updateCustomerInfo'])
        ->name('updateCustomerInfo');

    Route::get('/admin/restaurant', 
        [App\Http\Controllers\AdminController::class, 'restaurantIndex'])
        ->name('restaurant');
    
    Route::get('/admin/restaurantOwner', 
        [App\Http\Controllers\AdminController::class, 'restaurantOwnerIndex'])
        ->name('restaurantOwner');

    Route::get('/admin/content', function () {
        return view('admin.content');})->name('content');
    
    Route::get('/admin/customerAnalytics', function () {
        return view('admin.customerAnalytics');})->name('customerAnalytics');
    
    Route::get('/admin/restaurantAnalytics', function () {
        return view('admin.restaurantAnalytics');})->name('restaurantAnalytics');
    
    Route::get('/admin/feedback', 
        [App\Http\Controllers\AdminController::class, 'showFeedback'])
        ->name('feedback');
});

Route::group(['middleware' => 'auth:restaurantOwner'], function () {
    Route::get('/restaurantOwner/restaurantOwnerDashboard', function () {
        return view('restaurantOwner.restaurantOwnerDashboard');})->name('restaurantOwnerDashboard');

    Route::get('/restaurantOwner/addRestaurantInfo', function () {
        return view('restaurantOwner.addRestaurantInfo');})->name('addRestaurantInfo');
        
    Route::post('/restaurantOwner/addRestaurantInfo', 
        [App\Http\Controllers\restaurantOwnerController::class, 'addRestaurantInfo'])
        ->name('addRestaurantInfo');

    Route::get('/restaurantOwner/restaurantInfo', 
        [App\Http\Controllers\restaurantOwnerController::class, 'showRestaurantInfo'])
        ->name('restaurantInfo');

    Route::get('/restaurantOwner/editRestaurantInfo/{id}',
        [App\Http\Controllers\restaurantOwnerController::class,'editRestaurantInfo'])
        ->name('editRestaurantInfo');

    Route::post('/restaurantOwner/editRestaurantInfo',
        [App\Http\Controllers\restaurantOwnerController::class,'updateRestaurantInfo'])
        ->name('updateRestaurantInfo');

    Route::get('/restaurantOwner/addMenu', function () {
        return view('restaurantOwner.addMenu');})->name('addMenu');
        
    Route::post('/restaurantOwner/addMenu', 
        [App\Http\Controllers\restaurantOwnerController::class, 'addMenu'])
        ->name('addMenu');

    Route::get('/restaurantOwner/menu', 
        [App\Http\Controllers\restaurantOwnerController::class, 'showMenu'])
        ->name('menu');

    Route::get('/restaurantOwner/editMenu/{id}',
        [App\Http\Controllers\restaurantOwnerController::class,'editMenu'])
        ->name('editMenu');

    Route::post('/restaurantOwner/editMenu',
        [App\Http\Controllers\restaurantOwnerController::class,'updateMenu'])
        ->name('updateMenu');

    Route::get('/restaurantOwner/deleteMenu/{id}',
        [App\Http\Controllers\restaurantOwnerController::class,'deleteMenu'])
        ->name('deleteMenu');

    Route::get('/restaurantOwner/reservation', function () {
        return view('restaurantOwner.reservation');})->name('reservation');

    Route::get('/restaurantOwner/reviewRating', function () {
        return view('restaurantOwner.reviewRating');})->name('reviewRating');
});