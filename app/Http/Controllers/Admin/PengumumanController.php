<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Popup pengumuman di Beranda: judul, isi, tombol (opsional), dan jadwal tampil.
 * Hanya ada satu pengumuman, jadi tidak ada daftar/tambah/hapus.
 */
class PengumumanController extends Controller
{
    public function edit(): View
    {
        return view('admin.pengumuman.edit', ['item' => Pengumuman::tunggal()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'isi' => ['required', 'string', 'max:600'],
            'teks_tombol' => ['nullable', 'string', 'max:40', 'required_with:url_tombol'],
            'url_tombol' => ['nullable', 'string', 'max:255', 'required_with:teks_tombol'],
            'mulai' => ['nullable', 'date'],
            'selesai' => ['nullable', 'date', 'after_or_equal:mulai'],
        ], [
            'isi.max' => 'Isi pengumuman maksimal 600 karakter agar mudah dibaca.',
            'teks_tombol.required_with' => 'Isi teks tombol, atau kosongkan juga alamat tombol.',
            'url_tombol.required_with' => 'Isi alamat tombol, atau kosongkan juga teks tombol.',
            'selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        $pengumuman = Pengumuman::tunggal();

        $pengumuman->fill([
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'teks_tombol' => $data['teks_tombol'] ?? null,
            'url_tombol' => $data['url_tombol'] ?? null,
            'mulai' => $data['mulai'] ?? null,
            'selesai' => $data['selesai'] ?? null,
            'aktif' => $request->boolean('aktif'),
        ])->save();

        return redirect()->route('admin.pengumuman.edit')->with('status', 'Pengumuman berhasil disimpan.');
    }
}