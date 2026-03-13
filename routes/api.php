<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\UserActionController;
use App\Http\Controllers\Api\UserFileController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register'])
        ->middleware('throttle:auth-register');

    Route::post('/auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:auth-login');

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/profile', [ProfileController::class, 'show']);
        Route::get('/actions', [UserActionController::class, 'index']);

        Route::patch('/profile', [ProfileController::class, 'update'])
            ->middleware('throttle:profile-write');

        Route::delete('/profile', [ProfileController::class, 'destroy'])
            ->middleware('throttle:profile-write');

        Route::post('/files', [UserFileController::class, 'store'])
            ->middleware('throttle:file-upload');
    });
});
