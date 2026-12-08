<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Garis batas wilayah RW: JSON daftar titik [[lat, lng], ...].
        Schema::table('rws', function (Blueprint $table) {
            if (! Schema::hasColumn('rws', 'batas_wilayah')) {
                $table->longText('batas_wilayah')->nullable()->after('kk');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rws', function (Blueprint $table) {
            if (Schema::hasColumn('rws', 'batas_wilayah')) {
                $table->dropColumn('batas_wilayah');
            }
        });
    }
};