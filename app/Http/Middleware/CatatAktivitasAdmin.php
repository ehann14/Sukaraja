<?php

namespace App\Http\Middleware;

use App\Models\LogAktivitas;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mencatat setiap perubahan data di panel admin (tambah / ubah / hapus)
 * tanpa perlu mengubah controller satu per satu.
 *
 * Yang dicatat hanya permintaan POST/PUT/PATCH/DELETE yang BERHASIL
 * (berakhir dengan redirect tanpa error validasi).
 */
class CatatAktivitasAdmin
{
    /** Kunci route (admin.<kunci>.…) => nama menu di panel. */
    private const MODUL = [
        'layanan' => 'Daftar Pelayanan',
        'data' => 'Data Kelurahan',
        'peta' => 'Peta Wilayah RW',
        'perangkat' => 'Struktur Organisasi',
        'sambutan' => 'Sambutan Lurah',
        'faq' => 'FAQ',
        'pengumuman' => 'Pengumuman',
        'tautan' => 'Tautan & Kanal',
        'pengurus' => 'Pengurus RT/RW',
        'statistik' => 'Statistik Kunjungan',
        'log' => 'Log Aktivitas',
        'blokir-ip' => 'Blokir IP',
        'akun' => 'Akun Admin',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return $response;
        }

        $nama = $request->route()?->getName();

        // Login/logout dicatat lewat event autentikasi (lihat AppServiceProvider).
        if ($nama === null || $nama === 'admin.logout' || ! $response->isRedirection()) {
            return $response;
        }

        $sesi = $request->hasSession() ? $request->session() : null;

        // Redirect karena validasi gagal = tidak ada perubahan, jangan dicatat.
        if ($sesi?->has('errors')) {
            return $response;
        }

        $aksi = match ($request->method()) {
            'POST' => 'Tambah',
            'DELETE' => 'Hapus',
            default => 'Ubah',
        };

        $kunci = explode('.', $nama)[1] ?? 'lainnya';
        $modul = self::MODUL[$kunci] ?? Str::headline($kunci);
        $status = $sesi?->get('status');

        LogAktivitas::catat(
            $aksi,
            $modul,
            is_string($status) && $status !== '' ? $status : $aksi.' data '.$modul.'.',
            $this->target($request),
            $request->user(),
        );

        return $response;
    }

    /** Nama/nomor data yang diubah, diambil dari model pada URL (mis. "RW 03 · Budi"). */
    private function target(Request $request): ?string
    {
        foreach ($request->route()?->parameters() ?? [] as $param) {
            if (! $param instanceof Model) {
                continue;
            }

            $bagian = [];

            if (($nomor = $param->getAttribute('nomor')) !== null) {
                $bagian[] = strtoupper(class_basename($param)).' '.sprintf('%02d', (int) $nomor);
            }

            foreach (['nama', 'judul', 'pertanyaan', 'nama_ketua', 'ip'] as $kolom) {
                $nilai = $param->getAttribute($kolom);

                if (filled($nilai)) {
                    $bagian[] = Str::limit((string) $nilai, 60);
                    break;
                }
            }

            return $bagian !== []
                ? implode(' · ', $bagian)
                : class_basename($param).' #'.$param->getKey();
        }

        return null;
    }
}