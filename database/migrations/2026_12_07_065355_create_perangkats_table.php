<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('perangkats')) {
            Schema::create('perangkats', function (Blueprint $table) {
                $table->id();
                $table->string('jabatan', 100);
                $table->unsignedTinyInteger('tingkat')->default(3); // 1 Lurah, 2 Sekretaris, 3 Kasi
                $table->unsignedSmallInteger('urutan')->default(1);
                $table->string('nama', 100)->nullable();
                $table->string('kontak', 20)->nullable();
                $table->string('foto')->nullable();
                $table->timestamps();

                $table->index(['tingkat', 'urutan']);
            });
        }

        if (DB::table('perangkats')->count() === 0) {
            $now = now();

            $awal = [
                ['jabatan' => 'Lurah', 'tingkat' => 1, 'urutan' => 1],
                ['jabatan' => 'Sekretaris Kelurahan', 'tingkat' => 2, 'urutan' => 1],
                ['jabatan' => 'Kasi Pemerintahan', 'tingkat' => 3, 'urutan' => 1],
                ['jabatan' => 'Kasi Ekonomi & Pembangunan', 'tingkat' => 3, 'urutan' => 2],
                ['jabatan' => 'Kasi Kesejahteraan Sosial', 'tingkat' => 3, 'urutan' => 3],
                ['jabatan' => 'Kasi Pelayanan Umum', 'tingkat' => 3, 'urutan' => 4],
            ];

            DB::table('perangkats')->insert(array_map(
                fn (array $baris) => $baris + ['created_at' => $now, 'updated_at' => $now],
                $awal
            ));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkats');
    }
};