<?php

use App\Http\Controllers\PlayController;
use App\Http\Controllers\TheaterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('theaters', TheaterController::class);
Route::resource('plays', PlayController::class);
