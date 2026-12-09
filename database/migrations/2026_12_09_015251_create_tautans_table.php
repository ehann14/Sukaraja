<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tautan & kanal resmi (Prima Sukaraja, Smartkan, Instagram, WhatsApp, dst.)
     * yang tampil di halaman Informasi, footer, dan tombol WhatsApp.
     * Dikelola lewat panel admin (menu "Tautan & Kanal").
     */
    public function up(): void
    {
        if (! Schema::hasTable('tautans')) {
            Schema::create('tautans', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 100);
                $table->string('jenis', 30)->default('lainnya'); // layanan | instagram | whatsapp | facebook | lainnya
                $table->string('url', 500);
                $table->string('deskripsi', 255)->nullable();
                $table->string('teks_tombol', 40)->nullable();
                $table->unsignedSmallInteger('urutan')->default(1);
                $table->boolean('aktif')->default(true);
                $table->timestamps();

                $table->index(['jenis', 'aktif', 'urutan']);
            });
        }

        if (DB::table('tautans')->count() > 0) {
            return;
        }

        $now = now();
        $kel = config('kelurahan');
        $nomor = preg_replace('/\D/', '', (string) ($kel['whatsapp'] ?? ''));

        $awal = [
            // Alamat Prima Sukaraja & Smartkan belum diketahui: dibuat nonaktif, isi URL lalu aktifkan lewat admin.
            ['judul' => 'Prima Sukaraja', 'jenis' => 'layanan', 'url' => 'https://contoh.go.id', 'deskripsi' => 'Akses layanan Prima Sukaraja langsung dari portal ini.', 'teks_tombol' => 'Buka Prima Sukaraja', 'urutan' => 1, 'aktif' => false],
            ['judul' => 'Smartkan', 'jenis' => 'layanan', 'url' => 'https://contoh.go.id', 'deskripsi' => 'Akses layanan Smartkan langsung dari portal ini.', 'teks_tombol' => 'Buka Smartkan', 'urutan' => 2, 'aktif' => false],
            ['judul' => 'Instagram', 'jenis' => 'instagram', 'url' => 'https://instagram.com/'.($kel['instagram'] ?? 'kelurahan'), 'deskripsi' => 'Berita, pengumuman, dan kegiatan terbaru Kelurahan Sukaraja kami bagikan lewat Instagram.', 'teks_tombol' => 'Buka Instagram', 'urutan' => 3, 'aktif' => true],
            ['judul' => 'WhatsApp', 'jenis' => 'whatsapp', 'url' => 'https://wa.me/'.$nomor, 'deskripsi' => 'Ada pertanyaan seputar pelayanan? Hubungi petugas kelurahan langsung lewat WhatsApp.', 'teks_tombol' => 'Hubungi Kami', 'urutan' => 4, 'aktif' => true],
        ];

        if (! empty($kel['facebook'])) {
            $awal[] = ['judul' => 'Facebook', 'jenis' => 'facebook', 'url' => 'https://facebook.com/'.$kel['facebook'], 'deskripsi' => 'Ikuti halaman Facebook kelurahan untuk informasi dan dokumentasi kegiatan.', 'teks_tombol' => 'Buka Facebook', 'urutan' => 5, 'aktif' => true];
        }

        DB::table('tautans')->insert(array_map(
            fn (array $baris) => $baris + ['created_at' => $now, 'updated_at' => $now],
            $awal
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('tautans');
    }
};