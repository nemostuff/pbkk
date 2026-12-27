<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Langkah 1: route yang langsung mengembalikan teks.
Route::get('/halo', function () {
    return 'Halo, bro';
});

// Langkah 2: route yang memanggil method haloJuga() pada SiteController.
Route::get('/halo-juga', [SiteController::class, 'haloJuga']);
