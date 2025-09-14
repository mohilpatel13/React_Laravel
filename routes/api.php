<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::post('/save-user', [UserController::class, 'saveUser']);
Route::post('/fetch-user', [UserController::class, 'fetchUser']);
// Route::get('/fetch-user-Details', [UserController::class, 'fetchuserFullDetails']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
