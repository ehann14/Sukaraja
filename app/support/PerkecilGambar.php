<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

/**
 * Memperkecil gambar yang diunggah (dimensi + ukuran file) lalu menyimpannya
 * langsung di folder public/ (tanpa storage:link).
 *
 * - Sisi terpanjang dibatasi $maksSisi, rasio tetap.
 * - Disimpan sebagai WebP (atau PNG/JPG bila server tidak mendukung WebP).
 * - Orientasi EXIF foto HP dikoreksi.
 * - Bila pengolahan gagal / GD tidak tersedia, file asli disimpan apa adanya,
 *   sehingga upload tidak pernah gagal gara-gara fitur ini.
 */
class PerkecilGambar
{
    /** Gambar yang sudah sekecil ini (byte) dan tidak melebihi batas dimensi dipakai apa adanya. */
    private const SUDAH_KECIL = 100 * 1024;

    /**
     * @return string path relatif terhadap public/ (untuk asset())
     */
    public static function simpan(UploadedFile $file, string $folder, int $maksSisi, int $kualitas = 80): string
    {
        File::ensureDirectoryExists(public_path($folder));

        try {
            $hasil = self::olah($file, $folder, $maksSisi, $kualitas);
        } catch (Throwable $e) {
            report($e);
            $hasil = null;
        }

        return $hasil ?? self::simpanAsli($file, $folder);
    }

    /** Mengembalikan path hasil olahan, atau null bila file asli yang sebaiknya dipakai. */
    private static function olah(UploadedFile $file, string $folder, int $maksSisi, int $kualitas): ?string
    {
        if (! extension_loaded('gd')) {
            return null;
        }

        $sumber = $file->getRealPath();
        $info = $sumber ? @getimagesize($sumber) : false;

        if ($info === false) {
            return null;
        }

        [$lebar, $tinggi] = $info;
        $tipe = $info[2];

        $buat = match ($tipe) {
            IMAGETYPE_JPEG => 'imagecreatefromjpeg',
            IMAGETYPE_PNG => 'imagecreatefrompng',
            IMAGETYPE_WEBP => 'imagecreatefromwebp',
            default => null,
        };

        if ($buat === null || ! function_exists($buat) || ! self::cukupMemori($lebar, $tinggi)) {
            return null;
        }

        $perluKecil = max($lebar, $tinggi) > $maksSisi;
        $ukuranAsli = (int) $file->getSize();

        // Sudah kecil: tidak perlu diolah.
        if (! $perluKecil && $ukuranAsli <= self::SUDAH_KECIL) {
            return null;
        }

        $gambar = @$buat($sumber);

        if ($gambar === false) {
            return null;
        }

        if (! imageistruecolor($gambar)) {
            imagepalettetotruecolor($gambar);
        }

        // Putar sesuai EXIF (foto HP), karena hasil simpan tidak membawa data EXIF.
        if ($tipe === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($sumber);

            $putar = match ((int) ($exif['Orientation'] ?? 1)) {
                3 => 180,
                6 => -90,
                8 => 90,
                default => 0,
            };

            if ($putar !== 0) {
                $diputar = imagerotate($gambar, $putar, 0);

                if ($diputar !== false) {
                    $gambar = $diputar;
                    $lebar = imagesx($gambar);
                    $tinggi = imagesy($gambar);
                }
            }
        }

        $skala = min(1, $maksSisi / max($lebar, $tinggi));
        $baruLebar = max(1, (int) round($lebar * $skala));
        $baruTinggi = max(1, (int) round($tinggi * $skala));

        $punyaAlpha = in_array($tipe, [IMAGETYPE_PNG, IMAGETYPE_WEBP], true);
        $ext = function_exists('imagewebp') ? 'webp' : ($punyaAlpha ? 'png' : 'jpg');

        $tujuan = imagecreatetruecolor($baruLebar, $baruTinggi);

        if ($punyaAlpha) {
            // Pertahankan transparansi (logo PNG).
            imagealphablending($tujuan, false);
            imagesavealpha($tujuan, true);
            imagefill($tujuan, 0, 0, imagecolorallocatealpha($tujuan, 0, 0, 0, 127));
        } else {
            imagefill($tujuan, 0, 0, imagecolorallocate($tujuan, 255, 255, 255));
        }

        imagecopyresampled($tujuan, $gambar, 0, 0, 0, 0, $baruLebar, $baruTinggi, $lebar, $tinggi);

        $path = public_path($folder.'/'.Str::uuid().'.'.$ext);

        $berhasil = match ($ext) {
            'webp' => imagewebp($tujuan, $path, $kualitas),
            'png' => imagepng($tujuan, $path, 8),
            default => imagejpeg($tujuan, $path, $kualitas),
        };

        if (! $berhasil || ! is_file($path)) {
            File::delete($path);

            return null;
        }

        // Tidak diperkecil dan hasilnya malah lebih besar: pakai file asli.
        if (! $perluKecil && filesize($path) >= $ukuranAsli) {
            File::delete($path);

            return null;
        }

        return $folder.'/'.basename($path);
    }

    private static function simpanAsli(UploadedFile $file, string $folder): string
    {
        $nama = Str::uuid().'.'.$file->extension();
        $file->move(public_path($folder), $nama);

        return $folder.'/'.$nama;
    }

    /** Pastikan memori PHP cukup untuk membuka gambar sebesar ini (lebar × tinggi × ±5 byte). */
    private static function cukupMemori(int $lebar, int $tinggi): bool
    {
        $batas = self::keByte((string) ini_get('memory_limit'));

        if ($batas <= 0) {
            return true; // -1 = tanpa batas
        }

        return ($lebar * $tinggi * 5 + memory_get_usage()) < $batas * 0.9;
    }

    private static function keByte(string $nilai): int
    {
        $nilai = trim($nilai);

        if ($nilai === '') {
            return 0;
        }

        $angka = (int) $nilai;

        return match (strtolower(substr($nilai, -1))) {
            'g' => $angka * 1024 ** 3,
            'm' => $angka * 1024 ** 2,
            'k' => $angka * 1024,
            default => $angka,
        };
    }
}