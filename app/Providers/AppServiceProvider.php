<?php

namespace App\Providers;

use App\Models\LogAktivitas;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Batas akses halaman publik per IP (dipakai route lewat 'throttle:publik').
        // Dua lapis: stabil per menit, dan lonjakan singkat (khas bot / scraper / banjir request).
        // Pengunjung biasa jauh di bawah batas ini; lewat batas => halaman 429 (errors/429.blade.php).
        RateLimiter::for('publik', fn (Request $request) => [
            Limit::perMinute(120)->by('menit:'.$request->ip()),
            Limit::perSecond(15, 10)->by('lonjakan:'.$request->ip()),
        ]);

        // Log aktivitas masuk/keluar panel admin.
        // Dibatasi pada route login/logout supaya pemulihan sesi "ingat saya" tidak ikut tercatat.
        Event::listen(Login::class, function (Login $event): void {
            if (request()->routeIs('admin.login.proses')) {
                LogAktivitas::catat('Masuk', 'Akun Admin', 'Berhasil masuk ke panel admin.', null, $event->user);
            }
        });

        Event::listen(Logout::class, function (Logout $event): void {
            if (request()->routeIs('admin.logout')) {
                LogAktivitas::catat('Keluar', 'Akun Admin', 'Keluar dari panel admin.', null, $event->user);
            }
        });

        Event::listen(Failed::class, function (Failed $event): void {
            // Password TIDAK pernah dicatat, hanya username yang dicoba.
            $username = (string) ($event->credentials['username'] ?? '-');

            LogAktivitas::catat(
                'Gagal masuk',
                'Akun Admin',
                'Percobaan masuk gagal dengan username "'.$username.'".',
                null,
                null,
                $username,
            );
        });
    }
}