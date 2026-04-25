<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JadwalShift;
use Illuminate\Http\Request;

class JadwalShiftController extends Controller
{
    /**
     * GET /api/jadwal-vaksinasi
     */
    public function index()
    {
        $jadwal = JadwalShift::with('anggota')->paginate(15);
        return response()->json([
            'success' => true,
            'data' => $jadwal
        ]);
    }

    /**
     * POST /api/jadwal-vaksinasi
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'dosis' => 'required|in:dosis1,dosis2,dosis3,booster',
            'tanggal_jadwal' => 'required|date',
            'lokasi_vaksin' => 'required|string',
            'jenis_vaksin' => 'nullable|string',
            'status' => 'in:terjadwal,selesai,dibatalkan',
            'tanggal_selesai' => 'nullable|date',
            'petugas_vaksin' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $jadwal = JadwalShift::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Jadwal vaksinasi berhasil dibuat',
            'data' => $jadwal
        ], 201);
    }

    /**
     * GET /api/jadwal-vaksinasi/{id}
     */
    public function show($id)
    {
        $jadwal = JadwalShift::with('anggota')->find($id);

        if (!$jadwal) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $jadwal
        ]);
    }

    /**
     * PUT /api/jadwal-vaksinasi/{id}
     */
    public function update(Request $request, $id)
    {
        $jadwal = JadwalShift::find($id);

        if (!$jadwal) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'tanggal_jadwal' => 'date',
            'lokasi_vaksin' => 'string',
            'jenis_vaksin' => 'nullable|string',
            'status' => 'in:terjadwal,selesai,dibatalkan',
            'tanggal_selesai' => 'nullable|date',
            'petugas_vaksin' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $jadwal->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil diperbarui',
            'data' => $jadwal
        ]);
    }

    /**
     * DELETE /api/jadwal-vaksinasi/{id}
     */
    public function destroy($id)
    {
        $jadwal = JadwalShift::find($id);

        if (!$jadwal) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal tidak ditemukan'
            ], 404);
        }

        $jadwal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil dihapus'
        ]);
    }

    /**
     * GET /api/jadwal-vaksinasi/anggota/{anggota_id}
     */
    public function byAnggota($anggota_id)
    {
        $jadwal = JadwalShift::where('anggota_id', $anggota_id)
            ->with('anggota')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $jadwal
        ]);
    }
}
