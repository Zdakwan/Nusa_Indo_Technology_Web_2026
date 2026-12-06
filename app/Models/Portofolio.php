<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Portofolio extends Model
{
    use HasFactory;

    protected $table = 'portofolio';

    // Semua kolom diizinkan untuk diisi massal kecuali 'id'
    protected $guarded = ['id'];

    // Relasi balik ke model Layanan (Setiap portofolio milik 1 layanan)
    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    /**
     * URL publik gambar portofolio.
     *
     * Unggahan baru disimpan di public/images/portofolio sehingga langsung
     * bisa diakses tanpa bergantung pada symlink storage. Data lama yang
     * masih menyimpan "portofolio/xxx.png" tetap didukung:
     * - gunakan salinan di public/images/portofolio bila ada,
     * - alirkan lewat route media bila file ada di storage/app/public,
     * - fallback terakhir ke /storage/portofolio.
     */
    public function getGambarUrlAttribute(): ?string
    {
        $path = trim((string) $this->gambar);

        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'data:') || preg_match('~^https?://~i', $path)) {
            return $path;
        }

        $clean = ltrim($path, '/');

        if (str_starts_with($clean, 'storage/') || str_starts_with($clean, 'images/')) {
            return asset($clean);
        }

        if (str_starts_with($clean, 'portofolio/')) {
            $filename = basename($clean);

            if (is_file(public_path('images/portofolio/' . $filename))) {
                return asset('images/portofolio/' . $filename);
            }

            if (Storage::disk('public')->exists($clean)) {
                return route('portofolio.image.show', ['filename' => $filename]);
            }
        }

        return asset('storage/' . $clean);
    }
}
