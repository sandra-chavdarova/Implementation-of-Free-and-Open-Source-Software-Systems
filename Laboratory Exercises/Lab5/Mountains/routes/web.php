<?php

use App\Http\Controllers\MountainController;
use App\Http\Controllers\PathController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('mountains', MountainController::class);
Route::resource('paths', PathController::class);
