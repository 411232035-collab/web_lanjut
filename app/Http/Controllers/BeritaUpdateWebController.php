<?php

namespace App\Http\Controllers;

use App\Models\BeritaUpdate;
use Illuminate\Http\Request;

class BeritaUpdateWebController extends Controller
{
    /**
     * Tampilkan daftar berita
     */
    public function index()
    {
        $berita = BeritaUpdate::published()
            ->latest('tanggal_publikasi')
            ->paginate(10);
        return view('berita-update.index', ['berita' => $berita]);
    }

    /**
     * Tampilkan form buat berita (admin)
     */
    public function create()
    {
        return view('berita-update.create');
    }

    /**
     * Simpan berita baru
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

        BeritaUpdate::create($validated);

        return redirect()->route('berita-update.index')
            ->with('success', 'Berita berhasil dibuat');
    }

    /**
     * Tampilkan detail berita
     */
    public function show($id)
    {
        $berita = BeritaUpdate::findOrFail($id);

        if (!$berita->dipublikasikan && !auth()->check()) {
            abort(404);
        }

        $berita->increment('views');

        return view('berita-update.show', ['berita' => $berita]);
    }

    /**
     * Tampilkan form edit berita (admin)
     */
    public function edit($id)
    {
        $berita = BeritaUpdate::findOrFail($id);
        return view('berita-update.edit', ['berita' => $berita]);
    }

    /**
     * Update berita
     */
    public function update(Request $request, $id)
    {
        $berita = BeritaUpdate::findOrFail($id);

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

        return redirect()->route('berita-update.show', $berita->id)
            ->with('success', 'Berita berhasil diperbarui');
    }

    /**
     * Hapus berita
     */
    public function destroy($id)
    {
        $berita = BeritaUpdate::findOrFail($id);

        if ($berita->gambar) {
            \Storage::disk('public')->delete($berita->gambar);
        }

        $berita->delete();

        return redirect()->route('berita-update.index')
            ->with('success', 'Berita berhasil dihapus');
    }

    /**
     * Filter berita berdasarkan kategori
     */
    public function byKategori($kategori)
    {
        $berita = BeritaUpdate::byKategori($kategori)
            ->published()
            ->latest('tanggal_publikasi')
            ->paginate(10);

        return view('berita-update.index', ['berita' => $berita, 'kategori' => $kategori]);
    }
}
