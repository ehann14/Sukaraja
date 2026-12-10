<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Log aktivitas admin: siapa melakukan apa, kapan, dan dari IP mana.
     * user_id sengaja tanpa foreign key supaya log tetap ada walau akun dihapus.
     */
    public function up(): void
    {
        if (Schema::hasTable('log_aktivitas')) {
            return;
        }

        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('nama', 100);
            $table->string('aksi', 20);
            $table->string('modul', 60);
            $table->string('target', 100)->nullable();
            $table->string('deskripsi', 255);
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index('created_at');
            $table->index(['aksi', 'modul']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};