<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Statistik kunjungan website publik.
     * Tidak menyimpan IP maupun user agent mentah: pengunjung hanya berupa hash harian.
     */
    public function up(): void
    {
        if (Schema::hasTable('kunjungans')) {
            return;
        }

        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('halaman', 60);
            $table->string('visitor', 64);
            $table->string('perangkat', 10);
            $table->timestamp('created_at')->nullable();

            $table->index(['tanggal', 'halaman']);
            $table->index(['tanggal', 'visitor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};