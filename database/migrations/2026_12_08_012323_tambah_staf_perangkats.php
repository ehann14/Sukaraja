<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tingkat 4 = Staf. Kolom `tingkat` sudah berupa angka, jadi tidak ada
     * perubahan struktur tabel; migrasi ini hanya mengisi contoh jabatan staf
     * (bila belum ada) agar bagian Staf langsung tampil di halaman Tentang.
     */
    public function up(): void
    {
        if (DB::table('perangkats')->where('tingkat', 4)->exists()) {
            return;
        }

        $now = now();

        DB::table('perangkats')->insert(array_map(
            fn (array $baris) => $baris + ['tingkat' => 4, 'created_at' => $now, 'updated_at' => $now],
            [
                ['jabatan' => 'Staf Pelayanan', 'urutan' => 1],
                ['jabatan' => 'Staf Pemerintahan', 'urutan' => 2],
                ['jabatan' => 'Staf Administrasi', 'urutan' => 3],
                ['jabatan' => 'Staf Kesejahteraan Sosial', 'urutan' => 4],
            ]
        ));
    }

    public function down(): void
    {
        DB::table('perangkats')->where('tingkat', 4)->whereNull('nama')->delete();
    }
};