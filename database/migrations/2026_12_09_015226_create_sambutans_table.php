<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sambutan Lurah di Beranda. Hanya ada satu baris; diubah lewat panel admin
     * (menu "Sambutan Lurah"), jadi teks dan foto tidak perlu diedit di kode.
     */
    public function up(): void
    {
        if (! Schema::hasTable('sambutans')) {
            Schema::create('sambutans', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 150);
                $table->text('isi');
                $table->string('nama', 100)->nullable();
                $table->string('jabatan', 100)->default('Lurah Sukaraja');
                $table->string('foto')->nullable();
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }

        if (DB::table('sambutans')->count() === 0) {
            $lurah = DB::table('perangkats')->where('tingkat', 1)->orderBy('urutan')->first();
            $now = now();

            DB::table('sambutans')->insert([
                'judul' => 'Sambutan Lurah Sukaraja',
                'isi' => "Selamat datang di portal resmi Kelurahan Sukaraja. Portal ini kami hadirkan agar warga dapat memperoleh informasi dan layanan administrasi dengan mudah, cepat, dan transparan.\n\nMari bersama-sama mewujudkan Sukaraja UNGGUL untuk Bandung UTAMA. Terima kasih atas kepercayaan dan dukungan seluruh warga.",
                'nama' => $lurah->nama ?? null,
                'jabatan' => 'Lurah Sukaraja',
                'foto' => null, // kosong = memakai foto Lurah dari menu Struktur Organisasi
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sambutans');
    }
};