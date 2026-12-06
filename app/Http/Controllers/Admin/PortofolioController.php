<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portofolio;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PortofolioController extends Controller
{
    public function index()
    {
        $portofolio = Portofolio::latest()->paginate(10);
        $layanan = Layanan::all();

        return view('admin.portofolio.index', compact('portofolio', 'layanan'));
    }

    public function store(Request $request)
    {
        $image = $this->portfolioImageFrom($request);

        $data = $request->validate([
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'required|string',
            'nama_klien'   => 'nullable|string|max:255',
            'link_project' => 'nullable|url|max:255',
            'tahun'        => 'nullable|string|max:4',
            'kategori'     => 'nullable|string|max:100',
            'layanan_id'   => 'required|exists:layanan,id',
            'rating'       => 'required|numeric|min:1|max:5',
            'fitur_utama'  => 'nullable|string',
            'teknologi'    => 'nullable|string|max:255',
            'gambar'       => 'nullable|image|mimes:png,jpg,jpeg,gif,bmp,webp|max:5120',
        ], [
            'gambar.max'   => 'Gagal: Ukuran gambar terlalu besar. Maksimal 5 MB.',
            'gambar.mimes' => 'Format gambar harus berupa: png, jpg, jpeg, gif, bmp, atau webp.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
        ]);

        if ($image) {
            $data['gambar'] = $this->storePortfolioImage($image);
        } else {
            unset($data['gambar']);
        }

        Portofolio::create($data);

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $portofolio = Portofolio::findOrFail($id);
        $image = $this->portfolioImageFrom($request);

        $data = $request->validate([
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'required|string',
            'nama_klien'   => 'nullable|string|max:255',
            'link_project' => 'nullable|url|max:255',
            'tahun'        => 'nullable|string|max:4',
            'kategori'     => 'nullable|string|max:100',
            'layanan_id'   => 'required|exists:layanan,id',
            'rating'       => 'required|numeric|min:1|max:5',
            'fitur_utama'  => 'nullable|string',
            'teknologi'    => 'nullable|string|max:255',
            'gambar'       => 'nullable|image|mimes:png,jpg,jpeg,gif,bmp,webp|max:5120',
        ], [
            'gambar.max'   => 'Gagal: Ukuran gambar terlalu besar. Maksimal 5 MB.',
            'gambar.mimes' => 'Format gambar harus berupa: png, jpg, jpeg, gif, bmp, atau webp.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
        ]);

        if ($image) {
            $this->deletePortfolioImage($portofolio->gambar);
            $data['gambar'] = $this->storePortfolioImage($image);
        } else {
            unset($data['gambar']);
        }

        $portofolio->update($data);

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $portofolio = Portofolio::findOrFail($id);

        $this->deletePortfolioImage($portofolio->gambar);
        $portofolio->delete();

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil dihapus.');
    }

    /**
     * Menghapus beberapa portofolio sekaligus beserta file gambarnya (Bulk Delete).
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:' . (new Portofolio())->getTable() . ',id',
        ]);

        $portofolios = Portofolio::whereIn('id', $request->ids)->get();

        foreach ($portofolios as $portofolio) {
            $this->deletePortfolioImage($portofolio->gambar);
            $portofolio->delete();
        }

        return redirect()->back()->with('success', count($request->ids) . ' portofolio berhasil dihapus beserta file gambarnya.');
    }

    /**
     * Ambil file upload dan beri pesan jelas bila file ditolak server
     * (misalnya karena melebihi upload_max_filesize PHP).
     */
    private function portfolioImageFrom(Request $request): ?UploadedFile
    {
        $file = $request->file('gambar');

        if (! $file instanceof UploadedFile) {
            return null;
        }

        if (! $file->isValid()) {
            $max = ini_get('upload_max_filesize') ?: '2M';

            throw ValidationException::withMessages([
                'gambar' => 'Gambar gagal diunggah. Pastikan ukuran file tidak melebihi batas server (' . $max . ') lalu coba lagi.',
            ]);
        }

        return $file;
    }

    /**
     * Simpan gambar langsung di dalam document root (public/images/portofolio)
     * agar tidak bergantung pada symlink public/storage yang sering bermasalah
     * di shared hosting.
     */
    private function storePortfolioImage(UploadedFile $file): string
    {
        $targetDir = public_path('images/portofolio');

        if (! is_dir($targetDir) && ! @mkdir($targetDir, 0775, true) && ! is_dir($targetDir)) {
            throw ValidationException::withMessages([
                'gambar' => 'Folder penyimpanan gambar tidak bisa dibuat. Periksa izin tulis folder public/images.',
            ]);
        }

        $extension = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::random(40) . '.' . $extension;

        try {
            $file->move($targetDir, $filename);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'gambar' => 'Gambar gagal disimpan. Periksa izin tulis folder public/images/portofolio.',
            ]);
        }

        // Simpan juga salinan di storage/app/public sebagai cadangan.
        try {
            $storedFile = $targetDir . DIRECTORY_SEPARATOR . $filename;
            if (is_readable($storedFile)) {
                Storage::disk('public')->put('portofolio/' . $filename, file_get_contents($storedFile));
            }
        } catch (\Throwable $e) {
            // Cadangan opsional, jangan gagalkan proses utama.
        }

        return 'images/portofolio/' . $filename;
    }

    private function deletePortfolioImage(?string $gambar): void
    {
        $val = trim((string) $gambar);

        if ($val === '' || str_starts_with($val, 'data:') || preg_match('~^https?://~i', $val)) {
            return;
        }

        $clean = ltrim($val, '/');

        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, strlen('storage/'));
        }

        $filename = basename($clean);

        $publicFile = str_starts_with($clean, 'images/')
            ? public_path($clean)
            : public_path('images/portofolio/' . $filename);

        if (is_file($publicFile)) {
            @unlink($publicFile);
        }

        $storagePath = str_starts_with($clean, 'images/')
            ? 'portofolio/' . $filename
            : $clean;

        if (Storage::disk('public')->exists($storagePath)) {
            Storage::disk('public')->delete($storagePath);
        }
    }
}
