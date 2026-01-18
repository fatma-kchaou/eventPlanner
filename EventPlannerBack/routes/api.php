<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

use Illuminate\Support\Facades\Route;


Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{id}', [EventController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);


Route::middleware('auth:api')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/update-profile', [ProfileController::class, 'updateProfile']);

    
    Route::post('/events/{id}/register', [RegistrationController::class, 'store']);
    Route::delete('/events/{id}/unregister', [RegistrationController::class, 'destroy']);
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations']);
    Route::get('/registrations/{id}', [RegistrationController::class, 'show']); 

    Route::middleware('admin')->group(function () {
        
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::match(['put', 'patch'], '/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        Route::post('/events', [EventController::class, 'store']);
        Route::match(['put', 'patch'], '/events/{id}', [EventController::class, 'update']);
        Route::delete('/events/{id}', [EventController::class, 'destroy']);
        Route::put('/events/{id}/archive', [EventController::class, 'archive']);

        Route::get('/registrations', [RegistrationController::class, 'index']);
        Route::delete('/registrations/{id}', [RegistrationController::class, 'destroy']);
        
        Route::get('/admin/users/{userId}/registrations', [RegistrationController::class, 'userRegistrations']);
        Route::get('/admin/events/{eventId}/registrations', [RegistrationController::class, 'eventRegistrations']);
        Route::get('/dashboard', [DashboardController::class, 'index']);
    });
});