<?php

use Illuminate\Support\Facades\Route;

/*
 * Route sementara untuk Milestone 1 supaya layout bisa dites.
 * Milestone 2 mengganti ini dengan halaman asli per controller.
 */

$halaman = [
    ['/', 'beranda', 'Beranda'],
    ['/tentang', 'tentang', 'Tentang'],
    ['/informasi', 'informasi', 'Informasi'],
    ['/data-kelurahan', 'data-kelurahan', 'Data Kelurahan'],
    ['/peta-rw', 'peta-rw', 'Peta RW'],
    ['/pelayanan', 'pelayanan', 'Pelayanan'],
    ['/kontak', 'kontak', 'Kontak'],
];

foreach ($halaman as [$uri, $nama, $judul]) {
    Route::view($uri, 'pages.placeholder', ['judul' => $judul])->name($nama);
}