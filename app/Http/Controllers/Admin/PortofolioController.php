<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portofolio;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'gambar.min'   => 'Gagal: Ukuran gambar terlalu kecil. Maksimal 2 MB.',
            'gambar.max'   => 'Gagal: Ukuran gambar terlalu besar. Maksimal 5 MB.',
            'gambar.mimes' => 'Format gambar harus berupa: png, jpg, jpeg, gif, bmp, atau webp.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storePortfolioImage($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        Portofolio::create($data);

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $portofolio = Portofolio::findOrFail($id);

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
            'gambar.min'   => 'Gagal: Ukuran gambar terlalu kecil. Maksimal 2 MB.',
            'gambar.max'   => 'Gagal: Ukuran gambar terlalu besar. Maksimal 5 MB.',
            'gambar.mimes' => 'Format gambar harus berupa: png, jpg, jpeg, gif, bmp, atau webp.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
        ]);

        if ($request->hasFile('gambar')) {
            $this->deletePortfolioImage($portofolio->gambar);
            $data['gambar'] = $this->storePortfolioImage($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        $portofolio->update($data);

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $portofolio = Portofolio::findOrFail($id);

        if ($portofolio->gambar && Storage::disk('public')->exists($portofolio->gambar)) {
            Storage::disk('public')->delete($portofolio->gambar);
        }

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
            if ($portofolio->gambar && Storage::disk('public')->exists($portofolio->gambar)) {
                Storage::disk('public')->delete($portofolio->gambar);
            }
            $portofolio->delete();
        }

        return redirect()->back()->with('success', count($request->ids) . ' portofolio berhasil dihapus beserta file gambarnya.');
    }

    private function storePortfolioImage($file): string
    {
        $path = $file->store('portofolio', 'public');

        // Salin juga ke public/images/portofolio agar tetap aman jika symlink storage bermasalah
        try {
            $filename = basename($path);
            $targetDir = public_path('images/portofolio');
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

    private function deletePortfolioImage(?string $gambar): void
    {
        $val = trim((string) $gambar);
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

        $altPublic = public_path('images/' . ltrim(str_replace('portofolio/', 'portofolio/', $clean), '/'));
        if (is_file($altPublic)) {
            @unlink($altPublic);
        }
    }
}
