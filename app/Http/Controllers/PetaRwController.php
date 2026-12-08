<?php

namespace App\Http\Controllers;

use App\Models\Rw;
use Illuminate\Contracts\View\View;

class PetaRwController extends Controller
{
    /**
     * Data RW (ketua, kontak, jumlah RT, penduduk, garis batas wilayah)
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
            'jumlah_penduduk' => number_format($item->total, 0, ',', '.'),
            'kontak' => $item->kontak ?: 'Belum diisi',
            'batas' => $item->batas_wilayah, // [[lat, lng], ...] atau null
        ]);

        return view('pages.peta-rw', ['rw' => $rw]);
    }
}