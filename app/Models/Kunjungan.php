<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tanggal', 'halaman', 'visitor', 'perangkat'])]
class Kunjungan extends Model
{
    /** Zona waktu yang dipakai untuk menentukan "hari" kunjungan. */
    public const ZONA = 'Asia/Jakarta';

    /** Data yang lebih lama dari ini dihapus OTOMATIS (sekali sehari). */
    public const SIMPAN_OTOMATIS = 180;

    /** Pilihan penghapusan manual di halaman admin (hari). */
    public const PILIHAN_HAPUS = [7, 30, 90, 180];

    public const UPDATED_AT = null;

    /** Nama route halaman publik => label di dashboard. */
    public const LABEL = [
        'beranda' => 'Beranda',
        'tentang' => 'Tentang',
        'informasi' => 'Informasi',
        'data-kelurahan' => 'Data Kelurahan',
        'peta-rw' => 'Peta RW',
        'pelayanan' => 'Pelayanan',
    ];

    protected $table = 'kunjungans';

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public static function labelHalaman(string $halaman): string
    {
        return self::LABEL[$halaman] ?? $halaman;
    }

    /**
     * Hapus data kunjungan yang LEBIH LAMA dari $hari hari terakhir.
     * Mengembalikan jumlah baris yang dihapus.
     */
    public static function hapusLebihDari(int $hari): int
    {
        $batas = now(self::ZONA)->subDays($hari)->toDateString();

        return static::where('tanggal', '<', $batas)->delete();
    }
}