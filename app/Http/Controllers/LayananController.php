<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    private const KATEGORI = ['Kependudukan', 'Surat Keterangan'];

    /** GET /pelayanan?kategori=Kependudukan&q=kartu */
    public function index(Request $request): View
    {
        $kategori = $request->query('kategori');
        $aktif = in_array($kategori, self::KATEGORI, true) ? $kategori : 'Semua';
        $q = Str::limit(trim((string) $request->query('q', '')), 100, '');

        $layanan = $this->daftarLayanan()
            ->when($aktif !== 'Semua', fn ($daftar) => $daftar->where('kategori', $aktif))
            ->when($q !== '', fn ($daftar) => $daftar->filter(
                fn (array $item) => Str::contains(Str::lower($item['nama']), Str::lower($q))
            ))
            ->values();

        return view('pages.pelayanan', [
            'kategori' => ['Semua', ...self::KATEGORI],
            'aktif' => $aktif,
            'q' => $q,
            'layanan' => $layanan,
        ]);
    }

    /**
     * Daftar layanan SEMENTARA (isi array S di konsep).
     * Milestone 4 dan 7: diganti data dari tabel `layanans`.
     */
    private function daftarLayanan()
    {
        return collect([
            ['slug' => 'kartu-keluarga', 'nama' => 'Kartu Keluarga', 'kategori' => 'Kependudukan', 'estimasi' => '1 hari kerja', 'deskripsi' => 'Penerbitan atau perubahan Kartu Keluarga.', 'persyaratan' => ['Surat pengantar RT/RW', 'KK lama (jika ada)', 'KTP-el pemohon', 'Dokumen pendukung perubahan']],
            ['slug' => 'ktp-pemula', 'nama' => 'KTP Pemula', 'kategori' => 'Kependudukan', 'estimasi' => '14 hari kerja', 'deskripsi' => 'Pembuatan KTP elektronik pertama kali.', 'persyaratan' => ['Kartu Keluarga', 'Akta kelahiran', 'Surat pengantar RT/RW']],
            ['slug' => 'pindah-keluar', 'nama' => 'Pindah Keluar', 'kategori' => 'Kependudukan', 'estimasi' => '1 hari kerja', 'deskripsi' => 'Surat pindah untuk warga yang berpindah domisili.', 'persyaratan' => ['KK asli', 'KTP-el', 'Surat pengantar RT/RW']],
            ['slug' => 'akta-kematian', 'nama' => 'Akta Kematian', 'kategori' => 'Kependudukan', 'estimasi' => '7 hari kerja', 'deskripsi' => 'Dokumen akta kematian bagi warga yang meninggal.', 'persyaratan' => ['Surat keterangan kematian', 'KK dan KTP-el almarhum', 'KTP-el pelapor dan 2 saksi']],
            ['slug' => 'akta-kematian-lebih-40-hari', 'nama' => 'Akta Kematian Lebih 40 Hari', 'kategori' => 'Kependudukan', 'estimasi' => '7 hari kerja', 'deskripsi' => 'Pelaporan kematian lebih dari 40 hari sejak tanggal kejadian.', 'persyaratan' => ['Persyaratan akta kematian', 'Surat pernyataan keterlambatan', 'Dokumen pendukung dari kelurahan']],
            ['slug' => 'keterangan-usaha-sku', 'nama' => 'Keterangan Usaha (SKU)', 'kategori' => 'Surat Keterangan', 'estimasi' => '1 hari kerja', 'deskripsi' => 'Surat Keterangan Usaha bagi warga pelaku usaha di wilayah kelurahan.', 'persyaratan' => ['KTP-el dan KK', 'Surat pengantar RT/RW', 'Foto lokasi usaha']],
        ])->map(fn (array $item) => $item + ['biaya' => 'Gratis']);
    }
}