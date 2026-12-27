<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LockerStationController;
use App\Http\Controllers\Api\ParcelController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require Bearer token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Locker Stations (any logged-in user can view)
    Route::get('/stations', [LockerStationController::class, 'index']);
    Route::get('/stations/{lockerStation}', [LockerStationController::class, 'show']);
    Route::get('/compartments/vacant', [ParcelController::class, 'vacantCompartments']);

    // Parcels (general)
    Route::get('/parcels', [ParcelController::class, 'index']);
    Route::post('/parcels/{parcel}/collect', [ParcelController::class, 'collect']);

    // Deposit restricted to courier, mailroom_staff, or admin
    Route::post('/parcels/deposit', [ParcelController::class, 'deposit'])
        ->middleware(RoleMiddleware::class . ':courier,mailroom_staff,admin');

    // Recipient-only actions (UC-6 & UC-7)
    Route::middleware(RoleMiddleware::class . ':recipient')->group(function () {
        Route::post('/parcels/{parcel}/extend', [ParcelController::class, 'extend']);
        Route::post('/parcels/{parcel}/delegate', [ParcelController::class, 'delegate']);
    });

    // Admin & Mailroom Staff actions (UC-9, UC-8 & UC-10)
    Route::middleware(RoleMiddleware::class . ':admin,mailroom_staff')->group(function () {
        Route::get('/parcels/overdue', [ParcelController::class, 'overdue']);
        Route::post('/parcels/{parcel}/move-to-vault', [ParcelController::class, 'moveToVault']);
        Route::get('/admin/analytics', [AdminController::class, 'analytics']);
        Route::patch('/admin/compartments/{compartment}/status', [AdminController::class, 'updateCompartmentStatus']);
    });

    // Admin-only actions (UC-8)
    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::post('/admin/stations', [AdminController::class, 'storeStation']);
        Route::delete('/admin/stations/{station}', [AdminController::class, 'destroyStation']);
    });
});