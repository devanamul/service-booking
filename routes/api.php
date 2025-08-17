<?php

use App\Http\Controllers\Api\Auth\UserController;
use App\Http\Controllers\Api\Service\BookingController;
use App\Http\Controllers\Api\Service\ServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [UserController::class, 'logout']);
});

// Customer and Admin accessible routes
Route::middleware(['auth:sanctum', 'ability:customer,admin'])->group(function () {
    Route::get('/services', [ServiceController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings', [BookingController::class, 'index']);
});

// Admin-only routes
Route::middleware(['auth:sanctum', 'ability:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::patch('/users/{user}/status', [UserController::class, 'changeStatus']);
    Route::post('/services', [ServiceController::class, 'store']);
    Route::put('/services/{service}', [ServiceController::class, 'update']);
    Route::delete('/services/{service}', [ServiceController::class, 'destroy']);
    Route::get('/admin/bookings', [BookingController::class, 'allBookings']);
});


