<?php

use App\Http\Controllers\Admin\KomoditasController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KonversiController;
use Illuminate\Support\Facades\Route;

// Konversi: publik, tanpa login
Route::get('/', [KonversiController::class, 'index'])->name('konversi.index');
Route::post('/konversi', [KonversiController::class, 'store'])->middleware('throttle:60,1')->name('konversi.store');

// Autentikasi admin
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Admin (butuh login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.beranda')->name('beranda');
    Route::view('susenas', 'admin.susenas.index')->name('susenas.index');
    Route::resource('komoditas', KomoditasController::class)->except('show')
        ->parameters(['komoditas' => 'komoditas']);
});
