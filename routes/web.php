<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Login
Route::get('/', [UserController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [UserController::class, 'login'])
    ->name('proses.login');

// Halaman yang membutuhkan autentikasi
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('siswa', SiswaController::class);

    Route::post('/logout', [UserController::class, 'logout'])
        ->name('logout');
});
