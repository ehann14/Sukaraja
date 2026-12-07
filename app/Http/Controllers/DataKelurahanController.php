<?php

namespace App\Http\Controllers;

use App\Models\Rw;
use Illuminate\Contracts\View\View;

class DataKelurahanController extends Controller
{
    /** Total SELALU dihitung di sini, tidak pernah diketik manual. */
    public function index(): View
    {
        $rw = Rw::orderBy('nomor')->get()->map(fn (Rw $item) => [
            'label' => sprintf('%02d', $item->nomor),
            'laki_laki' => $item->laki_laki,
            'perempuan' => $item->perempuan,
            'kk' => $item->kk,
            'total' => $item->laki_laki + $item->perempuan,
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
            'pengurus' => Rw::with('rts')->orderBy('nomor')->get(),
            'komposisi' => [
                ['label' => 'Laki-laki', 'persen' => $persen($laki)],
                ['label' => 'Perempuan', 'persen' => $persen($perempuan)],
            ],
        ]);
    }
}