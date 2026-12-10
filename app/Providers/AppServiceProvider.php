<?php

namespace App\Providers;

use App\Models\LogAktivitas;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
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