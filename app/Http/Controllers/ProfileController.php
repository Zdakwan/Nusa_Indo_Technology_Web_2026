<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Services\MobileApi;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI UPLOAD FOTO PROFIL
    |--------------------------------------------------------------------------
    |
    | Semua pengaturan format dan ukuran foto berada di sini.
    | Ukuran maksimal dihitung dalam KB.
    |
    */

    private const AVATAR_MAX_KB = 2048;

    private const AVATAR_ALLOWED_MIMES = [
        'jpg',
        'jpeg',
        'png',
    ];

    private const AVATAR_ALLOWED_TYPES = [
        'image/jpeg',
        'image/png',
    ];

    /**
     * Mengambil konfigurasi upload foto profil.
     */
    private function avatarConfig(): array
    {
        return [
            'maxKb' => self::AVATAR_MAX_KB,
            'maxBytes' => self::AVATAR_MAX_KB * 1024,
            'maxMb' => self::AVATAR_MAX_KB / 1024,
            'mimes' => self::AVATAR_ALLOWED_MIMES,
            'mimeTypes' => self::AVATAR_ALLOWED_TYPES,

            'accept' => implode(',', array_map(
                fn ($mime) => '.' . $mime,
                self::AVATAR_ALLOWED_MIMES
            )),
        ];
    }

    /**
     * Halaman profil client.
     */
    public function index()
    {
        $client = Auth::guard('client')->user();
        return view('profile.index', compact('client'));
    }

    /**
     * Halaman edit profil client.
     */
    public function edit()
    {
        $client = Auth::guard('client')->user();

        $avatarConfig = $this->avatarConfig();

        return view('profile.edit', compact(
            'client',
            'avatarConfig'
        ));
    }

    /**
     * Memperbarui profil client.
     */
    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();

        $avatarConfig = $this->avatarConfig();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:clients,email,' . $client->id,
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'company' => [
                'nullable',
                'string',
                'max:255',
            ],

            'position' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Validasi foto profil
            'avatar' => [
                'nullable',
                'image',
                'mimes:' . implode(',', $avatarConfig['mimes']),
                'max:' . $avatarConfig['maxKb'],
            ],

        ], [
            'avatar.image' => 'File yang diunggah harus berupa gambar.',
            'avatar.mimes' => 'Format foto harus berupa JPG, JPEG, atau PNG.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $oldAvatar = $client->avatar;
        $newAvatar = null;

        /*
        |--------------------------------------------------------------------------
        | SIMPAN FOTO BARU
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('avatar')) {
            $newAvatar = $this->storeAvatarFile($request->file('avatar'));

            if (!$newAvatar) {
                return back()->withInput()->withErrors(['avatar' => 'Foto gagal disimpan. Silakan coba kembali.']);
            }

            $validated['avatar'] = $newAvatar;
        }

        /*
        |--------------------------------------------------------------------------
        | PERBARUI DATA CLIENT
        |--------------------------------------------------------------------------
        */

        $client->update($validated);

        // Sinkronisasi perubahan profil ke aplikasi mobile (Android Native via Retrofit)
        app(MobileApi::class)->pushClient($client);

        /*
        |--------------------------------------------------------------------------
        | HAPUS FOTO LAMA
        |--------------------------------------------------------------------------
        |
        | Foto lama dihapus hanya jika foto baru berhasil disimpan.
        |
        */

        if (
            $newAvatar &&
            $oldAvatar &&
            $oldAvatar !== $newAvatar &&
            Storage::disk('public')->exists($oldAvatar)
        ) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Menghapus foto profil client.
     */
    public function deleteAvatar()
    {
        $client = Auth::guard('client')->user();

        $oldAvatar = $client->avatar;

        $client->update([
            'avatar' => null,
        ]);

        if (
            $oldAvatar &&
            Storage::disk('public')->exists($oldAvatar)
        ) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil dihapus!');
    }

    private function storeAvatarFile($file): ?string
    {
        $path = $file->store('avatars', 'public');
        if (!$path) {
            return null;
        }

        try {
            $filename = basename($path);
            $targetDir = public_path('images/avatars');
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0775, true);
            }
            if (is_dir($targetDir) && is_readable($file->getRealPath())) {
                @copy($file->getRealPath(), $targetDir . DIRECTORY_SEPARATOR . $filename);
            }
        } catch (\Throwable $e) {
            // Abaikan kegagalan salinan tambahan
        }

        return $path;
    }

    private function deleteAvatarFile(?string $avatar): void
    {
        $val = trim((string) $avatar);
        if ($val === '' || str_starts_with($val, 'data:') || preg_match('/^https?:\/\//i', $val)) {
            return;
        }

        $clean = ltrim($val, '/');
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, 8);
        }

        if (Storage::disk('public')->exists($clean)) {
            Storage::disk('public')->delete($clean);
        }

        $filename = basename($clean);
        $publicImg = public_path('images/avatars/' . $filename);
        if (is_file($publicImg)) {
            @unlink($publicImg);
        }
    }
}
