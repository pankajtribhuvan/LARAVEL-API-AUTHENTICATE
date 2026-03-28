<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

*/
// Get all registrations
Route::get('/registrations', [RegistrationController::class, 'index']);

// Save a new registration
Route::post('/registrations', [RegistrationController::class, 'store']);

// Delete a registration by ID
Route::delete('/registrations/{id}', [RegistrationController::class, 'destroy']);

// Update a registration by ID
Route::put('/registrations/{id}', [RegistrationController::class, 'update']);

// Get single registration by ID
Route::get('/registrations/{id}', [RegistrationController::class, 'show']);