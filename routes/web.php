<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BiodataController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/biodata'));

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Seluruh rute /biodata dilindungi middleware auth
Route::middleware('auth')->group(function () {
    Route::resource('biodata', BiodataController::class)->parameters(['biodata' => 'biodata']);
});
