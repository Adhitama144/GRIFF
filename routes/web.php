<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/film', function () {
    return view('film');
});

Route::get('/menu3', function () {
    return view('menu3');
});
