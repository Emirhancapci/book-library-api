<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthorController;

Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('register', [AuthController::class, 'register'])->name('register');


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::prefix('v1')->group(function () {
    // Public
    Route::get('authors/popular', [AuthorController::class, 'popular'])->name('authors.popular');
    Route::apiResource('authors', AuthorController::class)->only(['index', 'show']);

    // Protected
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('authors', AuthorController::class)->only(['store', 'update', 'destroy']);
    });
});
