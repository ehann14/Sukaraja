<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perangkat;
use App\Models\Sambutan;
use App\Support\FotoPengurus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Sambutan Lurah di Beranda: teks, nama, jabatan, dan foto.
 * Hanya ada satu sambutan, jadi tidak ada daftar/tambah/hapus.
 */
class SambutanController extends Controller
{
    public function edit(): View
    {
        return view('admin.sambutan.edit', [
            'item' => Sambutan::tunggal(),
            'lurah' => Perangkat::urut()->where('tingkat', 1)->first(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string', 'max:3000'],
            'nama' => ['nullable', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'isi.max' => 'Teks sambutan maksimal 3000 karakter.',
        ]);

        $sambutan = Sambutan::tunggal();

        $sambutan->fill([
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'nama' => $data['nama'] ?? null,
            'jabatan' => $data['jabatan'],
            'aktif' => $request->boolean('aktif'),
            'foto' => $this->prosesFoto($request, $sambutan->foto),
        ])->save();

        return redirect()->route('admin.sambutan.edit')->with('status', 'Sambutan Lurah berhasil disimpan.');
    }

    /** Ganti / hapus / pertahankan foto. Mengembalikan path foto yang berlaku. */
    private function prosesFoto(Request $request, ?string $lama): ?string
    {
        if ($request->hasFile('foto')) {
            FotoPengurus::hapus($lama);

            return FotoPengurus::simpan($request->file('foto'));
        }

        if ($request->boolean('hapus_foto')) {
            FotoPengurus::hapus($lama);

            return null;
        }

        return $lama;
    }
}