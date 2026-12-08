<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perangkat;
use App\Support\FotoPengurus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD struktur organisasi kelurahan:
 * Lurah, Sekretaris, Bendahara, Kepala Seksi, dan Staf (nama, kontak, foto).
 */
class PerangkatController extends Controller
{
    public function index(): View
    {
        return view('admin.perangkat.index', [
            'perangkat' => Perangkat::urut()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $tingkat = (int) $request->query('tingkat', 3);
        if (! array_key_exists($tingkat, Perangkat::TINGKAT)) {
            $tingkat = 3;
        }

        return view('admin.perangkat.form', [
            'item' => new Perangkat([
                'tingkat' => $tingkat,
                'urutan' => (int) Perangkat::where('tingkat', $tingkat)->max('urutan') + 1,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['foto'] = $this->prosesFoto($request, null);

        Perangkat::create($data);

        return redirect()->route('admin.perangkat.index')->with('status', 'Data perangkat berhasil ditambahkan.');
    }

    public function edit(Perangkat $perangkat): View
    {
        return view('admin.perangkat.form', ['item' => $perangkat]);
    }

    public function update(Request $request, Perangkat $perangkat): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['foto'] = $this->prosesFoto($request, $perangkat->foto);

        $perangkat->update($data);

        return redirect()->route('admin.perangkat.index')->with('status', 'Data perangkat berhasil diperbarui.');
    }

    public function destroy(Perangkat $perangkat): RedirectResponse
    {
        $perangkat->delete();

        return redirect()->route('admin.perangkat.index')->with('status', 'Data perangkat berhasil dihapus.');
    }

    /* --------------------------- Helper --------------------------- */

    /** @return array<string, mixed> */
    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'jabatan' => ['required', 'string', 'max:100'],
            'tingkat' => ['required', 'integer', Rule::in(array_keys(Perangkat::TINGKAT))],
            'urutan' => ['required', 'integer', 'min:1', 'max:99'],
            'nama' => ['nullable', 'string', 'max:100'],
            'kontak' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{6,20}$/'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'kontak.regex' => 'Kontak hanya boleh berisi angka, spasi, tanda + - ( ) dan 6-20 karakter.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        return collect($data)->only(['jabatan', 'tingkat', 'urutan', 'nama', 'kontak'])->all();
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