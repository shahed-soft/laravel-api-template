<?php

use App\Http\Controllers\APi\V1\AuthController;
use Illuminate\Support\Facades\Route;


Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('auth/user', [AuthController::class, 'getAuthUser'])->middleware('auth:sanctum');
