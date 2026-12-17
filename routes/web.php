<?php

use Illuminate\Support\Facades\Route;

Route::get('/', App\Http\Controllers\HomeController::class)->name('home');
Route::get('/search', App\Http\Controllers\PropertySearchController::class)->name('search');
