<?php

use App\Http\Controllers\api\v1\CategoryController;
use App\Http\Controllers\api\v1\DivisionController;
use App\Http\Controllers\api\v1\GobagController;
use App\Http\Controllers\api\v1\ItemController;
use App\Http\Controllers\api\v1\PermissionController;
use App\Http\Controllers\api\v1\RoleController;
use App\Http\Controllers\api\v1\SemesterController;
use App\Http\Controllers\api\v1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    //Public routes
    Route::controller(UserController::class)->group(function () {
        Route::get('/auth/azure/redirect', 'redirectToAzure');
        Route::get('/auth/azure/callback', 'handleAzureCallback');
    });


    //Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::controller(UserController::class)->group(function () {
            Route::post('/auth/logout', 'logout');
            Route::get('/auth/me', 'me');
            Route::get('/users', 'index');
            Route::get('/users/{id}', 'show');
            Route::get('/users/gobags/{id}', 'gobags');
            Route::delete('/users/{id}', 'delete');
        });

        Route::controller(CategoryController::class)->group(function () {
            Route::get('/categories', 'index');
            Route::post('/categories', 'store');
            Route::get('/categories/{id}', 'show');
            Route::put('/categories/{id}', 'update');
            Route::delete('/categories/{id}', 'destroy');
        });

        Route::controller(GobagController::class)->group(function () {
            Route::get('/gobags', 'index');
            Route::get('/gobags/validated', 'validatedGobags');
            Route::get('/gobags/pending-count', 'getCount');
            Route::get('/gobags/{id}', 'show');
            Route::get('/gobags/user/{id}', 'userGobags');
            Route::post('/gobags', 'store');
            Route::put('/gobags/validate/{id}', 'validateGobag');
            Route::delete('/gobags/{id}', 'delete');
        });

        Route::controller(ItemController::class)->group(function () {
            Route::get('/items', 'index');
            Route::post('/items', 'store');
            Route::get('/items/{id}', 'show');
            Route::put('/items/{id}', 'update');
            Route::delete('/items/{id}', 'destroy');
        });

        Route::controller(DivisionController::class)->group(function () {
            Route::get('/divisions', 'index');
            Route::post('/divisions', 'store');
            Route::get('/divisions/{id}', 'show');
            Route::put('/divisions/{id}', 'update');
            Route::delete('/divisions/{id}', 'destroy');
        });

        Route::controller(SemesterController::class)->group(function () {
            Route::get('/semesters', 'index');
            Route::post('/semesters', 'store');
            Route::get('/semesters/{id}', 'show');
            Route::put('/semesters/{id}', 'update');
            Route::delete('/semesters/{id}', 'destroy');
        });

        Route::controller(RoleController::class)->group(function () {
            Route::get('/roles', 'index');
            Route::post('/roles', 'store');
            Route::get('/roles/{id}', 'show');
            Route::put('/roles/{id}', 'update');
            Route::delete('/roles/{id}', 'destroy');
        });

        Route::controller(PermissionController::class)->group(function () {
            Route::get('/permissions', 'index');
        });
    });
});