<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PlantationEventApiController;
use App\Http\Controllers\Api\UserApiController;

Route::get('/events', [PlantationEventApiController::class, 'index']);
Route::get('/events/{id}', [PlantationEventApiController::class, 'show']);

Route::middleware('auth:sanctum')->group(function() {
    Route::post('/events', [PlantationEventApiController::class, 'store']);
    Route::put('/events/{id}', [PlantationEventApiController::class, 'update']);
    Route::delete('/events/{id}', [PlantationEventApiController::class, 'destroy']);
    Route::get('/user', [UserApiController::class, 'me']);
});
