<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\KaryawanController;
use Illuminate\Support\Facades\Route;

// Login routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Proteksi CRUD dengan middleware auth
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('karyawan.index');
    });
    Route::resource('karyawan', KaryawanController::class);
    Route::resource('divisi', DivisiController::class);
});
