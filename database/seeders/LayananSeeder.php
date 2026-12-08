<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LayananSeeder extends Seeder
{
    private const DATA = [
        'Kependudukan & Status' => [
            'Surat Keterangan Belum Menikah',
            'Surat Keterangan Duda atau Janda',
            'Surat Keterangan Domisili Tempat Tinggal',
            'Surat Keterangan Beda Nama',
            'Surat Keterangan Beda Tahun Lahir',
            'Surat Keterangan Tidak Bekerja',
            'Surat Keterangan Belum Memiliki Ijazah',
            'Surat Keterangan Belum Memiliki Rumah',
            'Surat Keterangan Belum Memiliki PBB',
            'Surat Keterangan Orang Asing',
            'Surat Keterangan Anak Angkat',
            'Surat Keterangan Ghoib atau Ditinggalkan',
        ],
        'Pernikahan & Keagamaan' => [
            'Surat Keterangan Nikah',
            'Surat Keterangan Talak, Cerai, dan Rujuk (NTCR)',
            'Surat Keterangan Wali Nikah',
            'Surat Keterangan Dispensasi Nikah',
            'Surat Keterangan Isbat Nikah',
            'Surat Keterangan Domisili Masjid dan Sekolah',
            'Surat Keterangan Domisili Ibadah Haji',
        ],
        'Kelahiran & Kematian' => [
            'Surat Pengantar atau Keterangan Kelahiran untuk Pengurusan Akta Kelahiran',
            'Surat Keterangan Kematian',
            'Surat Pengantar Pemakaman',
        ],
        'Pertanahan' => [
            'Surat Pengantar Letter C ke Kecamatan',
            'Surat Keterangan Tanah',
            'Surat Keterangan Pemekaran Tanah',
            'Surat Keterangan Tanah Bekas Milik Adat',
            'Surat Keterangan Tidak Memiliki Akses Jalan',
            'Surat Kuasa Ahli Waris terkait Tanah',
        ],
        'Sosial & Kesejahteraan' => [
            'Pengajuan Penurunan Desil',
            'Surat Keterangan Tidak Mampu (SKTM)',
            'Surat Keterangan Disabilitas',
            'Surat Keterangan Penghasilan',
            'Surat Pengantar BPJS UHC untuk Kondisi Darurat',
            'Surat Keterangan Belum Memiliki Rumah',
            'Surat Keterangan Tidak Bekerja',
        ],
        'Ketenagakerjaan & Pendidikan' => [
            'Surat Izin atau Pengantar Tenaga Kerja Wanita (TKW) ke Luar Negeri',
            'Surat Keterangan Magang ke Luar Negeri',
            'Surat Keterangan Domisili Perusahaan dan Yayasan',
            'Surat Keterangan Domisili Prima Sukaraja',
        ],
        'Administrasi Lainnya' => [
            'Surat Keterangan Pengantar SKCK',
            'Surat Keterangan Pengantar PBB',
            'Surat Keterangan Ahli Waris',
            'Surat Kuasa Ahli Waris',
            'Surat Keterangan Pensiunan Janda',
            'Surat Keterangan Pengurusan Administrasi Lainnya sesuai Kebutuhan Masyarakat',
        ],
    ];

    private const DATA_CONTOH = [
        'kartu-keluarga',
        'ktp-pemula',
        'pindah-keluar',
        'akta-kematian',
        'akta-kematian-lebih-40-hari',
        'keterangan-usaha-sku',
        'testing',
    ];

    public function run(): void
    {
        DB::transaction(function () {
            Layanan::whereIn('slug', self::DATA_CONTOH)->delete();

            $terpakai = [];

            foreach (self::DATA as $kategori => $daftar) {
                foreach ($daftar as $nama) {
                    $dasar = Str::slug($nama);
                    $terpakai[$dasar] = ($terpakai[$dasar] ?? 0) + 1;
                    $slug = $terpakai[$dasar] > 1 ? $dasar.'-'.$terpakai[$dasar] : $dasar;

                    Layanan::updateOrCreate(['slug' => $slug], [
                        'nama' => $nama,
                        'kategori' => $kategori,
                        'estimasi' => '5 menit (jika berkas lengkap)',
                        'biaya' => 'Gratis',
                        'deskripsi' => 'Pelayanan '.$nama.' bagi warga Kelurahan Sukaraja.',
                        'persyaratan' => "Surat pengantar RT/RW\nFotokopi KK\nFotokopi KTP",
                    ]);
                }
            }
        });
    }
}