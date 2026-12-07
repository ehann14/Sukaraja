<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Penyimpanan foto Ketua RW / RT langsung di public/uploads/pengurus,
 * jadi tidak perlu `php artisan storage:link`.
 */
class FotoPengurus
{
    private const FOLDER = 'uploads/pengurus';

    /** Simpan file dan kembalikan path relatif (untuk asset()). */
    public static function simpan(UploadedFile $file): string
    {
        $nama = Str::uuid().'.'.$file->extension();
        $file->move(public_path(self::FOLDER), $nama);

        return self::FOLDER.'/'.$nama;
    }

    /** Hapus file lama; hanya file di folder uploads/pengurus yang boleh dihapus. */
    public static function hapus(?string $path): void
    {
        if ($path && str_starts_with($path, self::FOLDER.'/')) {
            File::delete(public_path($path));
        }
    }
}