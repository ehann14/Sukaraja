<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LayananController extends Controller
{
    public function index(): View
    {
        return view('admin.layanan.index', [
            'layanan' => Layanan::orderBy('kategori')->orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.layanan.form', [
            'item' => new Layanan(['biaya' => 'Gratis']),
            'kategori' => Layanan::KATEGORI,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['slug'] = $this->buatSlug($data['nama']);

        Layanan::create($data);

        return redirect()->route('admin.layanan.index')->with('status', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan): View
    {
        return view('admin.layanan.form', [
            'item' => $layanan,
            'kategori' => Layanan::KATEGORI,
        ]);
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $data = $this->validasi($request);

        if ($data['nama'] !== $layanan->nama) {
            $data['slug'] = $this->buatSlug($data['nama'], $layanan->id);
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')->with('status', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('status', 'Layanan berhasil dihapus.');
    }

    /** @return array<string, string> */
    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(Layanan::KATEGORI)],
            'estimasi' => ['required', 'string', 'max:100'],
            'biaya' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'persyaratan' => ['required', 'string', 'max:3000'],
        ]);

        // Satu persyaratan per baris, baris kosong dibuang.
        $baris = array_filter(array_map('trim', preg_split('/\R/', $data['persyaratan']) ?: []));
        $data['persyaratan'] = implode("\n", $baris);

        return $data;
    }

    private function buatSlug(string $nama, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($nama) ?: 'layanan';
        $slug = $dasar;
        $urut = 2;

        while (Layanan::where('slug', $slug)->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))->exists()) {
            $slug = $dasar.'-'.$urut++;
        }

        return $slug;
    }
}