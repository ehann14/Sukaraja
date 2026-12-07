<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PetaRwController extends Controller
{
    /**
     * Data RW SEMENTARA (tampilan saja).
     * Milestone 8: diganti data dari tabel `rws`.
     */
    public function index(): View
    {
        $rw = collect(range(1, 8))->map(fn (int $nomor) => [
            'nomor' => $nomor,
            'label' => sprintf('%02d', $nomor),
            'ketua' => '(isi nama)',
            'jumlah_rt' => '(isi)',
            'jumlah_penduduk' => '(isi)',
            'kontak' => '(isi nomor)',
        ]);

        return view('pages.peta-rw', ['rw' => $rw]);
    }
}