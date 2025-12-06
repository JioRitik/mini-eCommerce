<?php

use App\Http\Controllers\API\V1\Auth\AuthController;
use App\Http\Controllers\API\V1\Auth\SocialAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API v1 – Authentication
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {

    // Public endpoints
    Route::get('check',[AuthController::class,'checkApi']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('social/login', [SocialAuthController::class, 'login']);

    // Protected endpoints
    Route::middleware('auth.jwt')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});
