<?php

namespace App\Console\Commands;

use App\Models\BlokirIp;
use Illuminate\Console\Command;

/**
 * Jalur darurat lewat server, kalau semua admin terlanjur terblokir.
 *
 *   php artisan ip:buka               -> tampilkan daftar IP terblokir
 *   php artisan ip:buka 203.0.113.7   -> buka satu IP
 *   php artisan ip:buka --semua       -> buka semua IP
 */
class BukaBlokirIp extends Command
{
    protected $signature = 'ip:buka {ip? : Alamat IP yang dibuka blokirnya} {--semua : Buka semua IP}';

    protected $description = 'Lihat atau buka blokir IP login admin';

    public function handle(): int
    {
        if ($this->option('semua')) {
            $jumlah = BlokirIp::query()->delete();
            $this->info($jumlah.' data blokir dihapus.');

            return self::SUCCESS;
        }

        $ip = $this->argument('ip');

        if ($ip === null) {
            $baris = BlokirIp::where('diblokir', true)->orderBy('diblokir_pada')
                ->get(['ip', 'username_terakhir', 'diblokir_pada'])
                ->map(fn ($b) => [$b->ip, $b->username_terakhir ?? '-', $b->diblokir_pada?->toDateTimeString()])
                ->all();

            $baris === []
                ? $this->info('Tidak ada IP yang diblokir.')
                : $this->table(['IP', 'Username terakhir', 'Diblokir pada (UTC)'], $baris);

            return self::SUCCESS;
        }

        $jumlah = BlokirIp::where('ip', $ip)->delete();

        if ($jumlah === 0) {
            $this->warn('IP '.$ip.' tidak ditemukan.');

            return self::FAILURE;
        }

        $this->info('IP '.$ip.' dibuka blokirnya.');

        return self::SUCCESS;
    }
}