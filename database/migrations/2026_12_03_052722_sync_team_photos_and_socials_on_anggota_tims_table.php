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
        });

        $imgDir = public_path('images');
        $files  = is_dir($imgDir) ? array_diff(scandir($imgDir), ['.', '..']) : [];

        $findLatest = function (string $prefix) use ($imgDir, $files): ?string {
            $matches = [];
            foreach ($files as $file) {
                if (preg_match('/^' . preg_quote($prefix, '/') . '\.(jpe?g|png|webp)$/i', $file)) {
                    $full = $imgDir . DIRECTORY_SEPARATOR . $file;
                    if (is_file($full)) {
                        $matches[$file] = filemtime($full) ?: 0;
                    }
                }
            }
            if (empty($matches)) {
                return null;
            }
            arsort($matches);
            return 'images/' . array_key_first($matches);
        };

        $members = [
            ['keyword' => 'nauval',  'prefix' => 'nauval',  'github' => 'https://github.com/Zdakwan'],
            ['keyword' => 'mey',     'prefix' => 'mey',     'github' => 'https://github.com/meylandz'],
            ['keyword' => 'syahrul', 'prefix' => 'syahrul', 'github' => 'https://github.com/4rullzzz'],
            ['keyword' => 'sofia',   'prefix' => 'sofia',   'github' => null],
        ];

        foreach ($members as $m) {
            $row = DB::table('anggota_tims')
                ->whereRaw('LOWER(nama) LIKE ?', ['%' . $m['keyword'] . '%'])
                ->first();
            if (!$row) {
                continue;
            }

            $updates = [];
            $imgPath = $findLatest($m['prefix']);
            if ($imgPath) {
                $updates['foto'] = $imgPath;
            }
            if ($m['github'] && empty($row->github)) {
                $updates['github'] = $m['github'];
            }

            if (!empty($updates)) {
                DB::table('anggota_tims')->where('id', $row->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        // Data sync only; no destructive rollback
    }
};
