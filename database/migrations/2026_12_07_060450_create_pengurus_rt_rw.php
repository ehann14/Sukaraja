<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Data pribadi Ketua RW: nama, kontak, foto.
        Schema::table('rws', function (Blueprint $table) {
            if (! Schema::hasColumn('rws', 'nama_ketua')) {
                $table->string('nama_ketua', 100)->nullable()->after('nomor');
            }
            if (! Schema::hasColumn('rws', 'kontak')) {
                $table->string('kontak', 20)->nullable()->after('nama_ketua');
            }
            if (! Schema::hasColumn('rws', 'foto')) {
                $table->string('foto')->nullable()->after('kontak');
            }
        });

        // Data Ketua RT (setiap RT milik satu RW).
        if (! Schema::hasTable('rts')) {
            Schema::create('rts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('rw_id')->constrained('rws')->cascadeOnDelete();
                $table->unsignedSmallInteger('nomor');
                $table->string('nama_ketua', 100)->nullable();
                $table->string('kontak', 20)->nullable();
                $table->string('foto')->nullable();
                $table->timestamps();

                $table->unique(['rw_id', 'nomor']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rts');

        Schema::table('rws', function (Blueprint $table) {
            $table->dropColumn(['nama_ketua', 'kontak', 'foto']);
        });
    }
};  