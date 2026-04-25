<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    /**
     * GET /api/anggota
     * Dapatkan semua anggota
     */
    public function index()
    {
        $anggota = Anggota::paginate(15);
        return response()->json([
            'success' => true,
            'message' => 'Data anggota berhasil diambil',
            'data' => $anggota
        ]);
    }

    /**
     * POST /api/anggota
     * Buat anggota baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:anggota',
            'no_hp' => 'required|string|unique:anggota',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
        ]);

        $anggota = Anggota::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Anggota berhasil dibuat',
            'data' => $anggota
        ], 201);
    }

    /**
     * GET /api/anggota/{id}
     * Dapatkan detail anggota
     */
    public function show($id)
    {
        $anggota = Anggota::with([
            'laporanDriver',
            'jadwalShift',
            'forumDiskusi'
        ])->find($id);

        if (!$anggota) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $anggota
        ]);
    }

    /**
     * PUT /api/anggota/{id}
     * Update anggota
     */
    public function update(Request $request, $id)
    {
        $anggota = Anggota::find($id);

        if (!$anggota) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama' => 'string|max:255',
            'email' => 'email|unique:anggota,email,' . $id,
            'no_hp' => 'string|unique:anggota,no_hp,' . $id,
            'alamat' => 'string',
            'tanggal_lahir' => 'date',
            'status_vaksin' => 'in:belum,dosis1,dosis2,dosis3,lengkap',
            'status_kesehatan' => 'string',
        ]);

        $anggota->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Anggota berhasil diperbarui',
            'data' => $anggota
        ]);
    }

    /**
     * DELETE /api/anggota/{id}
     * Hapus anggota
     */
    public function destroy($id)
    {
        $anggota = Anggota::find($id);

        if (!$anggota) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota tidak ditemukan'
            ], 404);
        }

        $anggota->delete();

        return response()->json([
            'success' => true,
            'message' => 'Anggota berhasil dihapus'
        ]);
    }
}
