<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Menyesuaikan tabel `perangkats` dengan bagan struktur organisasi terbaru.
 * Jalankan: php artisan db:seed --class=StrukturOrganisasiSeeder
 *
 * Tingkat: 1 Lurah, 2 Sekretaris, 3 Kepala Seksi, 4 Staf Pelaksana,
 *          5 Bendahara.
 */
class StrukturOrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        // Pertahankan foto yang sudah diunggah untuk jabatan yang sama.
        $fotoLama = DB::table('perangkats')->whereNotNull('foto')->pluck('foto', 'jabatan');
        $kontakLama = DB::table('perangkats')->whereNotNull('kontak')->pluck('kontak', 'jabatan');

        $data = [
            ['Lurah', 1, 1, 'R. Egie Gandara, SE., MM'],
            ['Sekretaris Lurah', 2, 1, 'Yuli Marfuah, SE'],
            ['Kasie Pemerintahan', 3, 1, 'Yusriansyah, S.I.P, M.I.P.'],
            ['Kasie Kesejahteraan Sosial', 3, 2, 'Asep Saepudin, S. IP'],
            ['Kasie Ekonomi Pembangunan dan Lingkungan Hidup', 3, 3, 'Hendrik Hermawan, S. IP'],
            ['Operator Layanan Operasional Seksi Pemerintahan', 4, 1, 'Ricky Feri Wiguna'],
            ['Penata Layanan Operasional Seksi Kesejahteraan Sosial', 4, 2, 'Amelia N. Pratamal, SE'],
            ['Operator Layanan Operasional Seksi Ekonomi Pembangunan dan LH', 4, 3, 'Ega Lismawati'],
            ['Bendahara', 5, 1, 'Yusriansyah, S.I.P, M.I.P.'],
        ];

        $now = now();

        DB::transaction(function () use ($data, $fotoLama, $kontakLama, $now) {
            DB::table('perangkats')->delete();

            DB::table('perangkats')->insert(array_map(
                fn (array $b) => [
                    'jabatan' => $b[0],
                    'tingkat' => $b[1],
                    'urutan' => $b[2],
                    'nama' => $b[3],
                    'kontak' => $kontakLama[$b[0]] ?? null,
                    'foto' => $fotoLama[$b[0]] ?? null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                $data
            ));
        });
    }
}