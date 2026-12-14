
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DonationApiController;
use App\Http\Controllers\Api\AuthApiController;

// Public API routes
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'FoodShare API is working!',
        'application' => 'Food Donation Web Application',
    ]);
});

// Authentication routes
Route::post('/login', [AuthApiController::class, 'login']);

// Donation routes
Route::get('/donations', [DonationApiController::class, 'index']);
Route::get('/donations/{id}', [DonationApiController::class, 'show']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/profile', [AuthApiController::class, 'profile']);
});
