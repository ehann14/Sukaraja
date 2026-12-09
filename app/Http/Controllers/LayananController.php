<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    /** Ikon SVG (isi <svg> bergaya garis) per kategori, dipakai di kartu dan chip kategori. */
    private const IKON = [
        'Semua' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'Kependudukan & Status' => '<rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="12" r="2"/><path d="M13 10h5M13 14h5"/>',
        'Pernikahan & Keagamaan' => '<path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7z"/>',
        'Kelahiran & Kematian' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'Pertanahan' => '<path d="M3 10.5 12 3l9 7.5V21H3z"/><path d="M9 21v-6h6v6"/>',
        'Sosial & Kesejahteraan' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
        'Ketenagakerjaan & Pendidikan' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>',
        'Administrasi Lainnya' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/>',
    ];

    /**
     * GET /pelayanan?kategori=Kependudukan&q=kartu
     *
     * Semua layanan selalu dikirim ke halaman, lalu disaring langsung di browser
     * (tanpa muat ulang). Query string hanya menentukan kondisi awal dan menjadi
     * cadangan bila JavaScript tidak aktif.
     */
    public function index(Request $request): View
    {
        $kategori = $request->query('kategori');
        $aktif = in_array($kategori, Layanan::KATEGORI, true) ? $kategori : 'Semua';
        $q = Str::limit(trim((string) $request->query('q', '')), 100, '');
        $qKecil = Str::lower($q);

        $semua = Layanan::query()
            ->orderBy('id')
            ->get()
            ->map(function (Layanan $item) use ($aktif, $qKecil) {
                $persyaratan = $item->daftarPersyaratan();
                $cari = Str::lower(implode(' ', [
                    $item->nama,
                    $item->kategori,
                    $item->deskripsi,
                    implode(' ', $persyaratan),
                ]));

                $cocokKategori = $aktif === 'Semua' || $item->kategori === $aktif;
                $cocokCari = $qKecil === '' || str_contains($cari, $qKecil);

                return [
                    'slug' => $item->slug,
                    'nama' => $item->nama,
                    'kategori' => $item->kategori,
                    'ikon' => self::IKON[$item->kategori] ?? self::IKON['Administrasi Lainnya'],
                    'estimasi' => $item->estimasi,
                    'hari' => $this->hariDariEstimasi($item->estimasi),
                    'biaya' => $item->biaya,
                    'gratis' => Str::contains(Str::lower($item->biaya), 'gratis'),
                    'deskripsi' => $item->deskripsi,
                    'persyaratan' => $persyaratan,
                    'cari' => $cari,
                    'cocok' => $cocokKategori && $cocokCari,
                ];
            });

        $jumlahPerKategori = $semua->countBy('kategori');

        $daftarKategori = collect(['Semua', ...Layanan::KATEGORI])->map(fn (string $nama) => [
            'nama' => $nama,
            'ikon' => self::IKON[$nama] ?? self::IKON['Semua'],
            'jumlah' => $nama === 'Semua' ? $semua->count() : (int) $jumlahPerKategori->get($nama, 0),
        ]);

        return view('pages.pelayanan', [
            'kategori' => $daftarKategori,
            'aktif' => $aktif,
            'q' => $q,
            'layanan' => $semua,
            'total' => $semua->count(),
            'totalGratis' => $semua->where('gratis', true)->count(),
            'totalKategori' => $jumlahPerKategori->count(),
        ]);
    }

    /** Ambil angka hari terkecil dari teks estimasi ("1-3 hari kerja" => 1). Dipakai untuk urutan "Tercepat". */
    private function hariDariEstimasi(string $estimasi): int
    {
        if (preg_match('/\d+/', $estimasi, $cocok)) {
            return (int) $cocok[0];
        }

        return Str::contains(Str::lower($estimasi), ['hari ini', 'langsung', 'segera']) ? 0 : 999;
    }
}