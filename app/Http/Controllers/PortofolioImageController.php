<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortofolioImageController extends Controller
{
    /**
     * Menyajikan gambar portofolio lama yang masih tersimpan di
     * storage/app/public tanpa bergantung pada symlink public/storage.
     */
    public function show(string $filename): StreamedResponse
    {
        $filename = basename($filename);
        $path = 'portofolio/' . $filename;

        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
