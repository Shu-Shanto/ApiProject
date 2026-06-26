<?php

use App\Http\Controllers\Api\V1\BrandController;
use App\Http\Controllers\Api\V1\CategoryController;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {
    Route::apiResource('categories',  CategoryController::class );

    Route::apiResource( 'brands', BrandController::class );

    Route::middleware([ 'auth:sanctum' ])->group(function () {

        Route::apiResource('permissions', PermissionController::class);

    });
});