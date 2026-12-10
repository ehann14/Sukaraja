<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

/**
 * Penyimpanan foto Ketua RW / RT / perangkat / Lurah langsung di public/uploads/pengurus,
 * jadi tidak perlu `php artisan storage:link`.
 * Foto otomatis diperkecil saat diunggah (lihat PerkecilGambar).
 */
class FotoPengurus
{
    private const FOLDER = 'uploads/pengurus';

    /** Sisi terpanjang foto (px). Kartu hanya menampilkan sekitar 96 px, jadi 640 sudah tajam di layar retina. */
    private const MAKS_SISI = 640;

    /** Simpan file (sudah diperkecil) dan kembalikan path relatif (untuk asset()). */
    public static function simpan(UploadedFile $file): string
    {
        return PerkecilGambar::simpan($file, self::FOLDER, self::MAKS_SISI, 80);
    }

    /** Hapus file lama; hanya file di folder uploads/pengurus yang boleh dihapus. */
    public static function hapus(?string $path): void
    {
        if ($path && str_starts_with($path, self::FOLDER.'/')) {
            File::delete(public_path($path));
        }
    }
}