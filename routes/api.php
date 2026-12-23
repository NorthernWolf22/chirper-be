<?php

// Defines API endpoints that the Next.js frontend will communicate with
// API routes automatically receive the /api URL prefix e.g. api/chirps

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChirpController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Retrieve authenticated user
Route::get('/user', function (Request $request): UserResource {
    return new UserResource($request->user());
})->middleware('auth:sanctum');

// Auth - register a new user
Route::post('/register', [AuthController::class, 'register']);

// Auth - login a user
Route::post('/login', [AuthController::class, 'login']);

// Auth - logout
// This middleware ensures that only an authenticated user can access the logout endpoint
// rejected users receive a 401, Unauthorised response
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');

// Chirps - retrieve paginated chirps
Route::get('/chirps', [ChirpController::class, 'index']);

// Chirps - retrieve an individual chirp
Route::get('/chirps/{chirp}', [ChirpController::class, 'show']);

// Chirps - create a chirp
// This middleware ensures that only an authenticated user can post to the chirps endpoint
// rejected users receive a 401, Unauthorised response
Route::post('/chirps', [ChirpController::class, 'store'])
    ->middleware('auth:sanctum');

// Chirps - update a chirp
// This middleware ensures that only an authenticated user can update a chirp post
// rejected users receive a 401, Unauthorised response
Route::put('/chirps/{chirp}', [ChirpController::class, 'update'])
    ->middleware('auth:sanctum');

// Chirps - delete a chirp
Route::delete('/chirps/{chirp}', [ChirpController::class, 'destroy'])
    ->middleware('auth:sanctum');











    // REQUEST LIFECYCLE
// Jane visits chirper app and registers herself as a new user, logs in and uses the site. She closes her browser and returns the following day.
// When she opens the browser the FE needs to establish if Jane is still authenticated before deciding what to display. e.g.
// Jane revisits chirper at localhost:3000 -> next begins to load
// next checks authentication by sending a get request to api/user, the request includes Jane's session cookie.
// Laravel middleware runs first, sanctum checks if the session belongs to an authenticated user.
// if it does it returns a json response with status 200 ok:
// {
//   "id": 2,
//   "name": "Jane Smith",
//   "email": "jane@example.com"
// }
//
// Next updates the UI -> because jane is authenticated it can she her as 'logged in' in the nav and she is able to view chirps etc.

// if a new unregistered user visits chirper for the first time next makes the same get request to api/user.
// Laravel middleware runs first, sanctum checks if the session belongs to an authenticated user.
// this user doesn't have a cookie to send in the request and the request does not pass sanctum's authentication check.
// returns 401, with json message with a value unauthenticated
// next can interpret the failed get request and show register view instead.
