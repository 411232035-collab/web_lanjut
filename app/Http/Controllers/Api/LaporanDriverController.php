<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LaporanDriver;
use Illuminate\Http\Request;

class LaporanDriverController extends Controller
{
    /**
     * GET /api/laporan-kasus
     */
    public function index()
    {
        $laporan = LaporanDriver::with('anggota')->paginate(15);
        return response()->json([
            'success' => true,
            'data' => $laporan
        ]);
    }

    /**
     * POST /api/laporan-kasus
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'tanggal_laporan' => 'required|date',
            'tipe_kasus' => 'required|in:positif,suspect,kontak_erat,negatif',
            'gejala' => 'nullable|string',
            'lokasi_tes' => 'nullable|string',
            'tanggal_tes' => 'nullable|date',
            'tanggal_sembuh' => 'nullable|date',
            'catatan' => 'nullable|string',
        ]);

        $laporan = LaporanDriver::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Laporan kasus berhasil dibuat',
            'data' => $laporan
        ], 201);
    }

    /**
     * GET /api/laporan-kasus/{id}
     */
    public function show($id)
    {
        $laporan = LaporanDriver::with('anggota')->find($id);

        if (!$laporan) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $laporan
        ]);
    }

    /**
     * PUT /api/laporan-kasus/{id}
     */
    public function update(Request $request, $id)
    {
        $laporan = LaporanDriver::find($id);

        if (!$laporan) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'tipe_kasus' => 'in:positif,suspect,kontak_erat,negatif',
            'gejala' => 'nullable|string',
            'lokasi_tes' => 'nullable|string',
            'tanggal_tes' => 'nullable|date',
            'tanggal_sembuh' => 'nullable|date',
            'catatan' => 'nullable|string',
        ]);

        $laporan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil diperbarui',
            'data' => $laporan
        ]);
    }

    /**
     * DELETE /api/laporan-kasus/{id}
     */
    public function destroy($id)
    {
        $laporan = LaporanDriver::find($id);

        if (!$laporan) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan'
            ], 404);
        }

        $laporan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dihapus'
        ]);
    }

    /**
     * GET /api/laporan-kasus/anggota/{anggota_id}
     * Dapatkan laporan berdasarkan anggota
     */
    public function byAnggota($anggota_id)
    {
        $laporan = LaporanDriver::where('anggota_id', $anggota_id)
            ->with('anggota')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $laporan
        ]);
    }
}
