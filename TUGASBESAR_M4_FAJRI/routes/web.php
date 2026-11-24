<?php

use App\Http\Controllers\DonaturController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    if (!auth()->check()) {
        return view('welcome');
    }

    if (auth()->user()->role == 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->role == 'donatur') {
        return redirect()->route('donatur.dashboard');
    }

    abort(403, 'Anda tidak memiliki akses ke halaman ini.');
});

// Halaman khusus Donatur
Route::middleware(['auth', 'role:donatur'])->group(function () {

    Route::get('/donatur/dashboard', function () {
        $donatur = auth()->user()->donatur;

        return view('donatur.dashboard', compact('donatur'));
    })->name('donatur.dashboard');

    // Donatur menambahkan data dirinya sendiri
    Route::get('/donatur/create', [DonaturController::class, 'create'])
        ->name('donatur.create');

    Route::post('/donatur', [DonaturController::class, 'store'])
        ->name('donatur.store');

    // Donatur mengedit data miliknya sendiri
    Route::get('/donatur/data/edit', [DonaturController::class, 'editOwn'])
        ->name('donatur.edit-own');

    Route::put('/donatur/data', [DonaturController::class, 'updateOwn'])
        ->name('donatur.update-own');

});

// Halaman khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Admin menambahkan data donatur
    Route::get('/admin/donatur/create', [DonaturController::class, 'createAdmin'])
        ->name('admin.donatur.create');

    Route::post('/admin/donatur', [DonaturController::class, 'storeAdmin'])
        ->name('admin.donatur.store');

    // Admin mengelola seluruh data donatur
    Route::get('/donatur', [DonaturController::class, 'index'])
        ->name('donatur.index');

    Route::get('/donatur/{donatur}/edit', [DonaturController::class, 'edit'])
        ->name('donatur.edit');

    Route::put('/donatur/{donatur}', [DonaturController::class, 'update'])
        ->name('donatur.update');

    Route::delete('/donatur/{donatur}', [DonaturController::class, 'destroy'])
        ->name('donatur.destroy');

});

// Profile
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// Authentication
require __DIR__.'/auth.php';
