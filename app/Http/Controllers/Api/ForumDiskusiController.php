<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ForumDiskusi;
use Illuminate\Http\Request;

class ForumDiskusiController extends Controller
{
    /**
     * GET /api/forum-diskusi
     */
    public function index()
    {
        $forum = ForumDiskusi::with('anggota', 'komentarForum')->paginate(15);
        return response()->json([
            'success' => true,
            'data' => $forum
        ]);
    }

    /**
     * POST /api/forum-diskusi
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'kategori' => 'in:umum,kesehatan,vaksinasi,pencegahan',
        ]);

        $forum = ForumDiskusi::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Diskusi berhasil dibuat',
            'data' => $forum
        ], 201);
    }

    /**
     * GET /api/forum-diskusi/{id}
     */
    public function show($id)
    {
        $forum = ForumDiskusi::with('anggota', 'komentarForum.anggota')->find($id);

        if (!$forum) {
            return response()->json([
                'success' => false,
                'message' => 'Diskusi tidak ditemukan'
            ], 404);
        }

        // Increment views
        $forum->increment('views');

        return response()->json([
            'success' => true,
            'data' => $forum
        ]);
    }

    /**
     * PUT /api/forum-diskusi/{id}
     */
    public function update(Request $request, $id)
    {
        $forum = ForumDiskusi::find($id);

        if (!$forum) {
            return response()->json([
                'success' => false,
                'message' => 'Diskusi tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'judul' => 'string|max:255',
            'konten' => 'string',
            'kategori' => 'in:umum,kesehatan,vaksinasi,pencegahan',
        ]);

        $forum->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Diskusi berhasil diperbarui',
            'data' => $forum
        ]);
    }

    /**
     * DELETE /api/forum-diskusi/{id}
     */
    public function destroy($id)
    {
        $forum = ForumDiskusi::find($id);

        if (!$forum) {
            return response()->json([
                'success' => false,
                'message' => 'Diskusi tidak ditemukan'
            ], 404);
        }

        $forum->delete();

        return response()->json([
            'success' => true,
            'message' => 'Diskusi berhasil dihapus'
        ]);
    }

    /**
     * POST /api/forum-diskusi/{id}/like
     */
    public function like($id)
    {
        $forum = ForumDiskusi::find($id);

        if (!$forum) {
            return response()->json([
                'success' => false,
                'message' => 'Diskusi tidak ditemukan'
            ], 404);
        }

        $forum->increment('likes');

        return response()->json([
            'success' => true,
            'message' => 'Diskusi disukai',
            'data' => $forum
        ]);
    }

    /**
     * GET /api/forum-diskusi/kategori/{kategori}
     */
    public function byKategori($kategori)
    {
        $forum = ForumDiskusi::where('kategori', $kategori)
            ->with('anggota')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $forum
        ]);
    }
}
