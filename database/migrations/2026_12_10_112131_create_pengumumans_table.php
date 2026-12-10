<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Popup pengumuman di Beranda. Hanya ada satu baris; diubah lewat panel admin
     * (menu "Pengumuman"), jadi info mendadak (libur layanan, jadwal posyandu, dll.)
     * tidak perlu mengedit kode.
     */
    public function up(): void
    {
        if (! Schema::hasTable('pengumumans')) {
            Schema::create('pengumumans', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 120);
                $table->text('isi');
                $table->string('teks_tombol', 40)->nullable();
                $table->string('url_tombol')->nullable();
                $table->date('mulai')->nullable();
                $table->date('selesai')->nullable();
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }

        if (DB::table('pengumumans')->count() === 0) {
            $now = now();

            // Isi awal sama dengan popup lama di Beranda, supaya tampilan tidak berubah.
            DB::table('pengumumans')->insert([
                'judul' => 'Halo, Warga Sukaraja!',
                'isi' => 'Selamat datang di portal resmi Kelurahan Sukaraja. Kami siap membantu Anda mengurus layanan administrasi dengan mudah, cepat, dan transparan.',
                'teks_tombol' => 'Lihat Pelayanan',
                'url_tombol' => '/pelayanan',
                'mulai' => null,
                'selesai' => null,
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumumans');
    }
};