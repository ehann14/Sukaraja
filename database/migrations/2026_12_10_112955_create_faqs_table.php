<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pertanyaan yang sering diajukan (FAQ) di halaman Pelayanan.
     * Dikelola lewat panel admin (menu "FAQ"), jadi tidak perlu mengedit kode.
     */
    public function up(): void
    {
        if (! Schema::hasTable('faqs')) {
            Schema::create('faqs', function (Blueprint $table) {
                $table->id();
                $table->string('pertanyaan', 200);
                $table->text('jawaban');
                $table->unsignedSmallInteger('urutan')->default(1);
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }

        if (DB::table('faqs')->count() === 0) {
            $now = now();

            // Contoh awal: hanya merujuk fitur yang memang ada di website ini (tanpa janji kebijakan).
            // Periksa dan sesuaikan di menu admin "FAQ".
            $contoh = [
                ['Berapa lama surat selesai diproses?', "Lama proses berbeda untuk setiap layanan. Estimasi waktunya tertera pada kartu masing-masing layanan di halaman Pelayanan."],
                ['Apakah mengurus surat dikenakan biaya?', "Keterangan biaya tercantum pada setiap layanan di halaman Pelayanan. Bila ada yang meminta biaya di luar keterangan tersebut, silakan tanyakan atau laporkan melalui WhatsApp kelurahan."],
                ['Berkas apa saja yang harus saya bawa?', "Buka layanan yang Anda butuhkan di halaman Pelayanan untuk melihat daftar persyaratannya. Anda juga bisa mencentang berkas yang sudah siap agar tidak ada yang tertinggal."],
                ['Apakah surat bisa diurus oleh orang lain (diwakilkan)?', "Ketentuan perwakilan dapat berbeda untuk tiap layanan. Sebelum datang, tanyakan lebih dulu melalui WhatsApp kelurahan agar berkas yang dibawa lengkap dan tidak perlu bolak-balik."],
                ['Jam berapa kantor kelurahan buka?', "Jam layanan dan lokasi kantor ada di bagian Jam & Lokasi pada halaman Beranda, lengkap dengan tombol petunjuk arah."],
                ['Adakah layanan yang bisa diurus secara online?', "Beberapa layanan digital tersedia melalui Prima Sukaraja dan Smartkang. Tautannya ada di halaman Informasi."],
            ];

            DB::table('faqs')->insert(array_map(fn (array $item, int $i) => [
                'pertanyaan' => $item[0],
                'jawaban' => $item[1],
                'urutan' => $i + 1,
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ], $contoh, array_keys($contoh)));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};