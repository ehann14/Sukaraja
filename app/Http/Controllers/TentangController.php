<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class TentangController extends Controller
{
    /**
     * Data profil SEMENTARA (tampilan saja).
     * Teks bertanda "(isi ...)" / "(Sesuaikan ...)" diganti data resmi kelurahan.
     */
    public function index(): View
    {
        return view('pages.tentang', [
            'sekilas' => 'Kelurahan Sukaraja adalah salah satu kelurahan di Kecamatan Cicendo, Kota Bandung. Kelurahan berperan sebagai ujung tombak pelayanan publik, pembinaan masyarakat, dan koordinasi pembangunan di tingkat wilayah. (Sesuaikan teks profil ini.)',
            'wilayah' => [
                'Kecamatan' => 'Cicendo',
                'Kota' => 'Bandung',
                'Provinsi' => 'Jawa Barat',
                'Luas Wilayah' => '(isi) ha',
                'Jumlah RW / RT' => '(isi) / (isi)',
            ],
            'visi' => 'Mewujudkan Sukaraja UNGGUL untuk Bandung UTAMA. (Sesuaikan dengan visi resmi.)',
            'misi' => [
                'Meningkatkan kualitas pelayanan publik yang cepat dan transparan',
                'Memperkuat partisipasi dan kegiatan masyarakat',
                'Mendukung pembangunan dan kebersihan lingkungan',
            ],
            'perangkat' => [
                'Lurah',
                'Sekretaris Kelurahan',
                'Kasi Pemerintahan',
                'Kasi Ekonomi & Pembangunan',
                'Kasi Kesejahteraan Sosial',
                'Kasi Pelayanan Umum',
            ],
        ]);
    }
}