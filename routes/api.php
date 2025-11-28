<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
});

Route::get('categories', [CategoryController::class, 'index']);
Route::apiResource('products', ProductController::class)->except(['create', 'edit']);

Route::get('/ping', fn () => ['success' => true, 'message' => 'pong']);

