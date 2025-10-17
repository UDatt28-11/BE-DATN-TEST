<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SongController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.home');
});
Route::resource('/admin/category', CategoryController::class);
Route::resource('/admin/song', SongController::class);