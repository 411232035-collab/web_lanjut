<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with('anggota')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $transaksi,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_transaksi' => 'required|string|unique:transaksi,kode_transaksi',
            'jenis' => 'required|in:penjualan,pembelian,retur,pembayaran',
            'tanggal' => 'required|date',
            'pelanggan' => 'nullable|string|max:255',
            'anggota_id' => 'nullable|exists:anggota,id',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:draft,pending,selesai,dibatalkan',
            'keterangan' => 'nullable|string',
        ]);

        $transaksi = Transaksi::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dibuat',
            'data' => $transaksi,
        ], 201);
    }

    public function show($id)
    {
        $transaksi = Transaksi::with('anggota')->find($id);

        if (!$transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $transaksi,
        ]);
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'kode_transaksi' => 'string|unique:transaksi,kode_transaksi,' . $id,
            'jenis' => 'in:penjualan,pembelian,retur,pembayaran',
            'tanggal' => 'date',
            'pelanggan' => 'nullable|string|max:255',
            'anggota_id' => 'nullable|exists:anggota,id',
            'total' => 'numeric|min:0',
            'status' => 'in:draft,pending,selesai,dibatalkan',
            'keterangan' => 'nullable|string',
        ]);

        $transaksi->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil diperbarui',
            'data' => $transaksi,
        ]);
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan',
            ], 404);
        }

        $transaksi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dihapus',
        ]);
    }

    public function byJenis($jenis)
    {
        $transaksi = Transaksi::byJenis($jenis)->with('anggota')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $transaksi,
        ]);
    }
}
