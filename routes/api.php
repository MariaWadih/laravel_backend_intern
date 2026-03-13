<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\VehicleCategoryController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\InsurancePlanController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\MaintenanceRecordController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::prefix('v1')->group(function () {
    // Public routes
    Route::middleware('throttle:6,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    });

    Route::get('/vehicles', [VehicleController::class, 'index']);
    Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show']);
    Route::get('/categories', [VehicleCategoryController::class, 'index']);
    Route::get('/locations', [LocationController::class, 'index']);
    Route::get('/insurance-plans', [InsurancePlanController::class, 'index']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // Admin only routes
        Route::middleware('can:admin-only')->group(function() {
            Route::apiResource('vehicles', VehicleController::class)->except(['index', 'show']);
            Route::apiResource('categories', VehicleCategoryController::class)->except(['index']);
            Route::apiResource('locations', LocationController::class)->except(['index']);
            Route::apiResource('insurance-plans', InsurancePlanController::class)->except(['index']);
            Route::apiResource('maintenance-records', MaintenanceRecordController::class);
            Route::get('/admin/payments', [PaymentController::class, 'index']);
        });

        Route::apiResource('reservations', ReservationController::class)->except(['destroy']);
        Route::apiResource('payments', PaymentController::class)->only(['index', 'store', 'show']);
    });
});
