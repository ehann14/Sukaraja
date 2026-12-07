<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class InformasiController extends Controller
{
    /**
     * Berita, pengumuman, dan kegiatan dipublikasikan lewat Instagram,
     * jadi halaman ini hanya mengarahkan warga ke kanal resmi kelurahan.
     * Milestone 4: nilai kontak dibaca dari tabel `pengaturans`.
     */
    public function index(): View
    {
        $kel = config('kelurahan');

        $kanal = [
            [
                'ikon' => '📸',
                'judul' => 'Instagram',
                'teks' => 'Berita, pengumuman, dan kegiatan terbaru Kelurahan Sukaraja kami bagikan lewat Instagram.',
                'tombol' => 'Buka Instagram',
                'url' => 'https://instagram.com/'.$kel['instagram'],
            ],
        ];

        if (! empty($kel['facebook'])) {
            $kanal[] = [
                'ikon' => '👍',
                'judul' => 'Facebook',
                'teks' => 'Ikuti halaman Facebook kelurahan untuk informasi dan dokumentasi kegiatan.',
                'tombol' => 'Buka Facebook',
                'url' => 'https://facebook.com/'.$kel['facebook'],
            ];
        }

        $kanal[] = [
            'ikon' => '💬',
            'judul' => 'WhatsApp',
            'teks' => 'Ada pertanyaan seputar pelayanan? Hubungi petugas kelurahan langsung lewat WhatsApp.',
            'tombol' => 'Hubungi Kami',
            'url' => 'https://wa.me/'.preg_replace('/[\s+\-().]/', '', $kel['whatsapp']),
        ];

        $kanal[] = [
            'ikon' => '🗂️',
            'judul' => 'Pelayanan',
            'teks' => 'Lihat jenis layanan administrasi beserta persyaratannya sebelum datang ke kantor kelurahan.',
            'tombol' => 'Lihat Pelayanan',
            'url' => route('pelayanan'),
        ];

        return view('pages.informasi', ['kanal' => $kanal]);
    }
}