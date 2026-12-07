<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DataKelurahanController extends Controller
{
    /**
     * Angka per RW SEMENTARA (semua 0, sama seperti konsep).
     * Milestone 8: diganti data dari tabel `rws`. Total SELALU dihitung di sini,
     * tidak pernah diketik manual.
     */
    public function index(): View
    {
        $rw = collect(range(1, 8))->map(fn (int $nomor) => [
            'label' => sprintf('%02d', $nomor),
            'laki_laki' => 0,
            'perempuan' => 0,
            'kk' => 0,
        ])->map(fn (array $baris) => $baris + [
            'total' => $baris['laki_laki'] + $baris['perempuan'],
        ]);

        $laki = $rw->sum('laki_laki');
        $perempuan = $rw->sum('perempuan');
        $kk = $rw->sum('kk');
        $total = $laki + $perempuan;

        $persen = fn (int $jumlah): int => $total > 0 ? (int) round($jumlah / $total * 100) : 0;

        return view('pages.data-kelurahan', [
            'ringkasan' => [
                ['label' => 'Penduduk', 'nilai' => $total],
                ['label' => 'Kepala Keluarga', 'nilai' => $kk],
                ['label' => 'RW', 'nilai' => $rw->count()],
                ['label' => 'Laki-laki', 'nilai' => $laki],
            ],
            'rw' => $rw,
            'jumlah' => ['laki_laki' => $laki, 'perempuan' => $perempuan, 'kk' => $kk, 'total' => $total],
            'komposisi' => [
                ['label' => 'Laki-laki', 'persen' => $persen($laki)],
                ['label' => 'Perempuan', 'persen' => $persen($perempuan)],
            ],
        ]);
    }
}