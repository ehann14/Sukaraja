<?php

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
 * Halaman di bawah masih kerangka sementara (Kontak: tampilan menyusul).
 */
Route::view('/kontak', 'pages.placeholder', ['judul' => 'Kontak'])->name('kontak');