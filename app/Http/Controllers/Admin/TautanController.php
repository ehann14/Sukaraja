<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tautan;
use App\Support\PerkecilGambar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Tautan & kanal resmi: Prima Sukaraja, Smartkan, Instagram, WhatsApp, dan tautan lain.
 * Dipakai di halaman Informasi, footer, dan tombol WhatsApp website.
 */
class TautanController extends Controller
{
    /** Logo disimpan langsung di public/uploads/tautan (tanpa storage:link). */
    private const FOLDER_LOGO = 'uploads/tautan';

    /** Sisi terpanjang logo (px); logo hanya tampil sekitar 44 px. */
    private const MAKS_SISI_LOGO = 256;

    public function index(): View
    {
        return view('admin.tautan.index', [
            'daftar' => Tautan::urut()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $jenis = $request->query('jenis');

        return view('admin.tautan.form', [
            'item' => new Tautan([
                'jenis' => array_key_exists((string) $jenis, Tautan::JENIS) ? $jenis : 'layanan',
                'urutan' => (int) Tautan::max('urutan') + 1,
                'aktif' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Tautan::create($this->validasi($request, null));

        return redirect()->route('admin.tautan.index')->with('status', 'Tautan berhasil ditambahkan.');
    }

    public function edit(Tautan $tautan): View
    {
        return view('admin.tautan.form', ['item' => $tautan]);
    }

    public function update(Request $request, Tautan $tautan): RedirectResponse
    {
        $tautan->update($this->validasi($request, $tautan));

        return redirect()->route('admin.tautan.index')->with('status', 'Tautan berhasil diperbarui.');
    }

    /** Aktif/nonaktifkan cepat dari daftar. */
    public function toggle(Tautan $tautan): RedirectResponse
    {
        $tautan->update(['aktif' => ! $tautan->aktif]);

        return redirect()->route('admin.tautan.index')
            ->with('status', $tautan->judul.($tautan->aktif ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    public function destroy(Tautan $tautan): RedirectResponse
    {
        $this->hapusLogo($tautan->logo);
        $tautan->delete();

        return redirect()->route('admin.tautan.index')->with('status', 'Tautan berhasil dihapus.');
    }

    /** @return array<string, mixed> */
    private function validasi(Request $request, ?Tautan $tautan): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(array_keys(Tautan::JENIS))],
            'url' => ['required', 'string', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'teks_tombol' => ['nullable', 'string', 'max:40'],
            'urutan' => ['required', 'integer', 'min:1', 'max:99'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'hapus_logo' => ['nullable', 'boolean'],
        ], [
            'url.required' => 'Alamat tujuan wajib diisi.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Logo harus berformat PNG, JPG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $url = Tautan::normalisasiUrl($data['jenis'], $data['url']);

        // Hanya http/https yang boleh (mencegah tautan berbahaya).
        if (! preg_match('~^https?://~i', $url) || ! filter_var($url, FILTER_VALIDATE_URL)) {
            throw ValidationException::withMessages(['url' => 'Alamat tidak valid. Contoh: https://namasitus.go.id']);
        }

        // WhatsApp: nomor harus berupa angka (bukan teks contoh) dan tidak terlalu pendek.
        if ($data['jenis'] === 'whatsapp') {
            $mentah = trim($data['url']);

            if (! preg_match('~^https?://~i', $mentah) && ! preg_match('/^[\d+\s().-]+$/', $mentah)) {
                throw ValidationException::withMessages(['url' => 'Nomor WhatsApp hanya boleh berisi angka, mis. 081234567890.']);
            }

            if (preg_match('~^https://wa\.me/(\d+)~', $url, $cocok) && strlen($cocok[1]) < 9) {
                throw ValidationException::withMessages(['url' => 'Nomor WhatsApp terlalu pendek. Contoh: 081234567890.']);
            }
        }

        return [
            'judul' => $data['judul'],
            'jenis' => $data['jenis'],
            'url' => $url,
            'deskripsi' => $data['deskripsi'] ?? null,
            'teks_tombol' => $data['teks_tombol'] ?? null,
            'logo' => $this->prosesLogo($request, $tautan?->logo),
            'urutan' => (int) $data['urutan'],
            'aktif' => $request->boolean('aktif'),
        ];
    }

    /** Ganti / hapus / pertahankan logo. Mengembalikan path logo yang berlaku. */
    private function prosesLogo(Request $request, ?string $lama): ?string
    {
        if ($request->hasFile('logo')) {
            $this->hapusLogo($lama);

            // Logo otomatis diperkecil (lihat PerkecilGambar).
            return PerkecilGambar::simpan($request->file('logo'), self::FOLDER_LOGO, self::MAKS_SISI_LOGO, 85);
        }

        if ($request->boolean('hapus_logo')) {
            $this->hapusLogo($lama);

            return null;
        }

        return $lama;
    }

    /** Hanya file di folder uploads/tautan yang boleh dihapus. */
    private function hapusLogo(?string $path): void
    {
        if ($path && str_starts_with($path, self::FOLDER_LOGO.'/')) {
            File::delete(public_path($path));
        }
    }
}