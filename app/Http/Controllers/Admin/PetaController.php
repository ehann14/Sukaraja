<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rw;
use App\Support\BatasWilayah;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Peta wilayah RW: ringkasan + edit garis batas SAJA.
 * Tidak perlu mengisi data kependudukan RW untuk menggambar peta.
 */
class PetaController extends Controller
{
    public function index(): View
    {
        $rw = Rw::orderBy('nomor')->get();

        return view('admin.peta.index', [
            'rw' => $rw,
            'batas' => $rw
                ->filter(fn (Rw $x) => ! empty($x->batas_wilayah))
                ->map(fn (Rw $x) => ['nomor' => $x->nomor, 'titik' => $x->batas_wilayah])
                ->values(),
        ]);
    }

    /** Tambah RW baru cukup dengan nomornya, data lain default 0. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nomor' => ['required', 'integer', 'min:1', 'max:99', Rule::unique('rws', 'nomor')],
        ]);

        $rw = Rw::create(['nomor' => $data['nomor']]);

        return redirect()->route('admin.peta.edit', $rw)
            ->with('status', 'RW '.sprintf('%02d', $rw->nomor).' dibuat. Silakan gambar batas wilayahnya.');
    }

    public function edit(Rw $rw): View
    {
        $lainnya = Rw::whereNotNull('batas_wilayah')
            ->where('id', '!=', $rw->id)
            ->orderBy('nomor')
            ->get(['id', 'nomor', 'batas_wilayah'])
            ->map(fn (Rw $x) => ['nomor' => $x->nomor, 'titik' => $x->batas_wilayah])
            ->values()
            ->all();

        return view('admin.peta.edit', [
            'item' => $rw,
            'lainnya' => $lainnya,
        ]);
    }

    /** Hanya menyimpan kolom batas_wilayah, kolom lain tidak disentuh. */
    public function update(Request $request, Rw $rw): RedirectResponse
    {
        $data = $request->validate([
            'batas_wilayah' => ['nullable', 'string', 'max:500000'],
        ]);

        $rw->update([
            'batas_wilayah' => BatasWilayah::normalisasi($data['batas_wilayah'] ?? null),
        ]);

        return redirect()->route('admin.peta.index')
            ->with('status', 'Batas wilayah RW '.sprintf('%02d', $rw->nomor).' berhasil disimpan.');
    }
}