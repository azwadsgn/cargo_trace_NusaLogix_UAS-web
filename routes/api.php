<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\CarrierController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ExceptionController;

/*
|--------------------------------------------------------------------------
| REST API Routes (CargoTrace / NusaLogix)
|--------------------------------------------------------------------------
| Sesuai Kisi-Kisi & Ketentuan UAS Web Programming 2 (Slide 12 & 13)
| Dilindungi Token Authentication (Laravel Sanctum) & Role-Based Authorization
*/

// 1. Authentication Endpoints
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Protected Endpoints (Bearer Token Required)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Shipments CRUD & Tracking
    Route::get('/shipments', [ShipmentController::class, 'index']);
    Route::post('/shipments', [ShipmentController::class, 'store']);
    Route::get('/shipments/{id}', [ShipmentController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{id}', [ShipmentController::class, 'update']);
    Route::delete('/shipments/{id}', [ShipmentController::class, 'destroy']);
    Route::get('/shipments/{id}/tracking', [ShipmentController::class, 'tracking']);
    Route::post('/shipments/{id}/tracking', [ShipmentController::class, 'storeTracking']);

    // Related Resources: Carriers & Locations
    Route::get('/carriers', [CarrierController::class, 'index']);
    Route::post('/carriers', [CarrierController::class, 'store']);
    Route::get('/locations', [LocationController::class, 'index']);
    Route::post('/locations', [LocationController::class, 'store']);

    // Exceptions Management
    Route::get('/shipments/{id}/exceptions', [ExceptionController::class, 'index']);
    Route::post('/shipments/{id}/exceptions', [ExceptionController::class, 'store']);
    Route::patch('/exceptions/{id}', [ExceptionController::class, 'updateStatus']);
});
