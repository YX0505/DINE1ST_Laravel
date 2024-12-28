<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginRoleController;
use App\Http\Controllers\Auth\RegisterRoleController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\RestaurantOwner\restaurantOwnerController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/login', [LoginRoleController::class, 'showLoginForm'])->name('login');

Route::post('/login', [LoginRoleController::class, 'login']);

Route::get('/register', [RegisterRoleController::class, 'showRegistrationForm'])->name('register');

Route::post('/register', [RegisterRoleController::class, 'register']);

Route::group(['middleware' => 'auth:admin'], function () {

    Route::get('/admin/adminDashboard', 
        [AdminController::class, 'adminDashboard'])
        ->name('adminDashboard');

    Route::get('/admin/customer', 
        [AdminController::class, 'customersIndex'])
        ->name('customer');

    Route::post('/admin/searchCustomer',
        [AdminController::class, 'searchCustomer'])
        ->name('searchCustomer');

    Route::get('/admin/editCustomerInfo/{id}',
        [AdminController::class,'editCustomerInfo'])
        ->name('editCustomerInfo');

    Route::post('/admin/editCustomerInfo',
        [AdminController::class,'updateCustomerInfo'])
        ->name('updateCustomerInfo');

    Route::get('/admin/deleteCustomer/{id}',
        [AdminController::class,'deleteCustomer'])
        ->name('deleteCustomer');

    Route::get('/admin/restaurant', 
        [AdminController::class, 'restaurantIndex'])
        ->name('restaurant');

    Route::post('/admin/searchRestaurant',
        [AdminController::class, 'searchRestaurant'])
        ->name('searchRestaurant');

    Route::get('/admin/editRestaurantInfo/{id}',
        [AdminController::class,'editRestaurantInfo'])
        ->name('adminEditRestaurantInfo');

    Route::post('/admin/editRestaurantInfo',
        [AdminController::class,'updateRestaurantInfo'])
        ->name('adminUpdateRestaurantInfo');

    Route::get('/admin/deleteRestaurant/{id}',
        [AdminController::class,'deleteRestaurant'])
        ->name('adminDeleteRestaurant');

    Route::get('/admin/restaurantOwner', 
        [AdminController::class, 'restaurantOwnerIndex'])
        ->name('restaurantOwner');

    Route::post('/admin/searchOwner',
        [AdminController::class, 'searchOwner'])
        ->name('searchOwner');

    Route::get('/admin/editOwnerInfo/{id}',
        [AdminController::class,'editOwnerInfo'])
        ->name('editOwnerInfo');

    Route::post('/admin/editOwnerInfo',
        [AdminController::class,'updateOwnerInfo'])
        ->name('updateOwnerInfo');

    Route::get('/admin/deleteOwner/{id}',
        [AdminController::class,'deleteOwner'])
        ->name('deleteOwner');
       
    Route::get('/admin/content', 
        [AdminController::class, 'showReviewRating'])
        ->name('content');
    
     Route::post('/admin/searchContent',
        [AdminController::class, 'searchContent'])
        ->name('searchContent');

    Route::get('/admin/deleteReviewRating/{id}',
        [AdminController::class,'deleteReviewRating'])
        ->name('deleteReviewRating');
    
    Route::get('/admin/userAnalytics', 
        [AdminController::class, 'userAnalytics'])
        ->name('userAnalytics');

    Route::get('/admin/restaurantAnalytics', 
        [AdminController::class, 'restaurantAnalytics'])
        ->name('restaurantAnalytics');
    
    Route::get('/admin/feedback', 
        [AdminController::class, 'showFeedback'])
        ->name('feedback');

    Route::post('/admin/searchFeedback',
        [AdminController::class, 'searchFeedback'])
        ->name('searchFeedback');

    Route::post('/admin/feedback/update', 
        [AdminController::class, 'updateStatus'])
        ->name('updateStatus');
});

Route::group(['middleware' => 'auth:restaurantOwner'], function () {
    Route::get('/restaurantOwner/restaurantOwnerDashboard', 
        [restaurantOwnerController::class, 'restaurantOwnerDashboard'])
        ->name('restaurantOwnerDashboard');

    Route::get('/restaurantOwner/addRestaurantInfo', function () {
        return view('restaurantOwner.addRestaurantInfo');})->name('addRestaurantInfo');
        
    Route::post('/restaurantOwner/addRestaurantInfo', 
        [restaurantOwnerController::class, 'addRestaurantInfo'])
        ->name('addRestaurantInfo');

    Route::get('/restaurantOwner/restaurantInfo', 
        [restaurantOwnerController::class, 'showRestaurantInfo'])
        ->name('restaurantInfo');

    Route::get('/restaurantOwner/editRestaurantInfo/{id}',
        [restaurantOwnerController::class,'editRestaurantInfo'])
        ->name('editRestaurantInfo');

    Route::post('/restaurantOwner/editRestaurantInfo',
        [restaurantOwnerController::class,'updateRestaurantInfo'])
        ->name('updateRestaurantInfo');

    Route::get('/restaurantOwner/addMenu', function () {
        return view('restaurantOwner.addMenu');})->name('addMenu');
        
    Route::post('/restaurantOwner/addMenu', 
        [restaurantOwnerController::class, 'addMenu'])
        ->name('addMenu');

    Route::post('/restaurantOwner/searchMenu',
        [restaurantOwnerController::class, 'searchMenu'])
        ->name('searchMenu');

    Route::get('/restaurantOwner/menu', 
        [restaurantOwnerController::class, 'showMenu'])
        ->name('menu');

    Route::get('/restaurantOwner/editMenu/{id}',
        [restaurantOwnerController::class,'editMenu'])
        ->name('editMenu');

    Route::post('/restaurantOwner/editMenu',
        [restaurantOwnerController::class,'updateMenu'])
        ->name('updateMenu');

    Route::get('/restaurantOwner/deleteMenu/{id}',
        [restaurantOwnerController::class,'deleteMenu'])
        ->name('deleteMenu');

    Route::get('/restaurantOwner/reservation', 
        [restaurantOwnerController::class, 'showReservation'])
        ->name('reservation');
    
    Route::post('/restaurantOwner/searchReservation',
        [restaurantOwnerController::class, 'searchReservation'])
        ->name('searchReservation');

    Route::get('/restaurantOwner/reviewRating', 
        [restaurantOwnerController::class, 'showReviewRating'])
        ->name('reviewRating');

    Route::post('/admin/searchReviewRating',
        [restaurantOwnerController::class, 'searchReviewRating'])
        ->name('searchReviewRating');

    Route::post('/restaurantOwner/reservation/update', 
        [restaurantOwnerController::class, 'updateStatus'])
        ->name('updateStatus');

});