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
     * Unggahan baru disimpan di public/images/portofolio (dan dicadangkan di
     * storage/app/public). Semua gambar lokal disajikan lewat route media agar
     * tidak bergantung pada symlink public/storage atau lokasi document root.
     * Data lama yang masih menyimpan "portofolio/xxx.png" tetap didukung, dan
     * fallback terakhir memakai URL /storage/portofolio.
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

        if (str_starts_with($clean, 'storage/')) {
            return asset($clean);
        }

        if (str_starts_with($clean, 'images/') || str_starts_with($clean, 'portofolio/')) {
            $filename = basename($clean);

            $inStorage = Storage::disk('public')->exists('portofolio/' . $filename);
            $inPublicImages = is_file(public_path('images/portofolio/' . $filename));

            // Alirkan lewat route media agar tidak bergantung pada lokasi
            // document root maupun symlink public/storage.
            if ($inStorage || $inPublicImages) {
                return route('portofolio.image.show', ['filename' => $filename]);
            }

            return str_starts_with($clean, 'images/')
                ? asset($clean)
                : asset('storage/' . $clean);
        }

        return asset('storage/' . $clean);
    }
}
