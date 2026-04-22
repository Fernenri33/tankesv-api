<?php

use App\Http\Controllers\API\V1\CategoryController;
use App\Http\Controllers\API\V1\TaxController;
use App\Http\Controllers\API\V1\UnitController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1')->group(function () {
    Route::apiResource('units', UnitController::class);
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('taxes', TaxController::class);
});
