<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BeritaUpdate;
use Illuminate\Http\Request;

class BeritaUpdateController extends Controller
{
    /**
     * GET /api/berita-update
     */
    public function index()
    {
        $berita = BeritaUpdate::published()->paginate(15);
        return response()->json([
            'success' => true,
            'data' => $berita
        ]);
    }

    /**
     * POST /api/berita-update
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'penulis' => 'nullable|string',
            'kategori' => 'in:update,edukasi,pemberitahuan,tips',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'dipublikasikan' => 'boolean',
        ]);

        // Handle gambar upload
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('berita', 'public');
            $validated['gambar'] = $path;
        }

        if ($request->dipublikasikan) {
            $validated['tanggal_publikasi'] = now();
        }

        $berita = BeritaUpdate::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dibuat',
            'data' => $berita
        ], 201);
    }

    /**
     * GET /api/berita-update/{id}
     */
    public function show($id)
    {
        $berita = BeritaUpdate::find($id);

        if (!$berita || (!$berita->dipublikasikan && auth()->guard('api')->guest())) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        // Increment views
        $berita->increment('views');

        return response()->json([
            'success' => true,
            'data' => $berita
        ]);
    }

    /**
     * PUT /api/berita-update/{id}
     */
    public function update(Request $request, $id)
    {
        $berita = BeritaUpdate::find($id);

        if (!$berita) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'judul' => 'string|max:255',
            'konten' => 'string',
            'penulis' => 'nullable|string',
            'kategori' => 'in:update,edukasi,pemberitahuan,tips',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'dipublikasikan' => 'boolean',
        ]);

        // Handle gambar upload
        if ($request->hasFile('gambar')) {
            if ($berita->gambar) {
                \Storage::disk('public')->delete($berita->gambar);
            }
            $path = $request->file('gambar')->store('berita', 'public');
            $validated['gambar'] = $path;
        }

        if ($request->dipublikasikan && !$berita->dipublikasikan) {
            $validated['tanggal_publikasi'] = now();
        }

        $berita->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil diperbarui',
            'data' => $berita
        ]);
    }

    /**
     * DELETE /api/berita-update/{id}
     */
    public function destroy($id)
    {
        $berita = BeritaUpdate::find($id);

        if (!$berita) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        if ($berita->gambar) {
            \Storage::disk('public')->delete($berita->gambar);
        }

        $berita->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus'
        ]);
    }

    /**
     * GET /api/berita-update/kategori/{kategori}
     */
    public function byKategori($kategori)
    {
        $berita = BeritaUpdate::byKategori($kategori)->published()->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $berita
        ]);
    }
}
