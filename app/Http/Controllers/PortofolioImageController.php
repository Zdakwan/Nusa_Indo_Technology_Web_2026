<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class PortofolioImageController extends Controller
{
    /**
     * Menyajikan gambar portofolio dari storage/app/public atau
     * public/images/portofolio tanpa bergantung pada symlink public/storage.
     */
    public function show(string $filename)
    {
        $filename = basename($filename);
        $path = 'portofolio/' . $filename;

        $headers = [
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ];

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->response($path, null, $headers);
        }

        $publicFile = public_path('images/portofolio/' . $filename);
        abort_unless(is_file($publicFile), 404);

        return response()->file($publicFile, $headers);
    }
}
