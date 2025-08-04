<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ProductApiController;
use App\Http\Controllers\Api\V1\CategoryApiController;

Route::prefix('v1')->group(function () {
    
    Route::apiResource('products', ProductApiController::class)->only(['index', 'show']);

    Route::apiResource('categories', CategoryApiController::class)->only(['index', 'show']);

});