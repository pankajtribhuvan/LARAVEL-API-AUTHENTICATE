<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\UserAuthController;

/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

*/
/* 
// BELOW API HAVE NO AUTHENTICATION - WITHOUT TOKEN ANYONE CAN ACCESS THESE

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

*/


// --------- Below api for sanctum token generation ------
// WE CREATE TOKEN IN /login and /signup PAGES - if token generated then allow visit to above api ,
// this is called as API authentications.

// login route
Route::post('/login', [UserAuthController::class, 'login']);

// signup route
Route::post('/signup', [UserAuthController::class, 'signup']);


// Now we want to allow user if he login or signup (TOKEN GENERATED) -> 
// THEN AND ONLY THEN below API accessible

Route::group(['middleware'=>"auth:sanctum"],function(){
// Get all registrations
Route::get('/registrations', [RegistrationController::class, 'index']);
// Save a new registration
Route::post('/registrations', [RegistrationController::class, 'store']);
});

// first middleware work and check user found or not if not then go to login below code work.
Route::get('/login', [UserAuthController::class, 'login'])->name('login');