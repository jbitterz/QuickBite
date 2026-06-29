<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Restaurant\RestaurantController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Rider\RiderController;




// Landing page
Route::get('/', function () {
    return view('landingpage');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registration
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Dashboard (all roles go through this, controller handles role views)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');

//Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});



// Customer Routes
Route::get('/restaurants', [CustomerController::class, 'restaurants'])->name('customer.restaurants');

Route::get('/dashboard/customer', [DashboardController::class, 'customerDashboard'])
    ->name('customer.dashboard');
Route::get('/restaurant/{id}/menu', [CustomerController::class, 'viewMenu'])->name('customer.restaurant.menu');
Route::get('/customer/order/{order}/update', [CustomerController::class, 'updateOrder'])
    ->name('customer.order.update');


// Cart Routes
Route::prefix('cart')->middleware('auth')->group(function() {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add/{menuItemId}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/update/{cartId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/remove/{cartId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [CartController::class, 'showCheckout'])->name('checkout.show');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CartController::class, 'showConfirmation'])->name('checkout.success'); // Show confirmation
});


// Restaurant Dashboard (protected by auth)
Route::middleware('auth')->group(function () {

    // Show Restaurant Dashboard
    Route::get('/restaurant/dashboard', [RestaurantController::class, 'dashboard'])->name('restaurant.dashboard');

    // Menu Items
    Route::get('/restaurant/additem', [RestaurantController::class, 'addItem'])->name('restaurant.additem'); // Show Add Item form
    Route::post('/restaurant/storeitem', [RestaurantController::class, 'storeItem'])->name('restaurant.storeitem'); // Store new item
    Route::get('/restaurant/edititem/{id}', [RestaurantController::class, 'editItem'])->name('restaurant.edititem'); // Edit item form
    Route::put('/restaurant/updateitem/{id}', [RestaurantController::class, 'updateItem'])->name('restaurant.updateitem'); // Update item
    Route::delete('/restaurant/deleteitem/{id}', [RestaurantController::class, 'deleteItem'])->name('restaurant.deleteitem'); // Delete item
    Route::post('/restaurant/confirm/{id}', [RestaurantController::class, 'confirmOrder'])->name('restaurant.confirm');


    // Optional: List all menu items (if separate from dashboard)
    Route::get('/restaurant/menu', [RestaurantController::class, 'menu'])->name('restaurant.menu');

    Route::get('/restaurant/reports', [RestaurantController::class, 'showReports'])->name('restaurant.reports');
});

// Rider Routes
Route::middleware('auth')->group(function () {
    Route::post('/rider/accept/{order}', [RiderController::class, 'acceptOrder'])->name('rider.accept');
    Route::post('/rider/order/{order}/update-status', [RiderController::class, 'updateStatus'])
    ->name('rider.updateStatus');
    Route::post('/rider/update-status/{order}', [RiderController::class, 'updateStatus'])->name('rider.updateStatus');

});

