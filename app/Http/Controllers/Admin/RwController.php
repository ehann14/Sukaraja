<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rw;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RwController extends Controller
{
    public function index(): View
    {
        $rw = Rw::orderBy('nomor')->get();

        return view('admin.data.index', [
            'rw' => $rw,
            'jumlah' => [
                'laki_laki' => $rw->sum('laki_laki'),
                'perempuan' => $rw->sum('perempuan'),
                'kk' => $rw->sum('kk'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.data.form', [
            'item' => new Rw(['laki_laki' => 0, 'perempuan' => 0, 'kk' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Rw::create($this->validasi($request));

        return redirect()->route('admin.data.index')->with('status', 'Data RW berhasil ditambahkan.');
    }

    public function edit(Rw $rw): View
    {
        return view('admin.data.form', ['item' => $rw]);
    }

    public function update(Request $request, Rw $rw): RedirectResponse
    {
        $rw->update($this->validasi($request, $rw));

        return redirect()->route('admin.data.index')->with('status', 'Data RW berhasil diperbarui.');
    }

    public function destroy(Rw $rw): RedirectResponse
    {
        $rw->delete();

        return redirect()->route('admin.data.index')->with('status', 'Data RW berhasil dihapus.');
    }

    /** @return array<string, int> */
    private function validasi(Request $request, ?Rw $rw = null): array
    {
        return $request->validate([
            'nomor' => ['required', 'integer', 'min:1', 'max:99', Rule::unique('rws', 'nomor')->ignore($rw?->id)],
            'laki_laki' => ['required', 'integer', 'min:0', 'max:9999999'],
            'perempuan' => ['required', 'integer', 'min:0', 'max:9999999'],
            'kk' => ['required', 'integer', 'min:0', 'max:9999999'],
        ]);
    }
}