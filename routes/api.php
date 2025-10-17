<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SongController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TestController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::apiResource('/songs', SongController::class);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/test', [TestController::class, 'test']);