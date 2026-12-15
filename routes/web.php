<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlokirIpController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\KinerjaController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\PengurusController;
use App\Http\Controllers\Admin\PetaController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\PerangkatController;
use App\Http\Controllers\Admin\RwController as AdminRwController;
use App\Http\Controllers\Admin\SambutanController;
use App\Http\Controllers\Admin\StatistikController;
use App\Http\Controllers\Admin\TautanController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DataKelurahanController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PetaRwController;
use App\Http\Controllers\TentangController;
use App\Http\Middleware\BlokirIpLogin;
use App\Http\Middleware\CatatAktivitasAdmin;
use App\Http\Middleware\CatatKunjungan;
use Illuminate\Support\Facades\Route;

// Halaman publik: dibatasi per IP (throttle:publik, lihat AppServiceProvider)
// lalu setiap kunjungan dicatat untuk statistik (lihat CatatKunjungan).
// Throttle di depan, jadi request yang ditolak tidak ikut tercatat di database.
Route::middleware(['throttle:publik', CatatKunjungan::class])->group(function () {
    Route::get('/', [BerandaController::class, 'index'])->name('beranda');
    Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');
    Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi');
    Route::get('/data-kelurahan', [DataKelurahanController::class, 'index'])->name('data-kelurahan');
    Route::get('/peta-rw', [PetaRwController::class, 'index'])->name('peta-rw');
    Route::get('/pelayanan', [LayananController::class, 'index'])->name('pelayanan');
});

/*
 * Panel admin. Tidak ada tombol login di website publik,
 * admin masuk langsung lewat tautan /admin/login.
 */
Route::prefix('admin')->name('admin.')->group(function () {
    // BlokirIpLogin: IP yang gagal login 3 kali ditolak di halaman & proses login.
    Route::middleware([BlokirIpLogin::class, 'guest'])->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    });

    // Semua perubahan data di panel admin otomatis masuk Log Aktivitas (lihat CatatAktivitasAdmin).
    Route::middleware(['auth', CatatAktivitasAdmin::class])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Statistik kunjungan website & log aktivitas admin
        Route::get('statistik', [StatistikController::class, 'index'])->name('statistik.index');
        Route::delete('statistik', [StatistikController::class, 'bersihkan'])->name('statistik.bersihkan');
        Route::get('log-aktivitas', [LogAktivitasController::class, 'index'])->name('log.index');

        // Ganti password akun admin yang sedang login (dibatasi 5 percobaan per menit)
        Route::get('akun/password', [AkunController::class, 'edit'])->name('akun.password.edit');
        Route::put('akun/password', [AkunController::class, 'update'])->middleware('throttle:5,1')->name('akun.password.update');

        // IP yang diblokir karena gagal login; hanya admin yang bisa membuka blokirnya
        Route::get('blokir-ip', [BlokirIpController::class, 'index'])->name('blokir-ip.index');
        Route::delete('blokir-ip/{blokirIp}', [BlokirIpController::class, 'destroy'])->name('blokir-ip.destroy');
        Route::delete('log-aktivitas', [LogAktivitasController::class, 'bersihkan'])->name('log.bersihkan');

        Route::resource('layanan', AdminLayananController::class)->except('show');
        Route::resource('data', AdminRwController::class)->except('show')->parameters(['data' => 'rw']);

        // Peta wilayah RW: edit garis batas SAJA (tanpa form data RW)
        // admin.peta.index | admin.peta.store | admin.peta.edit | admin.peta.update
        Route::resource('peta', PetaController::class)
            ->only(['index', 'store', 'edit', 'update'])
            ->parameters(['peta' => 'rw']);

        // Struktur organisasi kelurahan (Lurah, Sekretaris, Kasi, Staf)
        Route::resource('perangkat', PerangkatController::class)->except('show')->parameters(['perangkat' => 'perangkat']);

        // Sambutan Lurah di Beranda (teks, nama, jabatan, foto)
        Route::get('sambutan', [SambutanController::class, 'edit'])->name('sambutan.edit');
        Route::put('sambutan', [SambutanController::class, 'update'])->name('sambutan.update');

        // Keseluruhan Performa di Beranda (indikator & nilai persen)
        Route::get('kinerja', [KinerjaController::class, 'edit'])->name('kinerja.edit');
        Route::put('kinerja', [KinerjaController::class, 'update'])->name('kinerja.update');

        // Pertanyaan umum (FAQ) di halaman Pelayanan
        Route::patch('faq/{faq}/aktif', [FaqController::class, 'toggle'])->name('faq.toggle');
        Route::resource('faq', FaqController::class)->except('show')->parameters(['faq' => 'faq']);

        // Popup pengumuman di Beranda (judul, isi, tombol, jadwal tampil)
        Route::get('pengumuman', [PengumumanController::class, 'edit'])->name('pengumuman.edit');
        Route::put('pengumuman', [PengumumanController::class, 'update'])->name('pengumuman.update');

        // Tautan & kanal resmi: Prima Sukaraja, Smartkan, Instagram, WhatsApp, dst.
        Route::patch('tautan/{tautan}/aktif', [TautanController::class, 'toggle'])->name('tautan.toggle');
        Route::resource('tautan', TautanController::class)->except('show')->parameters(['tautan' => 'tautan']);

        // Data pribadi Ketua RW & RT (nama, kontak, foto)
        Route::prefix('pengurus')->name('pengurus.')->group(function () {
            Route::get('/', [PengurusController::class, 'index'])->name('index');
            Route::get('/rw/{rw}/edit', [PengurusController::class, 'editRw'])->name('rw.edit');
            Route::put('/rw/{rw}', [PengurusController::class, 'updateRw'])->name('rw.update');
            Route::get('/rt/create', [PengurusController::class, 'createRt'])->name('rt.create');
            Route::post('/rt', [PengurusController::class, 'storeRt'])->name('rt.store');
            Route::get('/rt/{rt}/edit', [PengurusController::class, 'editRt'])->name('rt.edit');
            Route::put('/rt/{rt}', [PengurusController::class, 'updateRt'])->name('rt.update');
            Route::delete('/rt/{rt}', [PengurusController::class, 'destroyRt'])->name('rt.destroy');
        });
    });
});