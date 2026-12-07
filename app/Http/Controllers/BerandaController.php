<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class BerandaController extends Controller
{
    /**
     * Data di bawah ini SEMENTARA (Milestone 3: tampilan saja).
     * Milestone 4 s/d 8 menggantinya dengan data dari database.
     */
    public function index(): View
    {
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
            'lurah' => ['ikon' => '🏛️', 'jabatan' => 'Lurah'],
            'sekretaris' => ['ikon' => '🗂️', 'jabatan' => 'Sekretaris Kelurahan'],
            'kepalaSeksi' => [
                ['ikon' => '🏢', 'jabatan' => 'Kasi Pemerintahan'],
                ['ikon' => '🏗️', 'jabatan' => 'Kasi Ekonomi & Pembangunan'],
                ['ikon' => '🤝', 'jabatan' => 'Kasi Kesejahteraan Sosial'],
                ['ikon' => '🧾', 'jabatan' => 'Kasi Pelayanan Umum'],
            ],
        ]);
    }
}