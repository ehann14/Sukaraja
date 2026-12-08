<?php

namespace Database\Seeders;

use App\Models\RekapKelurahan;
use App\Models\Rt;
use App\Models\Rw;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Rekap Data Kependudukan Kelurahan Sukaraja, Oktober 2026.
 * Jalankan: php artisan db:seed --class=RekapKependudukanSeeder
 *
 * Aman dijalankan berulang: nama ketua, kontak, foto, dan batas wilayah
 * yang sudah diisi admin tidak ditimpa.
 */
class RekapKependudukanSeeder extends Seeder
{
    /**
     * nomor RW => [jumlah RT, KK, laki-laki, perempuan,
     *              islam, kristen, katolik, hindu, budha, kepercayaan, konghucu,
     *              tidak tetap laki-laki, tidak tetap perempuan]
     */
    private const DATA = [
        1 => [8, 614, 683, 678, 1810, 37, 24, 2, 0, 0, 0, 90, 65],
        2 => [11, 1839, 1981, 1970, 3004, 120, 30, 2, 0, 0, 0, 457, 455],
        3 => [9, 582, 995, 1131, 2121, 40, 31, 0, 2, 0, 3, 100, 99],
        4 => [6, 413, 605, 564, 1124, 40, 24, 3, 2, 0, 0, 181, 180],
        5 => [7, 630, 1087, 999, 2230, 37, 54, 2, 2, 0, 0, 90, 89],
        6 => [5, 382, 750, 765, 1421, 66, 28, 3, 7, 0, 0, 136, 134],
        7 => [8, 445, 1965, 1883, 1715, 142, 27, 8, 14, 0, 15, 91, 90],
        8 => [5, 389, 361, 340, 1519, 42, 25, 2, 2, 0, 0, 0, 0],
        9 => [6, 611, 861, 920, 2261, 40, 31, 18, 21, 0, 5, 135, 134],
        10 => [6, 630, 745, 664, 1743, 48, 25, 2, 1, 0, 5, 180, 179],
    ];

    public function run(): void
    {
        DB::transaction(function () {
            foreach (self::DATA as $nomor => $d) {
                $rw = Rw::updateOrCreate(['nomor' => $nomor], [
                    'kk' => $d[1],
                    'laki_laki' => $d[2],
                    'perempuan' => $d[3],
                    'islam' => $d[4],
                    'kristen' => $d[5],
                    'katolik' => $d[6],
                    'hindu' => $d[7],
                    'budha' => $d[8],
                    'kepercayaan' => $d[9],
                    'konghucu' => $d[10],
                    'tidak_tetap_laki_laki' => $d[11],
                    'tidak_tetap_perempuan' => $d[12],
                ]);

                // Pastikan baris RT 1..N ada (nama ketua RT diisi admin kemudian).
                for ($rt = 1; $rt <= $d[0]; $rt++) {
                    Rt::firstOrCreate(['rw_id' => $rw->id, 'nomor' => $rt]);
                }
            }

            RekapKelurahan::updateOrCreate(['periode' => 'Oktober 2026'], [
                'sumber' => 'Laporan Akhir Bulan Oktober 2026 Kelurahan Sukaraja.',
                'wni' => 6536,
                'wna' => 0,
            ]);
        });
    }
}