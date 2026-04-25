<?php

namespace App\Http\Controllers;

use App\Models\ForumDiskusi;
use App\Models\KomentarForum;
use App\Models\Anggota;
use Illuminate\Http\Request;

class ForumDiskusiWebController extends Controller
{
    /**
     * Tampilkan daftar forum diskusi
     */
    public function index()
    {
        $forum = ForumDiskusi::with('anggota', 'komentarForum')
            ->latest('created_at')
            ->paginate(10);
        return view('forum-diskusi.index', ['forum' => $forum]);
    }

    /**
     * Tampilkan form buat diskusi
     */
    public function create()
    {
        $anggota = Anggota::all();
        return view('forum-diskusi.create', ['anggota' => $anggota]);
    }

    /**
     * Simpan diskusi baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'kategori' => 'in:umum,kesehatan,vaksinasi,pencegahan',
        ]);

        ForumDiskusi::create($validated);

        return redirect()->route('forum-diskusi.index')
            ->with('success', 'Diskusi berhasil dibuat');
    }

    /**
     * Tampilkan detail diskusi
     */
    public function show($id)
    {
        $forum = ForumDiskusi::with('anggota', 'komentarForum.anggota')->findOrFail($id);
        $forum->increment('views');

        return view('forum-diskusi.show', ['forum' => $forum]);
    }

    /**
     * Tampilkan form edit diskusi
     */
    public function edit($id)
    {
        $forum = ForumDiskusi::findOrFail($id);
        return view('forum-diskusi.edit', ['forum' => $forum]);
    }

    /**
     * Update diskusi
     */
    public function update(Request $request, $id)
    {
        $forum = ForumDiskusi::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'string|max:255',
            'konten' => 'string',
            'kategori' => 'in:umum,kesehatan,vaksinasi,pencegahan',
        ]);

        $forum->update($validated);

        return redirect()->route('forum-diskusi.show', $forum->id)
            ->with('success', 'Diskusi berhasil diperbarui');
    }

    /**
     * Hapus diskusi
     */
    public function destroy($id)
    {
        $forum = ForumDiskusi::findOrFail($id);
        $forum->delete();

        return redirect()->route('forum-diskusi.index')
            ->with('success', 'Diskusi berhasil dihapus');
    }

    /**
     * Tambah komentar di diskusi
     */
    public function addComment(Request $request, $id)
    {
        $forum = ForumDiskusi::findOrFail($id);

        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'konten' => 'required|string',
        ]);

        KomentarForum::create([
            'forum_diskusi_id' => $id,
            'anggota_id' => $validated['anggota_id'],
            'konten' => $validated['konten'],
        ]);

        return redirect()->route('forum-diskusi.show', $id)
            ->with('success', 'Komentar berhasil ditambahkan');
    }

    /**
     * Like komentar
     */
    public function likeComment($id)
    {
        $komentar = KomentarForum::findOrFail($id);
        $forum_id = $komentar->forum_diskusi_id;
        
        $komentar->increment('likes');

        return redirect()->route('forum-diskusi.show', $forum_id)
            ->with('success', 'Komentar disukai');
    }
}
