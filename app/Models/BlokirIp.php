<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Hitungan gagal login admin per IP.
 * Gagal MAKS_GAGAL kali berturut-turut => IP diblokir permanen
 * sampai dibuka oleh admin (menu "IP Diblokir" atau `php artisan ip:buka`).
 */
class BlokirIp extends Model
{
    /** Batas gagal login sebelum IP diblokir. */
    public const MAKS_GAGAL = 3;

    /**
     * Gagal login yang berselang lebih lama dari ini dihitung mulai dari 1 lagi,
     * supaya salah ketik sesekali (berhari-hari terpisah) tidak menumpuk.
     */
    public const JENDELA_MENIT = 60;

    protected $table = 'blokir_ips';

    protected $fillable = [
        'ip', 'percobaan', 'diblokir', 'username_terakhir', 'gagal_terakhir_pada', 'diblokir_pada',
    ];

    protected function casts(): array
    {
        return [
            'diblokir' => 'boolean',
            'gagal_terakhir_pada' => 'datetime',
            'diblokir_pada' => 'datetime',
        ];
    }

    public static function sedangDiblokir(?string $ip): bool
    {
        if ($ip === null || $ip === '') {
            return false;
        }

        // Kalau tabel belum dimigrasi, jangan mengunci siapa pun.
        return (bool) rescue(
            fn () => static::where('ip', $ip)->where('diblokir', true)->exists(),
            false,
            false,
        );
    }

    /**
     * Catat satu gagal login. Aman terhadap permintaan bersamaan
     * (baris dikunci selama dihitung), jadi tidak bisa diakali dengan request paralel.
     */
    public static function catatGagal(string $ip, string $username): self
    {
        return DB::transaction(function () use ($ip, $username): self {
            static::query()->insertOrIgnore([
                'ip' => $ip,
                'percobaan' => 0,
                'diblokir' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $rec = static::where('ip', $ip)->lockForUpdate()->firstOrFail();

            if ($rec->diblokir) {
                return $rec;
            }

            $kadaluarsa = $rec->gagal_terakhir_pada === null
                || $rec->gagal_terakhir_pada->lt(now()->subMinutes(self::JENDELA_MENIT));

            $rec->percobaan = $kadaluarsa ? 1 : $rec->percobaan + 1;
            $rec->gagal_terakhir_pada = now();
            $rec->username_terakhir = Str::limit($username, 50, '');

            if ($rec->percobaan >= self::MAKS_GAGAL) {
                $rec->diblokir = true;
                $rec->diblokir_pada = now();
            }

            $rec->save();

            return $rec;
        });
    }

    /** Login berhasil: hapus hitungan gagal (baris yang sudah diblokir tidak disentuh). */
    public static function reset(string $ip): void
    {
        rescue(
            fn () => static::where('ip', $ip)->where('diblokir', false)->delete(),
            null,
            false,
        );
    }
}