<?php

namespace Tests\Unit;

use App\Models\Portofolio;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortofolioImageUrlTest extends TestCase
{
    public function test_new_upload_path_uses_the_public_images_folder(): void
    {
        $portofolio = new Portofolio();
        $portofolio->gambar = 'images/portofolio/foto-baru.png';

        $this->assertSame(asset('images/portofolio/foto-baru.png'), $portofolio->gambar_url);
    }

    public function test_legacy_path_prefers_the_copy_in_public_images(): void
    {
        $directory = public_path('images/portofolio');
        $file = $directory . DIRECTORY_SEPARATOR . 'legacy-copy.png';

        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }
        file_put_contents($file, 'test');

        try {
            $portofolio = new Portofolio();
            $portofolio->gambar = 'portofolio/legacy-copy.png';

            $this->assertSame(asset('images/portofolio/legacy-copy.png'), $portofolio->gambar_url);
        } finally {
            @unlink($file);
        }
    }

    public function test_legacy_path_in_storage_uses_the_media_route(): void
    {
        Storage::disk('public')->put('portofolio/legacy-storage.png', 'test');

        try {
            $portofolio = new Portofolio();
            $portofolio->gambar = 'portofolio/legacy-storage.png';

            $this->assertSame(
                route('portofolio.image.show', ['filename' => 'legacy-storage.png']),
                $portofolio->gambar_url
            );
        } finally {
            Storage::disk('public')->delete('portofolio/legacy-storage.png');
        }
    }

    public function test_missing_legacy_file_falls_back_to_the_storage_url(): void
    {
        $portofolio = new Portofolio();
        $portofolio->gambar = 'portofolio/tidak-ada.png';

        $this->assertSame(asset('storage/portofolio/tidak-ada.png'), $portofolio->gambar_url);
    }

    public function test_media_route_streams_the_stored_file(): void
    {
        $contents = "\x89PNG\r\n\x1A\nportfolio-image";
        Storage::disk('public')->put('portofolio/media-route.png', $contents);

        try {
            $this->get(route('portofolio.image.show', ['filename' => 'media-route.png']))
                ->assertOk()
                ->assertHeader('Content-Type', 'image/png');
        } finally {
            Storage::disk('public')->delete('portofolio/media-route.png');
        }
    }

    public function test_upload_is_saved_inside_public_images(): void
    {
        $controller = new \App\Http\Controllers\Admin\PortofolioController();
        $method = new \ReflectionMethod($controller, 'storePortfolioImage');

        $file = \Illuminate\Http\UploadedFile::fake()->image('foto-portofolio.jpg', 120, 120);

        $path = $method->invoke($controller, $file);

        try {
            $this->assertStringStartsWith('images/portofolio/', $path);
            $this->assertFileExists(public_path($path));
            $this->assertTrue(Storage::disk('public')->exists('portofolio/' . basename($path)));
        } finally {
            @unlink(public_path($path));
            Storage::disk('public')->delete('portofolio/' . basename($path));
        }
    }
}
