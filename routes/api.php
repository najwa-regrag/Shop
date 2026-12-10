<?php

use App\Http\Controllers\Api\CategoryApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
//use App\Http\Controllers\AuthController;
use Illuminate\Auth\Events\Login;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Auth\Events\Logout;

Route::middleware('auth:sanctum')->group(function () {
   
    Route::get('/user', function (Request $request) {
    return $request->user();
    });
    //Route::apiResource('products', ProductApiController::class);
    //Route::apiResource('categories', CategoryApiController::class);
    Route::post('/logout', [AuthController::class, 'logout']);

});

Route::post('/login',[AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

