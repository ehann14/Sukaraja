<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\RwController as AdminRwController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DataKelurahanController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PetaRwController;
use App\Http\Controllers\TentangController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');
Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi');
Route::get('/data-kelurahan', [DataKelurahanController::class, 'index'])->name('data-kelurahan');
Route::get('/peta-rw', [PetaRwController::class, 'index'])->name('peta-rw');
Route::get('/pelayanan', [LayananController::class, 'index'])->name('pelayanan');

/*
 * Panel admin. Tidak ada tombol login di website publik,
 * admin masuk langsung lewat tautan /admin/login.
 */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
    });

    Route::middleware('auth')->group(function () {
        Route::redirect('/', '/admin/layanan');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::resource('layanan', AdminLayananController::class)->except('show');
        Route::resource('data', AdminRwController::class)->except('show')->parameters(['data' => 'rw']);
    });
});