<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('anggota_tims') && !Schema::hasColumn('anggota_tims', 'rasio_foto')) {
            Schema::table('anggota_tims', function (Blueprint $table) {
                $table->string('rasio_foto', 20)->nullable()->default('3/4')->after('foto');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('anggota_tims') && Schema::hasColumn('anggota_tims', 'rasio_foto')) {
            Schema::table('anggota_tims', function (Blueprint $table) {
                $table->dropColumn('rasio_foto');
            });
        }
    }
};
