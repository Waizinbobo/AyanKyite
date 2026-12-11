<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TableReservationController;

// Admin Authentication routes
Route::prefix('api/admin')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/check-auth', [AuthController::class, 'checkAuth']);
});

// Test route for admin authentication
Route::get('/test-admin-auth', function() {
    return response()->json([
        'success' => true,
        'message' => 'Admin auth test route accessible',
        'session_id' => session()->getId(),
        'user' => \Illuminate\Support\Facades\Auth::user()
    ]);
});

// Protected Admin routes
Route::prefix('admin')->middleware('admin.auth')->group(function () {
    // Category routes
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    // Menu routes
    Route::get('/menus', [MenuController::class, 'index']);
    Route::post('/menus', [MenuController::class, 'store']);
    Route::get('/menus/{menu}', [MenuController::class, 'show']);
    Route::put('/menus/{menu}', [MenuController::class, 'update']);
    Route::delete('/menus/{menu}', [MenuController::class, 'destroy']);
    Route::get('/menus/categories/list', [MenuController::class, 'getCategories']);

    // Table routes
    Route::get('/tables', [TableController::class, 'index']);
    Route::post('/tables', [TableController::class, 'store']);
    Route::get('/tables/{table}', [TableController::class, 'show']);
    Route::put('/tables/{table}', [TableController::class, 'update']);
    Route::delete('/tables/{table}', [TableController::class, 'destroy']);
    Route::get('/tables/stats', [TableController::class, 'getStats']);
    Route::patch('/tables/{table}/status', [TableController::class, 'updateStatus']);

    // Blog routes
    Route::get('/blogs', [BlogController::class, 'index']);
    Route::post('/blogs', [BlogController::class, 'store']);
    Route::get('/blogs/{blog}', [BlogController::class, 'show']);
    Route::put('/blogs/{blog}', [BlogController::class, 'update']);
    Route::delete('/blogs/{blog}', [BlogController::class, 'destroy']);

    // Message routes
    Route::get('/messages', [MessageController::class, 'index']);
    Route::get('/messages/{message}', [MessageController::class, 'show']);
    Route::patch('/messages/{message}/read', [MessageController::class, 'markAsRead']);
    Route::patch('/messages/{message}/testimonial', [MessageController::class, 'markAsTestimonial']);
    Route::delete('/messages/{message}', [MessageController::class, 'destroy']);

    // User management routes
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::put('/users/{user}', [UserController::class, 'update']);
    Route::delete('/users/{user}', [UserController::class, 'destroy']);

    // Table Reservation management routes (Admin)
    Route::get('/reservations', [TableReservationController::class, 'index']);
    Route::get('/reservations/stats', [TableReservationController::class, 'getStats']);
    Route::get('/reservations/{reservation}', [TableReservationController::class, 'show']);
    Route::put('/reservations/{reservation}', [TableReservationController::class, 'update']);
    Route::delete('/reservations/{reservation}', [TableReservationController::class, 'destroy']);
    Route::patch('/reservations/{reservation}/confirm', [TableReservationController::class, 'confirmReservation']);
});



// User Authentication routes
Route::post('/register-user', [AuthController::class, 'directRegister']);
Route::post('/check-user-login', [AuthController::class, 'checkUserLogin']);



// Page routes with data
Route::get('/menu-data', [PageController::class, 'getMenuData']);



// Serve Vue app for all routes (handles client-side routing)
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');
