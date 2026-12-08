<?php

namespace App\Http\Controllers;

use App\Models\Rw;
use Illuminate\Contracts\View\View;

class PetaRwController extends Controller
{
    /**
     * Data RW (ketua, kontak, jumlah RT, KK, penduduk, tidak tetap, garis batas wilayah)
     * diambil dari tabel `rws` dan `rts`.
     */
    public function index(): View
    {
        $rw = Rw::with('rts')->orderBy('nomor')->get()->map(fn (Rw $item) => [
            'nomor' => $item->nomor,
            'label' => sprintf('%02d', $item->nomor),
            'ketua' => $item->nama_ketua ?: 'Belum diisi',
            'foto' => $item->foto_url,
            'jumlah_rt' => $item->rts->count(),
            'jumlah_kk' => number_format($item->kk, 0, ',', '.'),
            'jumlah_penduduk' => number_format($item->total, 0, ',', '.').' jiwa (L: '.number_format($item->laki_laki, 0, ',', '.').', P: '.number_format($item->perempuan, 0, ',', '.').')',
            'tidak_tetap' => $item->tidak_tetap > 0
                ? number_format($item->tidak_tetap, 0, ',', '.').' (L: '.number_format($item->tidak_tetap_laki_laki, 0, ',', '.').', P: '.number_format($item->tidak_tetap_perempuan, 0, ',', '.').')'
                : '0',
            'kontak' => $item->kontak ?: 'Belum diisi',
            'batas' => $item->batas_wilayah, // [[lat, lng], ...] atau null
        ]);

        return view('pages.peta-rw', ['rw' => $rw]);
    }
}