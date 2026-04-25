<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KomentarForum;
use Illuminate\Http\Request;

class KomentarForumController extends Controller
{
    /**
     * GET /api/komentar-forum
     */
    public function index()
    {
        $komentar = KomentarForum::with('anggota', 'forumDiskusi')->paginate(15);
        return response()->json([
            'success' => true,
            'data' => $komentar
        ]);
    }

    /**
     * POST /api/komentar-forum
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'forum_diskusi_id' => 'required|exists:forum_diskusi,id',
            'anggota_id' => 'required|exists:anggota,id',
            'konten' => 'required|string',
        ]);

        $komentar = KomentarForum::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil ditambahkan',
            'data' => $komentar
        ], 201);
    }

    /**
     * GET /api/komentar-forum/{id}
     */
    public function show($id)
    {
        $komentar = KomentarForum::with('anggota', 'forumDiskusi')->find($id);

        if (!$komentar) {
            return response()->json([
                'success' => false,
                'message' => 'Komentar tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $komentar
        ]);
    }

    /**
     * PUT /api/komentar-forum/{id}
     */
    public function update(Request $request, $id)
    {
        $komentar = KomentarForum::find($id);

        if (!$komentar) {
            return response()->json([
                'success' => false,
                'message' => 'Komentar tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'konten' => 'string',
        ]);

        $komentar->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil diperbarui',
            'data' => $komentar
        ]);
    }

    /**
     * DELETE /api/komentar-forum/{id}
     */
    public function destroy($id)
    {
        $komentar = KomentarForum::find($id);

        if (!$komentar) {
            return response()->json([
                'success' => false,
                'message' => 'Komentar tidak ditemukan'
            ], 404);
        }

        $komentar->delete();

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil dihapus'
        ]);
    }

    /**
     * POST /api/komentar-forum/{id}/like
     */
    public function like($id)
    {
        $komentar = KomentarForum::find($id);

        if (!$komentar) {
            return response()->json([
                'success' => false,
                'message' => 'Komentar tidak ditemukan'
            ], 404);
        }

        $komentar->increment('likes');

        return response()->json([
            'success' => true,
            'message' => 'Komentar disukai',
            'data' => $komentar
        ]);
    }

    /**
     * GET /api/forum-diskusi/{forum_diskusi_id}/komentar
     */
    public function byForum($forum_diskusi_id)
    {
        $komentar = KomentarForum::where('forum_diskusi_id', $forum_diskusi_id)
            ->with('anggota')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $komentar
        ]);
    }
}
