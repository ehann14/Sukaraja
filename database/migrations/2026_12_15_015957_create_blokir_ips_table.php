<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pemblokiran IP untuk login admin.
     * Satu baris per IP: menyimpan hitungan gagal login dan status blokir.
     */
    public function up(): void
    {
        if (Schema::hasTable('blokir_ips')) {
            return;
        }

        Schema::create('blokir_ips', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->unique();
            $table->unsignedTinyInteger('percobaan')->default(0);
            $table->boolean('diblokir')->default(false);
            $table->string('username_terakhir', 50)->nullable();
            $table->timestamp('gagal_terakhir_pada')->nullable();
            $table->timestamp('diblokir_pada')->nullable();
            $table->timestamps();

            $table->index('diblokir');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blokir_ips');
    }
};