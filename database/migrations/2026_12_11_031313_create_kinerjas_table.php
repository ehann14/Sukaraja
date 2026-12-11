<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Indikator "Keseluruhan Performa" di Beranda. Dikelola dari panel admin
     * (menu "Performa Layanan"), jadi angkanya tidak perlu diedit di kode.
     */
    public function up(): void
    {
        if (! Schema::hasTable('kinerjas')) {
            Schema::create('kinerjas', function (Blueprint $table) {
                $table->id();
                $table->string('label', 60);
                $table->unsignedTinyInteger('nilai')->default(0); // 0-100 (persen)
                $table->unsignedSmallInteger('urutan')->default(1);
                $table->timestamps();
            });
        }

        if (DB::table('kinerjas')->count() === 0) {
            $now = now();

            foreach (['Pelayanan', 'Pemerintahan', 'Sosial', 'Ekonomi', 'Pembangunan'] as $i => $label) {
                DB::table('kinerjas')->insert([
                    'label' => $label,
                    'nilai' => 0,
                    'urutan' => $i + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kinerjas');
    }
};