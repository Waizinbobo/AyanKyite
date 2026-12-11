<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\TableReservationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailVerificationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Order routes (no CSRF protection needed)
Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders/{order}', [OrderController::class, 'show']);
Route::get('/users/{user}/orders', [OrderController::class, 'getUserOrders']);
Route::patch('/orders/{orderId}/status', [OrderController::class, 'updateStatus']);
Route::post('/orders/{orderId}/confirm', [OrderController::class, 'confirmOrder']);
Route::post('/orders/{orderId}/cancel', [OrderController::class, 'cancelOrder']);

// Public API routes for frontend
Route::get('/menu-items', [MenuController::class, 'getPublicMenuItems']);
Route::get('/categories', [CategoryController::class, 'getPublicCategories']);

// User authentication routes
Route::post('/login', [AuthController::class, 'userLogin']);
Route::post('/register', [AuthController::class, 'userRegister']);

// Table Reservation routes
Route::post('/reservations', [TableReservationController::class, 'store']);
Route::get('/reservations/available-tables', [TableReservationController::class, 'getAvailableTables']);
Route::get('/reservations/user/{user_id}', [TableReservationController::class, 'getUserReservations']);
Route::patch('/reservations/{reservation}/cancel', [TableReservationController::class, 'cancelReservation']);

// Blog routes
Route::get('/blogs', [BlogController::class, 'getPublicBlogs']);
Route::get('/blogs/{slug}', [BlogController::class, 'getPublicBlog']);

// Contact message routes
Route::post('/contact', [MessageController::class, 'store']);
Route::get('/testimonials', [MessageController::class, 'getTestimonials']);

// Search routes
Route::get('/search', [MenuController::class, 'search']);

// User profile routes
Route::get('/user-profile/{user}', [UserController::class, 'getUserProfile']);
Route::post('/update-user-profile/{user}', [UserController::class, 'updateUserProfile']);
Route::post('/change-user-password/{user}', [UserController::class, 'changeUserPassword']);

// Direct database routes
Route::post('/register-user', [AuthController::class, 'directRegister']);
Route::post('/check-user-login', [AuthController::class, 'checkUserLogin']);

// Dashboard routes
Route::get('/dashboard/stats', [DashboardController::class, 'getStats']);

// Email verification routes
Route::post('/email/send-otp', [EmailVerificationController::class, 'sendOTP']);
Route::post('/email/verify-otp', [EmailVerificationController::class, 'verifyOTP']);
Route::post('/email/resend-otp', [EmailVerificationController::class, 'resendOTP']);
Route::get('/email/check-verification/{email}', [EmailVerificationController::class, 'checkVerification']);
