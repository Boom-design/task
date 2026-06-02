<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard route to preview Font Awesome icons
Route::get('/dashboard', function () {
    return view('dashboard');
});
