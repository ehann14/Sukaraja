<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Pertanyaan yang sering diajukan (FAQ), tampil di halaman Pelayanan.
 */
class FaqController extends Controller
{
    public function index(): View
    {
        return view('admin.faq.index', ['daftar' => Faq::urut()->get()]);
    }

    public function create(): View
    {
        return view('admin.faq.form', [
            'item' => new Faq([
                'urutan' => (int) Faq::max('urutan') + 1,
                'aktif' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Faq::create($this->validasi($request));

        return redirect()->route('admin.faq.index')->with('status', 'Pertanyaan berhasil ditambahkan.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faq.form', ['item' => $faq]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validasi($request));

        return redirect()->route('admin.faq.index')->with('status', 'Pertanyaan berhasil diperbarui.');
    }

    /** Aktif/nonaktifkan cepat dari daftar. */
    public function toggle(Faq $faq): RedirectResponse
    {
        $faq->update(['aktif' => ! $faq->aktif]);

        return redirect()->route('admin.faq.index')
            ->with('status', 'Pertanyaan '.($faq->aktif ? 'ditampilkan.' : 'disembunyikan.'));
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faq.index')->with('status', 'Pertanyaan berhasil dihapus.');
    }

    /** @return array<string, mixed> */
    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:200'],
            'jawaban' => ['required', 'string', 'max:1500'],
            'urutan' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'jawaban.max' => 'Jawaban maksimal 1500 karakter agar mudah dibaca.',
        ]);

        return [
            'pertanyaan' => $data['pertanyaan'],
            'jawaban' => $data['jawaban'],
            'urutan' => (int) $data['urutan'],
            'aktif' => $request->boolean('aktif'),
        ];
    }
}