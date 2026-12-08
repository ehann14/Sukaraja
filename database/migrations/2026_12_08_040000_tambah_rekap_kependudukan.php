<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const KOLOM = [
        'islam', 'kristen', 'katolik', 'hindu', 'budha', 'kepercayaan', 'konghucu',
        'tidak_tetap_laki_laki', 'tidak_tetap_perempuan',
    ];

    public function up(): void
    {
        // Rekap agama & penduduk tidak tetap per RW.
        Schema::table('rws', function (Blueprint $table) {
            foreach (self::KOLOM as $kolom) {
                if (! Schema::hasColumn('rws', $kolom)) {
                    $table->unsignedInteger($kolom)->default(0);
                }
            }
        });

        // Keterangan rekap tingkat kelurahan (periode, sumber, WNI/WNA).
        if (! Schema::hasTable('rekap_kelurahans')) {
            Schema::create('rekap_kelurahans', function (Blueprint $table) {
                $table->id();
                $table->string('periode', 50);
                $table->string('sumber')->nullable();
                $table->unsignedInteger('wni')->default(0);
                $table->unsignedInteger('wna')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_kelurahans');

        Schema::table('rws', function (Blueprint $table) {
            $ada = array_values(array_filter(self::KOLOM, fn ($k) => Schema::hasColumn('rws', $k)));
            if ($ada) {
                $table->dropColumn($ada);
            }
        });
    }
};