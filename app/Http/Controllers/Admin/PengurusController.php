<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rt;
use App\Models\Rw;
use App\Support\FotoPengurus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Halaman admin untuk mengisi data pribadi Ketua RW dan Ketua RT:
 * nama, kontak, dan foto.
 */
class PengurusController extends Controller
{
    public function index(): View
    {
        return view('admin.pengurus.index', [
            'rw' => Rw::with('rts')->orderBy('nomor')->get(),
        ]);
    }

    /* ----------------------------- RW ----------------------------- */

    public function editRw(Rw $rw): View
    {
        return view('admin.pengurus.rw-form', ['item' => $rw]);
    }

    public function updateRw(Request $request, Rw $rw): RedirectResponse
    {
        $data = $this->validasiPribadi($request);
        $data['foto'] = $this->prosesFoto($request, $rw->foto);

        $rw->update($data);

        return redirect()->route('admin.pengurus.index')
            ->with('status', 'Data Ketua RW '.sprintf('%02d', $rw->nomor).' berhasil disimpan.');
    }

    /* ----------------------------- RT ----------------------------- */

    public function createRt(Request $request): View
    {
        return view('admin.pengurus.rt-form', [
            'item' => new Rt(['rw_id' => $request->integer('rw') ?: null]),
            'daftarRw' => Rw::orderBy('nomor')->get(),
        ]);
    }

    public function storeRt(Request $request): RedirectResponse
    {
        $data = $this->validasiRt($request);
        $data['foto'] = $this->prosesFoto($request, null);

        Rt::create($data);

        return redirect()->route('admin.pengurus.index')->with('status', 'Data RT berhasil ditambahkan.');
    }

    public function editRt(Rt $rt): View
    {
        return view('admin.pengurus.rt-form', [
            'item' => $rt,
            'daftarRw' => Rw::orderBy('nomor')->get(),
        ]);
    }

    public function updateRt(Request $request, Rt $rt): RedirectResponse
    {
        $data = $this->validasiRt($request, $rt);
        $data['foto'] = $this->prosesFoto($request, $rt->foto);

        $rt->update($data);

        return redirect()->route('admin.pengurus.index')->with('status', 'Data RT berhasil diperbarui.');
    }

    public function destroyRt(Rt $rt): RedirectResponse
    {
        $rt->delete();

        return redirect()->route('admin.pengurus.index')->with('status', 'Data RT berhasil dihapus.');
    }

    /* --------------------------- Helper --------------------------- */

    /** @return array<string, mixed> */
    private function aturanPribadi(): array
    {
        return [
            'nama_ketua' => ['nullable', 'string', 'max:100'],
            'kontak' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{6,20}$/'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ];
    }

    /** @return array<string, mixed> */
    private function validasiPribadi(Request $request): array
    {
        $data = $request->validate($this->aturanPribadi(), [
            'kontak.regex' => 'Kontak hanya boleh berisi angka, spasi, tanda + - ( ) dan 6-20 karakter.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        return collect($data)->only(['nama_ketua', 'kontak'])->all();
    }

    /** @return array<string, mixed> */
    private function validasiRt(Request $request, ?Rt $rt = null): array
    {
        $request->validate([
            'rw_id' => ['required', 'integer', 'exists:rws,id'],
            'nomor' => [
                'required', 'integer', 'min:1', 'max:99',
                Rule::unique('rts', 'nomor')->where('rw_id', $request->input('rw_id'))->ignore($rt?->id),
            ],
        ], [
            'nomor.unique' => 'RT dengan nomor ini sudah ada di RW tersebut.',
        ]);

        return $this->validasiPribadi($request) + [
            'rw_id' => $request->integer('rw_id'),
            'nomor' => $request->integer('nomor'),
        ];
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