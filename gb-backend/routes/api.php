<?php

use App\Http\Controllers\api\v1\CategoryController;
use App\Http\Controllers\api\v1\DivisionController;
use App\Http\Controllers\api\v1\GobagController;
use App\Http\Controllers\api\v1\ItemController;
use App\Http\Controllers\api\v1\PermissionController;
use App\Http\Controllers\api\v1\PositionController;
use App\Http\Controllers\api\v1\RoleController;
use App\Http\Controllers\api\v1\SemesterController;
use App\Http\Controllers\api\v1\UserController;
use App\Http\Controllers\api\v1\AuditTrailController;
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
            Route::get('/auth/me', 'me');
            Route::get('/users', 'index')->can('browse');
            Route::get('/users/count', 'getCount');
            Route::get('/users/no-gobag-records', 'usersWithNoCurrentYearGobag')->can('read');
            Route::get('/users/{id}', 'show')->can('read');
            Route::get('/users/gobags/{id}', 'gobags');
            Route::post('/users', 'store')->can('add');
            Route::post('/auth/logout', 'logout');
            Route::put('/users/{id}', 'update')->can('edit');
            Route::delete('/users/{id}', 'delete')->can('delete');
        });

        Route::controller(CategoryController::class)->group(function () {
            Route::get('/categories', 'index')->can('browse');
            Route::get('/categories/items', 'withItems')->can('browse');
            Route::get('/categories/{id}', 'show')->can('read');
            Route::post('/categories', 'store')->can('add');
            Route::put('/categories/{id}', 'update')->can('edit');
            Route::delete('/categories/{id}', 'destroy')->can('delete');
        });

        Route::controller(GobagController::class)->group(function () {
            Route::get('/gobags', 'index')->can('browse');
            Route::get('/gobags/validated', 'validatedGobags')->can('browse');
            Route::get('/gobags/pending-count', 'getCount');
            Route::get('/gobags/gobags-count', 'getGobagsCount');
            Route::get('/gobags/validated-count', 'getValidatedCount');
            Route::get('/gobags/{id}', 'show')->can('read');
            Route::get('/gobags/user/{id}', 'userGobags');
            Route::post('/gobags', 'store')->can('add');
            Route::put('/gobags/{id}', 'update')->can('edit');
            Route::put('/gobags/validate/{id}', 'validateGobag')->can('edit');
            Route::delete('/gobags/{id}', 'delete')->can('delete');
        });

        Route::controller(ItemController::class)->group(function () {
            Route::get('/items', 'index')->can('browse');
            Route::get('/items/{id}', 'show')->can('read');
            Route::post('/items', 'store')->can('add');
            Route::put('/items/{id}', 'update')->can('edit');
            Route::delete('/items/{id}', 'destroy')->can('delete');
        });

        Route::controller(DivisionController::class)->group(function () {
            Route::get('/divisions', 'index')->can('browse');
            Route::get('/divisions/{id}', 'show')->can('read');
            Route::post('/divisions', 'store')->can('add');
            Route::put('/divisions/{id}', 'update')->can('edit');
            Route::delete('/divisions/{id}', 'destroy')->can('delete');
        });

        Route::controller(SemesterController::class)->group(function () {
            Route::get('/semesters', 'index')->can('browse');
            Route::get('/semesters/{id}', 'show')->can('read');
            Route::post('/semesters', 'store')->can('add');
            Route::put('/semesters/{id}', 'update')->can('edit');
            Route::delete('/semesters/{id}', 'destroy')->can('delete');
        });

        Route::controller(RoleController::class)->group(function () {
            Route::get('/roles', 'index')->can('browse');
            Route::get('/roles/{id}', 'show')->can('read');
            Route::post('/roles', 'store')->can('add');
            Route::put('/roles/{id}', 'update')->can('edit');
            Route::delete('/roles/{id}', 'destroy')->can('delete');
        });

        Route::controller(PermissionController::class)->group(function () {
            Route::get('/permissions', 'index');
        });

        Route::controller(PositionController::class)->group(function () {
            Route::get('/positions', 'index')->can('browse');
            Route::get('/positions/{id}', 'show')->can('read');
            Route::post('/positions', 'store')->can('add');
            Route::put('/positions/{id}', 'update')->can('edit');
            Route::delete('/positions/{id}', 'delete')->can('delete');
        });
        Route::controller(AuditTrailController::class)->group(function () {
            Route::get('/audit-logs', 'index');
        });
    });
});