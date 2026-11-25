<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramBantuanController;

// 1. Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Route untuk Form Daftar Akun di Footer
Route::post('/register-user', [HomeController::class, 'registerUser'])->name('register.user');

// 3. Jalur Login & Logout (Untuk Pop-up Login)
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 4. Route CRUD Kelola Program (hanya untuk admin / setelah login)
Route::resource('programs', ProgramBantuanController::class);

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
