<?php

namespace App\Http\Controllers;

use App\Models\RekapKelurahan;
use App\Models\Rw;
use Illuminate\Contracts\View\View;

class DataKelurahanController extends Controller
{
    private const AGAMA = [
        'islam' => 'Islam',
        'kristen' => 'Kristen',
        'katolik' => 'Katolik',
        'hindu' => 'Hindu',
        'budha' => 'Budha',
        'kepercayaan' => 'Kepercayaan',
        'konghucu' => 'Konghucu',
    ];

    /** Semua total SELALU dihitung di sini, tidak pernah diketik manual. */
    public function index(): View
    {
        $daftar = Rw::withCount('rts')->orderBy('nomor')->get();
        $rekap = RekapKelurahan::latest('id')->first();

        $angka = fn (int $n): string => number_format($n, 0, ',', '.');

        $rw = $daftar->map(function (Rw $item) use ($angka) {
            $agama = collect(self::AGAMA)
                ->map(fn (string $nama, string $kolom) => $nama.' '.$angka($item->{$kolom}))
                ->implode(', ');

            return [
                'label' => sprintf('%02d', $item->nomor),
                'jumlah_rt' => $item->rts_count,
                'kk' => $angka($item->kk),
                'penduduk' => $angka($item->total).' jiwa (L: '.$angka($item->laki_laki).', P: '.$angka($item->perempuan).')',
                'agama' => $agama,
                'tidak_tetap' => $item->tidak_tetap > 0
                    ? $angka($item->tidak_tetap).' (L: '.$angka($item->tidak_tetap_laki_laki).', P: '.$angka($item->tidak_tetap_perempuan).')'
                    : '0',
            ];
        });

        $laki = (int) $daftar->sum('laki_laki');
        $perempuan = (int) $daftar->sum('perempuan');
        $total = $laki + $perempuan;
        $kk = (int) $daftar->sum('kk');
        $jumlahRt = (int) $daftar->sum('rts_count');

        $agamaTotal = collect(self::AGAMA)->map(fn (string $nama, string $kolom) => [
            'label' => $nama,
            'nilai' => $angka((int) $daftar->sum($kolom)),
        ])->values();

        $tidakTetapLaki = (int) $daftar->sum('tidak_tetap_laki_laki');
        $tidakTetapPerempuan = (int) $daftar->sum('tidak_tetap_perempuan');

        $persen = fn (int $jumlah): int => $total > 0 ? (int) round($jumlah / $total * 100) : 0;

        return view('pages.data-kelurahan', [
            'periode' => $rekap?->periode,
            'sumber' => $rekap?->sumber,
            'ringkasan' => [
                ['label' => 'Penduduk', 'nilai' => $total],
                ['label' => 'Kepala Keluarga', 'nilai' => $kk],
                ['label' => 'RT', 'nilai' => $jumlahRt],
                ['label' => 'RW', 'nilai' => $daftar->count()],
            ],
            'rw' => $rw,
            'total' => [
                'rt' => $angka($jumlahRt),
                'rw' => $angka($daftar->count()),
                'kk' => $angka($kk),
                'wni' => $rekap ? $angka($rekap->wni) : null,
                'wna' => $rekap ? $angka($rekap->wna) : null,
                'penduduk' => $angka($total),
                'laki_laki' => $angka($laki),
                'perempuan' => $angka($perempuan),
                'agama' => $agamaTotal,
                'agama_total' => $angka((int) $daftar->sum('total_agama')),
                'tidak_tetap_laki_laki' => $angka($tidakTetapLaki),
                'tidak_tetap_perempuan' => $angka($tidakTetapPerempuan),
                'tidak_tetap' => $angka($tidakTetapLaki + $tidakTetapPerempuan),
            ],
            'pengurus' => Rw::with('rts')->orderBy('nomor')->get(),
            'komposisi' => [
                ['label' => 'Laki-laki', 'persen' => $persen($laki)],
                ['label' => 'Perempuan', 'persen' => $persen($perempuan)],
            ],
        ]);
    }
}