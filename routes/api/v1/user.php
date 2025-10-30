<?php


use App\Http\Controllers\APi\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth:sanctum'], function () {
   Route::get('user/data', [UserController::class, 'getData']);
   Route::post('user/create', [UserController::class, 'createUser']);
   Route::delete('user/{user}', [UserController::class, 'deleteUser']);
});
