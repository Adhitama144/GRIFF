<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\Checker;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\Landing;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Route;

// fallback route
Route::fallback(function () {
    return redirect()->route('home');
});

// landing page
Route::get('/', [Landing::class, 'home'])->name('home');
Route::get('/home', [Landing::class, 'home']);
Route::get('/session-detail/{id}', [Landing::class, 'SessionDetail'])->name('session.detail');

// check imagick extension
Route::get('/imagick', function () {
    if (extension_loaded('imagick')) {
        return "Imagick terpasang ✅ (versi: " . phpversion('imagick') . ")";
    } else {
        return "Imagick TIDAK terpasang ❌";
    }
})->name('imagick');

// only for guest without session
Route::middleware('guest')->group(function () {
    Route::get('/login', [Auth::class, 'login'])->name('login');
    Route::post('/login', [Auth::class, 'login_handle'])->name('login.handle');
    Route::get('/register', [Auth::class, 'register'])->name('register');
    Route::post('/register', [Auth::class, 'register_handle'])->name('register.handle');
});

// only for user after have session
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [Dashboard::class, 'index'])->name('dashboard');
    Route::get('/profile', [Dashboard::class, 'profile'])->name('profile');
    Route::post('/update-profile', [Dashboard::class, 'profile_update'])->name('profile.update');
    Route::post('/change-password', [Dashboard::class, 'change_password'])->name('change.password');
    Route::get('/logout', [Auth::class, 'logout'])->name('logout');
});

// only for session role user
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/ticket', [User::class, 'Ticket'])->name('ticket');
    Route::get('/ticket/{id}', [User::class, 'TicketDetail'])->name('ticket.detail');
    Route::get('/ticket-qr/{id}', [User::class, 'TicketQR'])->name('ticket.qr');
    Route::post('/buy-ticket', [User::class, 'BuyTicket'])->name('buy.ticket');
    Route::get('/vote', [User::class, 'Vote'])->name('vote');
    Route::get('/vote/{id}', [User::class, 'VoteFilm'])->name('vote.film');
    Route::post('/vote', [User::class, 'VoteFilmHandle'])->name('vote.handle');
});

// only for session role cheker
Route::middleware(['auth', 'role:checker'])->group(function () {
    Route::get('/check-in', [Checker::class, 'CheckIn'])->name('checkin');
    Route::get('/check-in-scan/{id}', [Checker::class, 'Scan'])->name('checkin.scan');
    Route::get('/check-in/{session}/{user}', [Checker::class, 'CheckInUpdate'])->name('checkin.update');
});

// only for session role admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/session', [Admin::class, 'session'])->name('session');
    Route::get('/session/data', [Admin::class, 'session_data'])->name('session.data');
    Route::get('/session/data/{id}', [Admin::class, 'session_data_id'])->name('session.data.id');
    Route::post('/session-create', [Admin::class, 'session_create'])->name('session.create');
    Route::post('/session-update', [Admin::class, 'session_update'])->name('session.update');
    Route::post('/session-delete', [Admin::class, 'session_delete'])->name('session.delete');

    Route::get('/user', [Admin::class, 'user'])->name('user');
    Route::get('/user/data', [Admin::class, 'user_data'])->name('user.data');
    Route::get('/user/data/{id}', [Admin::class, 'user_data_id'])->name('user.data.id');
    Route::post('/user-create', [Admin::class, 'user_create'])->name('user.create');
    Route::post('/user-update', [Admin::class, 'user_update'])->name('user.update');
    Route::post('/user-delete', [Admin::class, 'user_delete'])->name('user.delete');

    Route::get('/film', [Admin::class, 'film'])->name('film');
    Route::get('/film/cards', [Admin::class, 'film_cards'])->name('film.cards');
    Route::get('/film/data/{id}', [Admin::class, 'film_data_id'])->name('film.data.id');
    Route::post('/film-create', [Admin::class, 'film_create'])->name('film.create');
    Route::post('/film-update', [Admin::class, 'film_update'])->name('film.update');
    Route::post('/film-delete', [Admin::class, 'film_delete'])->name('film.delete');

    Route::get('/vote-session', [Admin::class, 'vote_session'])->name('vote_session');
    Route::get('/vote-qr/{id}', [Admin::class, 'vote_qr'])->name('vote_qr');
});
