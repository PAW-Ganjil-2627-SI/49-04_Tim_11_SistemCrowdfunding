<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramBantuanController;

// 1. Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Route untuk Form Daftar Akun di Footer (yang menyebabkan error tadi)
Route::post('/register-user', [HomeController::class, 'registerUser'])->name('register.user');

// 3. Route CRUD Kelola Program
Route::resource('programs', ProgramBantuanController::class);