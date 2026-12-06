<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('apartments', \App\Http\Controllers\ApartmentController::class);
