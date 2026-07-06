<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\KampanyeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return redirect('/login');
});

Route::middleware('guest')->group(function() {
   Route::get('/login', [AuthController::class, 'login'])->name('login');
   Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');

   Route::get('/register', [AuthController::class, 'register'])->name('register');
   Route::post('/register', [AuthController::class, 'registerProcess'])->name('register.process');
});

Route::middleware('auth')->group(function() {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kampanye', KampanyeController::class);

    Route::get('/donasi/{kampanye}', [DonasiController::class, 'create'])->name('donasi.create');
    Route::post('/donasi/store', [DonasiController::class, 'store'])->name('donasi.store');

    Route::get('/riwayat-donasi', [DonasiController::class, 'riwayat'])->name('donasi.riwayat');

    Route::get('/donasi', [DonasiController::class, 'index'])->name('donasi.index');
    Route::put('/donasi/{donasi}/validasi', [DonasiController::class, 'validasi'])->name('donasi.validasi');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/kampanye/{kampanye}/pdf/admin', [KampanyeController::class, 'exportPdf'])
        ->name('kampanye.pdf.admin');

    Route::get('/kampanye/{kampanye}/pdf-donatur', [KampanyeController::class, 'exportPdfDonatur'])
        ->name('kampanye.pdf.donatur');
});
