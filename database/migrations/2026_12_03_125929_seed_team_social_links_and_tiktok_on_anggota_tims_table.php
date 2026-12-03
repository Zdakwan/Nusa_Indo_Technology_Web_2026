<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('anggota_tims')) {
            return;
        }

        Schema::table('anggota_tims', function (Blueprint $table) {
            if (!Schema::hasColumn('anggota_tims', 'instagram')) {
                $table->string('instagram')->nullable()->after('foto');
            }
            if (!Schema::hasColumn('anggota_tims', 'linkedin')) {
                $table->string('linkedin')->nullable()->after('instagram');
            }
            if (!Schema::hasColumn('anggota_tims', 'github')) {
                $table->string('github')->nullable()->after('linkedin');
            }
            if (!Schema::hasColumn('anggota_tims', 'tiktok')) {
                $table->string('tiktok')->nullable()->after('github');
            }
        });

        $profiles = [
            'nauval' => [
                'instagram' => 'https://www.instagram.com/nauval247_',
                'linkedin'  => 'https://www.linkedin.com/in/muhamad-nauval-zdakwan-utomo-163749440',
                'github'    => 'https://github.com/Zdakwan',
            ],
            'mey' => [
                'instagram' => 'https://www.instagram.com/farlanflc',
                'linkedin'  => 'https://www.linkedin.com/in/mey-lujeng-b60749369',
                'github'    => 'https://github.com/meylandz',
                'tiktok'    => 'https://www.tiktok.com/@gacesssz',
            ],
            'syahrul' => [
                'instagram' => 'https://www.instagram.com/rull_syahrul06',
                'linkedin'  => 'https://www.linkedin.com/in/muhammad-syahrul-mubarok-005b66453',
                'github'    => 'https://github.com/4rullzzz',
            ],
        ];

        foreach ($profiles as $keyword => $links) {
            $row = DB::table('anggota_tims')
                ->whereRaw('LOWER(nama) LIKE ?', ['%' . $keyword . '%'])
                ->first();

            if ($row) {
                DB::table('anggota_tims')->where('id', $row->id)->update($links);
            }
        }
    }

    public function down(): void
    {
        // Data sync only
    }
};
