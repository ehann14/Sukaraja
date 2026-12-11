<?php

namespace App\Http\Controllers;

use App\Models\Kinerja;
use App\Models\Layanan;
use App\Models\Pengumuman;
use App\Models\Perangkat;
use App\Models\Rw;
use App\Models\Sambutan;
use Illuminate\Contracts\View\View;

class BerandaController extends Controller
{
    /**
     * 7 layanan utama yang ditampilkan sebagai slider di Beranda (urutan = urutan tampil).
     * Ganti isi daftar ini dengan slug layanan lain (lihat kolom `slug` di tabel `layanans`)
     * bila ingin mengubah layanan unggulan.
     */
    private const LAYANAN_UTAMA = [
        'surat-keterangan-domisili-tempat-tinggal',
        'surat-keterangan-tidak-mampu-sktm',
        'surat-keterangan-pengantar-skck',
        'surat-pengantar-atau-keterangan-kelahiran-untuk-pengurusan-akta-kelahiran',
        'surat-keterangan-kematian',
        'surat-keterangan-nikah',
        'surat-keterangan-ahli-waris',
    ];

    /**
     * Statistik Penduduk dihitung dari data RW (sama dengan halaman Data Kelurahan).
     * Keseluruhan Performa diatur dari admin (menu "Performa Layanan").
     */
    public function index(): View
    {
        $perangkat = Perangkat::urut()->get()->groupBy('tingkat');

        // Sambutan Lurah dikelola dari admin (menu "Sambutan Lurah"). Aman bila tabel belum dimigrasi.
        $sambutan = rescue(fn () => Sambutan::tunggal(), null, false);

        // Popup pengumuman dikelola dari admin (menu "Pengumuman"). Aman bila tabel belum dimigrasi.
        $pengumuman = rescue(fn () => Pengumuman::tunggal(), null, false);

        return view('pages.beranda', [
            'pengumuman' => $pengumuman?->sedangTampil() ? $pengumuman : null,
            'sambutan' => $sambutan?->aktif ? $sambutan : null,
            'lurah' => $perangkat->get(1)?->first(),
            'layananUtama' => $this->layananUtama(),
            'statistik' => $this->statistik(),
            'kinerja' => $this->kinerja(),
            'perangkat' => $perangkat,
        ]);
    }

    /** @return array<int, array{label: string, nilai: int}> */
    private function statistik(): array
    {
        $daftar = Rw::withCount('rts')->get();

        return [
            ['label' => 'Penduduk', 'nilai' => (int) $daftar->sum('laki_laki') + (int) $daftar->sum('perempuan')],
            ['label' => 'Kepala Keluarga', 'nilai' => (int) $daftar->sum('kk')],
            ['label' => 'RW', 'nilai' => $daftar->count()],
            ['label' => 'RT', 'nilai' => (int) $daftar->sum('rts_count')],
        ];
    }

    /** @return array<int, array{label: string, nilai: int}> */
    private function kinerja(): array
    {
        // Aman bila tabel `kinerjas` belum dimigrasi.
        $baris = rescue(fn () => Kinerja::urut()->get(), collect(), false);

        return $baris->map(fn (Kinerja $item) => [
            'label' => $item->label,
            'nilai' => max(0, min(100, $item->nilai)),
        ])->all();
    }

    /** @return \Illuminate\Support\Collection<int, array<string, mixed>> */
    private function layananUtama()
    {
        $terpilih = Layanan::query()
            ->whereIn('slug', self::LAYANAN_UTAMA)
            ->get()
            ->sortBy(fn (Layanan $item) => array_search($item->slug, self::LAYANAN_UTAMA, true))
            ->values();

        // Jika ada slug yang sudah dihapus dari database, lengkapi dengan layanan lain sampai 7.
        $kurang = count(self::LAYANAN_UTAMA) - $terpilih->count();
        if ($kurang > 0) {
            $terpilih = $terpilih->concat(
                Layanan::query()->whereNotIn('slug', $terpilih->pluck('slug'))->orderBy('id')->limit($kurang)->get()
            );
        }

        return $terpilih->map(fn (Layanan $item) => [
            'slug' => $item->slug,
            'nama' => $item->nama,
            'kategori' => $item->kategori,
            'estimasi' => $item->estimasi,
            'biaya' => $item->biaya,
            'gratis' => str_contains(mb_strtolower($item->biaya), 'gratis'),
            'jumlah_syarat' => count($item->daftarPersyaratan()),
            'ikon' => LayananController::IKON[$item->kategori] ?? LayananController::IKON['Administrasi Lainnya'],
        ])->values();
    }
}