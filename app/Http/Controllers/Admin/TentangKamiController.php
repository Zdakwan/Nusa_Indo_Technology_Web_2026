<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnggotaTim;
use App\Models\TentangKami;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TentangKamiController extends Controller
{
    public function index()
    {
        $tentang = TentangKami::first() ?? new TentangKami();
        $tim = AnggotaTim::orderBy('id', 'asc')->get();

        return view('admin.tentang-kami.index', compact('tentang', 'tim'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'teks_kolaborasi_tim' => 'nullable|string',
            'teks_kolaborasi_serah_terima' => 'nullable|string',
            'foto_kolaborasi_tim' => 'nullable|image|mimes:png,jpg,jpeg,gif,bmp|max:2048',
            'foto_kolaborasi_serah_terima' => 'nullable|image|mimes:png,jpg,jpeg,gif,bmp|max:2048',
        ], [
            'foto_kolaborasi_tim.max' => 'Gagal: Ukuran foto tim terlalu besar. Maksimal 2 MB.',
            'foto_kolaborasi_tim.mimes' => 'Format foto tim harus berupa: png, jpg, jpeg, gif, atau bmp.',
            'foto_kolaborasi_serah_terima.max' => 'Gagal: Ukuran foto serah terima terlalu besar. Maksimal 2 MB.',
            'foto_kolaborasi_serah_terima.mimes' => 'Format foto serah terima harus berupa: png, jpg, jpeg, gif, atau bmp.',
        ]);

        try {
            $tentang = TentangKami::first() ?? new TentangKami();
            $data = $request->except(['_token', '_method', 'foto_kolaborasi_tim', 'foto_kolaborasi_serah_terima']);

            if ($request->hasFile('foto_kolaborasi_tim')) {
                $this->ensureLongTextColumn(TentangKami::class, 'foto_kolaborasi_tim');
                $this->deleteLegacyFile($tentang->foto_kolaborasi_tim);
                $data['foto_kolaborasi_tim'] = $this->encodeImageToBase64($request->file('foto_kolaborasi_tim'), 800, 75);
            }

            if ($request->hasFile('foto_kolaborasi_serah_terima')) {
                $this->ensureLongTextColumn(TentangKami::class, 'foto_kolaborasi_serah_terima');
                $this->deleteLegacyFile($tentang->foto_kolaborasi_serah_terima);
                $data['foto_kolaborasi_serah_terima'] = $this->encodeImageToBase64($request->file('foto_kolaborasi_serah_terima'), 800, 75);
            }

            TentangKami::updateOrCreate(['id' => 1], $data);

            return redirect()->back()->with('success', 'Informasi Tentang Kami berhasil diperbarui!');
        } catch (\Throwable $e) {
            $msg = $this->shortErrorMessage($e);
            Log::error('[TentangKami@updateProfil] ' . $msg);
            return redirect()->back()->withInput($request->except(['foto_kolaborasi_tim', 'foto_kolaborasi_serah_terima']))
                ->with('error', 'Gagal menyimpan profil: ' . $msg);
        }
    }

    public function storeTim(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:png,jpg,jpeg,gif,bmp|max:2048',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'github' => 'nullable|string|max:255',
            'tiktok' => 'nullable|string|max:255',
            'rasio_foto' => 'nullable|string|in:3/4,1/1,4/5,4/3,16/9,auto',
        ], [
            'foto.max' => 'Gagal: Ukuran foto anggota terlalu besar. Maksimal 2 MB.',
            'foto.mimes' => 'Format foto harus berupa: png, jpg, jpeg, gif, atau bmp.',
        ]);

        try {
            $this->ensureSocialColumns();
            $data['instagram'] = $this->normalizeSocialUrl($data['instagram'] ?? null, 'instagram');
            $data['linkedin']  = $this->normalizeSocialUrl($data['linkedin'] ?? null, 'linkedin');
            $data['github']    = $this->normalizeSocialUrl($data['github'] ?? null, 'github');
            $data['tiktok']    = $this->normalizeSocialUrl($data['tiktok'] ?? null, 'tiktok');
            $data['rasio_foto'] = $data['rasio_foto'] ?? '3/4';

            if ($request->hasFile('foto')) {
                $this->ensureLongTextColumn(AnggotaTim::class, 'foto');
                $data['foto'] = $this->encodeImageToBase64($request->file('foto'), 800, 82);
            }

            $this->ensureAutoIncrementId(AnggotaTim::class);

            try {
                AnggotaTim::create($data);
            } catch (\Throwable $insertErr) {
                if (str_contains($insertErr->getMessage(), "Field 'id' doesn't have a default value") || str_contains($insertErr->getMessage(), '1364')) {
                    $data['id'] = ((int) AnggotaTim::max('id')) + 1;
                    AnggotaTim::create($data);
                } else {
                    throw $insertErr;
                }
            }

            return redirect()->back()->with('success', 'Anggota tim berhasil ditambahkan.');
        } catch (\Throwable $e) {
            $msg = $this->shortErrorMessage($e);
            Log::error('[TentangKami@storeTim] ' . $msg);
            return redirect()->back()->withInput($request->except('foto'))
                ->with('error', 'Gagal menyimpan anggota: ' . $msg);
        }
    }

    public function updateTim(Request $request, $id)
    {
        $tim = AnggotaTim::findOrFail($id);
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:png,jpg,jpeg,gif,bmp|max:2048',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'github' => 'nullable|string|max:255',
            'tiktok' => 'nullable|string|max:255',
            'rasio_foto' => 'nullable|string|in:3/4,1/1,4/5,4/3,16/9,auto',
        ], [
            'foto.max' => 'Gagal: Ukuran foto anggota terlalu besar. Maksimal 2 MB.',
            'foto.mimes' => 'Format foto harus berupa: png, jpg, jpeg, gif, atau bmp.',
        ]);

        try {
            $this->ensureSocialColumns();
            $data['instagram'] = $this->normalizeSocialUrl($data['instagram'] ?? null, 'instagram');
            $data['linkedin']  = $this->normalizeSocialUrl($data['linkedin'] ?? null, 'linkedin');
            $data['github']    = $this->normalizeSocialUrl($data['github'] ?? null, 'github');
            $data['tiktok']    = $this->normalizeSocialUrl($data['tiktok'] ?? null, 'tiktok');
            $data['rasio_foto'] = $data['rasio_foto'] ?? '3/4';

            if ($request->hasFile('foto')) {
                $this->ensureLongTextColumn(AnggotaTim::class, 'foto');
                $this->deleteLegacyFile($tim->foto);
                $data['foto'] = $this->encodeImageToBase64($request->file('foto'), 800, 82);
            }

            $tim->update($data);

            return redirect()->back()->with('success', 'Data anggota tim diperbarui.');
        } catch (\Throwable $e) {
            $msg = $this->shortErrorMessage($e);
            Log::error('[TentangKami@updateTim] ' . $msg);
            return redirect()->back()->withInput($request->except('foto'))
                ->with('error', 'Gagal memperbarui anggota: ' . $msg);
        }
    }

    public function destroyTim($id)
    {
        $tim = AnggotaTim::findOrFail($id);
        $this->deleteLegacyFile($tim->foto);
        $tim->delete();

        return redirect()->back()->with('success', 'Anggota tim dihapus.');
    }

    private function ensureLongTextColumn(string $modelClass, string $column): void
    {
        try {
            $table = (new $modelClass())->getTable();
            $colInfo = DB::selectOne("SHOW COLUMNS FROM `{$table}` LIKE ?", [$column]);
            if ($colInfo && str_contains(strtolower((string) ($colInfo->Type ?? '')), 'longtext')) {
                return;
            }
            DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` LONGTEXT NULL");
        } catch (\Throwable $e) {
            Log::warning('[TentangKami] Auto-alter skip: ' . $this->shortErrorMessage($e));
        }
    }

    private function shortErrorMessage(\Throwable $e): string
    {
        $msg = preg_replace('/data:image\/[a-zA-Z0-9+.-]+;base64,[A-Za-z0-9+\/=]+/', '[BASE64_IMAGE]', $e->getMessage());
        return Str::limit((string) $msg, 220);
    }

    private function encodeImageToBase64(UploadedFile $file, int $maxDim = 500, int $quality = 70): string
    {
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $raw  = file_get_contents($file->getRealPath());
        $isTransparent = in_array($mime, ['image/png', 'image/webp'], true);

        if (function_exists('imagecreatefromstring') && in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            $img = @imagecreatefromstring($raw);
            if ($img !== false) {
                $width  = imagesx($img);
                $height = imagesy($img);

                if ($width > $maxDim || $height > $maxDim) {
                    $ratio     = min($maxDim / $width, $maxDim / $height);
                    $newWidth  = max(1, (int) round($width * $ratio));
                    $newHeight = max(1, (int) round($height * $ratio));
                    $resized   = imagecreatetruecolor($newWidth, $newHeight);

                    if ($isTransparent) {
                        imagealphablending($resized, false);
                        imagesavealpha($resized, true);
                        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                        imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
                    } else {
                        imagefill($resized, 0, 0, imagecolorallocate($resized, 255, 255, 255));
                    }

                    imagecopyresampled($resized, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagedestroy($img);
                    $img = $resized;
                } elseif ($isTransparent) {
                    imagealphablending($img, false);
                    imagesavealpha($img, true);
                }

                ob_start();
                if ($isTransparent) {
                    imagepng($img, null, 6);
                } else {
                    imagejpeg($img, null, $quality);
                }
                $compressed = ob_get_clean();
                imagedestroy($img);

                if ($compressed !== false && strlen($compressed) < strlen($raw)) {
                    $outMime = $isTransparent ? 'image/png' : 'image/jpeg';
                    return 'data:' . $outMime . ';base64,' . base64_encode($compressed);
                }
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($raw);
    }

    private function deleteLegacyFile(?string $path): void
    {
        if (!$path || str_starts_with($path, 'data:')) {
            return;
        }

        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        } catch (\Throwable $e) {
            // Abaikan error filesystem read-only di Vercel
        }
    }

    private function ensureAutoIncrementId(string $modelClass): void
    {
        try {
            $table = (new $modelClass())->getTable();
            DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
        } catch (\Throwable $e) {
            try {
                $table = (new $modelClass())->getTable();
                DB::statement("ALTER TABLE `{$table}` ADD PRIMARY KEY (`id`), MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
            } catch (\Throwable $e2) {
                Log::warning('[TentangKami] Auto-increment skip: ' . $this->shortErrorMessage($e2));
            }
        }
    }

    private function ensureSocialColumns(): void
    {
        try {
            $table = (new AnggotaTim())->getTable();
            foreach (['instagram', 'linkedin', 'github', 'tiktok'] as $col) {
                $exists = DB::selectOne("SHOW COLUMNS FROM `{$table}` LIKE ?", [$col]);
                if (!$exists) {
                    DB::statement("ALTER TABLE `{$table}` ADD COLUMN `{$col}` VARCHAR(255) NULL");
                }
            }
            if (!DB::selectOne("SHOW COLUMNS FROM `{$table}` LIKE 'rasio_foto'")) {
                DB::statement("ALTER TABLE `{$table}` ADD COLUMN `rasio_foto` VARCHAR(20) NULL DEFAULT '3/4'");
            }
        } catch (\Throwable $e) {
            Log::warning('[TentangKami] Auto-add social columns skip: ' . $this->shortErrorMessage($e));
        }
    }

    private function normalizeSocialUrl(?string $value, string $platform): ?string
    {
        $val = trim((string) $value);
        if ($val === '') {
            return null;
        }
        if (preg_match('/^https?:\/\//i', $val)) {
            return $val;
        }
        if (preg_match('/^(www\.)?(instagram\.com|linkedin\.com|github\.com|tiktok\.com)\//i', $val)) {
            return 'https://' . ltrim($val, '/');
        }
        $handle = ltrim($val, '@/');
        return match ($platform) {
            'instagram' => 'https://instagram.com/' . $handle,
            'linkedin'  => 'https://linkedin.com/in/' . $handle,
            'github'    => 'https://github.com/' . $handle,
            'tiktok'    => 'https://www.tiktok.com/@' . $handle,
            default     => 'https://' . $handle,
        };
    }
}
