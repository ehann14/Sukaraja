<?php

namespace App\Http\Controllers;

use App\Models\Perangkat;
use Illuminate\Contracts\View\View;

class BerandaController extends Controller
{
    /**
     * Statistik & kinerja masih SEMENTARA (Milestone 3: tampilan saja).
     * Struktur organisasi sudah diambil dari tabel `perangkats`.
     */
    public function index(): View
    {
        $perangkat = Perangkat::urut()->get()->groupBy('tingkat');

        return view('pages.beranda', [
            'statistik' => [
                ['label' => 'Penduduk', 'nilai' => 0],
                ['label' => 'Kepala Keluarga', 'nilai' => 0],
                ['label' => 'RW', 'nilai' => 0],
                ['label' => 'RT', 'nilai' => 0],
            ],
            'kinerja' => [
                ['label' => 'Pelayanan', 'nilai' => 0],
                ['label' => 'Pemerintahan', 'nilai' => 0],
                ['label' => 'Sosial', 'nilai' => 0],
                ['label' => 'Ekonomi', 'nilai' => 0],
                ['label' => 'Pembangunan', 'nilai' => 0],
            ],
            'pimpinan' => $perangkat->get(1, collect()),
            'sekretariat' => $perangkat->get(2, collect()),
            'kepalaSeksi' => $perangkat->get(3, collect()),
        ]);
    }
}