<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    /** GET /pelayanan?kategori=Kependudukan&q=kartu */
    public function index(Request $request): View
    {
        $kategori = $request->query('kategori');
        $aktif = in_array($kategori, Layanan::KATEGORI, true) ? $kategori : 'Semua';
        $q = Str::limit(trim((string) $request->query('q', '')), 100, '');

        $layanan = Layanan::query()
            ->when($aktif !== 'Semua', fn ($query) => $query->where('kategori', $aktif))
            ->when($q !== '', fn ($query) => $query->where('nama', 'like', '%'.addcslashes($q, '%_\\').'%'))
            ->orderBy('id')
            ->get()
            ->map(fn (Layanan $item) => [
                'slug' => $item->slug,
                'nama' => $item->nama,
                'kategori' => $item->kategori,
                'estimasi' => $item->estimasi,
                'biaya' => $item->biaya,
                'deskripsi' => $item->deskripsi,
                'persyaratan' => $item->daftarPersyaratan(),
            ]);

        return view('pages.pelayanan', [
            'kategori' => ['Semua', ...Layanan::KATEGORI],
            'aktif' => $aktif,
            'q' => $q,
            'layanan' => $layanan,
        ]);
    }
}