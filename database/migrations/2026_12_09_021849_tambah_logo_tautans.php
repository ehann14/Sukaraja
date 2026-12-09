<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Logo opsional untuk tiap tautan (mis. logo Prima Sukaraja dan Smartkan). */
    public function up(): void
    {
        if (! Schema::hasColumn('tautans', 'logo')) {
            Schema::table('tautans', function (Blueprint $table) {
                $table->string('logo')->nullable()->after('teks_tombol');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tautans', 'logo')) {
            Schema::table('tautans', function (Blueprint $table) {
                $table->dropColumn('logo');
            });
        }
    }
};