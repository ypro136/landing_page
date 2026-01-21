<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/hotels', function () {
    return view('hotels');
})->name('hotels');

Route::get('/camps', function () {
    return view('camps');
})->name('camps');
