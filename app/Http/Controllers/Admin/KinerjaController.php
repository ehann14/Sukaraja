<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kinerja;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Bagian "Keseluruhan Performa" di Beranda: nama indikator dan nilainya (0-100%).
 * Satu halaman, satu formulir; baris bisa diubah, ditambah, atau dihapus.
 */
class KinerjaController extends Controller
{
    private const MAKS_BARIS = 8;

    public function edit(): View
    {
        return view('admin.kinerja.edit', [
            'baris' => Kinerja::urut()->get(),
            'maks' => self::MAKS_BARIS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'baris' => ['required', 'array', 'min:1', 'max:'.self::MAKS_BARIS],
            'baris.*.id' => ['nullable', 'integer'],
            'baris.*.label' => ['required', 'string', 'max:60'],
            'baris.*.nilai' => ['required', 'integer', 'between:0,100'],
        ], [
            'baris.required' => 'Minimal harus ada satu indikator.',
            'baris.min' => 'Minimal harus ada satu indikator.',
            'baris.max' => 'Indikator maksimal '.self::MAKS_BARIS.' buah.',
            'baris.*.label.required' => 'Nama indikator wajib diisi.',
            'baris.*.label.max' => 'Nama indikator maksimal 60 karakter.',
            'baris.*.nilai.required' => 'Nilai wajib diisi.',
            'baris.*.nilai.integer' => 'Nilai harus berupa angka bulat.',
            'baris.*.nilai.between' => 'Nilai harus antara 0 sampai 100.',
        ]);

        DB::transaction(function () use ($data) {
            $ada = Kinerja::pluck('id')->all();
            $dikirim = [];

            foreach (array_values($data['baris']) as $i => $baris) {
                $isi = [
                    'label' => trim($baris['label']),
                    'nilai' => (int) $baris['nilai'],
                    'urutan' => $i + 1,
                ];

                $id = (int) ($baris['id'] ?? 0);

                if ($id > 0 && in_array($id, $ada, true)) {
                    Kinerja::whereKey($id)->first()?->update($isi);
                    $dikirim[] = $id;
                } else {
                    $dikirim[] = Kinerja::create($isi)->id;
                }
            }

            // Baris yang dihapus dari formulir ikut dihapus dari database.
            Kinerja::whereNotIn('id', $dikirim)->delete();
        });

        return redirect()->route('admin.kinerja.edit')->with('status', 'Performa layanan berhasil disimpan.');
    }
}