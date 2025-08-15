<?php

use App\Http\Controllers\Auth;
use App\Http\Controllers\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/jadwal', function () {
    return view('jadwal');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/login', [Auth::class, 'login'])->name('login');
Route::post('/login', [Auth::class, 'login_handle'])->name('login.handle');
Route::get('/register', [Auth::class, 'register'])->name('register');
Route::post('/register', [Auth::class, 'register_handle'])->name('register.handle');
Route::get('/logout', [Auth::class, 'logout'])->name('logout');

Route::get('/dashboard', [Dashboard::class, 'index'])->name('dashboard');
Route::get('/profile', [Dashboard::class, 'profile'])->name('profile');
Route::post('/update-profile', [Dashboard::class, 'profile_update'])->name('profile.update');
Route::post('/change-password', [Dashboard::class, 'change_password'])->name('change.password');
