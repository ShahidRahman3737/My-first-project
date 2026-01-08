<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\MeasurementApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('measurements', MeasurementApiController::class);

Route::post('/signup',[AuthApiController::class, 'signup'])->name('signup');
Route::post('/login',[AuthApiController::class, 'login'])->name('login');
// Route::post('/logout',[AuthApiController::class, 'logout'])->name('logout');
Route::middleware('auth:sanctum')->post('/logout', [AuthApiController::class, 'logout']);

