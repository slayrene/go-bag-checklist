<?php

use App\Http\Controllers\api\v1\CategoryController;
use App\Http\Controllers\api\v1\ItemController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::controller(CategoryController::class)->group(function () {
        Route::get('/categories', 'index');
        Route::post('/categories', 'store');
        Route::get('/categories/{id}', 'show');
        Route::put('/categories/{id}', 'update');
        Route::delete('/categories/{id}', 'destroy');
    });

    Route::controller(ItemController::class)->group(function () {
        Route::get('/items', 'index');
        Route::post('/items', 'store');
        Route::get('/items/{id}', 'show');
        Route::put('/items/{id}', 'update');
        Route::delete('/items/{id}', 'destroy');
    });
});