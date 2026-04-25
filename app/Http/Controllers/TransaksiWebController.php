<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiWebController extends Controller
{
    /**
     * Tampilkan daftar transaksi
     */
    public function index(Request $request)
    {
        $query = Transaksi::with('anggota');

        // Filter berdasarkan jenis
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%$search%")
                  ->orWhere('pelanggan', 'like', "%$search%")
                  ->orWhere('keterangan', 'like', "%$search%");
            });
        }

        $transaksi = $query->orderByDesc('tanggal')->paginate(15);
        
        // Hitung statistik
        $totalRevenue = Transaksi::where('jenis', 'penjualan')->where('status', 'selesai')->sum('total');
        $totalPembelian = Transaksi::where('jenis', 'pembelian')->where('status', 'selesai')->sum('total');
        $transaksiHariIni = Transaksi::whereDate('tanggal', Carbon::today())->count();
        $transaksiMenunggu = Transaksi::where('status', 'pending')->count();

        return view('transaksi.index', [
            'transaksi' => $transaksi,
            'totalRevenue' => $totalRevenue,
            'totalPembelian' => $totalPembelian,
            'transaksiHariIni' => $transaksiHariIni,
            'transaksiMenunggu' => $transaksiMenunggu,
        ]);
    }

    /**
     * Tampilkan form tambah transaksi
     */
    public function create()
    {
        $anggota = Anggota::all();
        $jenis = ['penjualan', 'pembelian', 'retur', 'pembayaran'];
        
        // Generate kode transaksi
        $kodeTransaksi = 'TRX-' . date('YmdHis');

        return view('transaksi.create', [
            'anggota' => $anggota,
            'jenis' => $jenis,
            'kodeTransaksi' => $kodeTransaksi,
        ]);
    }

    /**
     * Simpan transaksi baru
     */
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

        Transaksi::create($validated);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

    /**
     * Tampilkan detail transaksi
     */
    public function show($id)
    {
        $transaksi = Transaksi::with('anggota')->findOrFail($id);

        return view('transaksi.show', [
            'transaksi' => $transaksi,
        ]);
    }

    /**
     * Tampilkan form edit transaksi
     */
    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $anggota = Anggota::all();
        $jenis = ['penjualan', 'pembelian', 'retur', 'pembayaran'];

        return view('transaksi.edit', [
            'transaksi' => $transaksi,
            'anggota' => $anggota,
            'jenis' => $jenis,
        ]);
    }

    /**
     * Update transaksi
     */
    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $validated = $request->validate([
            'kode_transaksi' => 'required|string|unique:transaksi,kode_transaksi,' . $id,
            'jenis' => 'required|in:penjualan,pembelian,retur,pembayaran',
            'tanggal' => 'required|date',
            'pelanggan' => 'nullable|string|max:255',
            'anggota_id' => 'nullable|exists:anggota,id',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:draft,pending,selesai,dibatalkan',
            'keterangan' => 'nullable|string',
        ]);

        $transaksi->update($validated);

        return redirect()->route('transaksi.show', $id)
            ->with('success', 'Transaksi berhasil diperbarui');
    }

    /**
     * Hapus transaksi
     */
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }

    /**
     * Export laporan transaksi
     */
    public function exportReport(Request $request)
    {
        $query = Transaksi::query();

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderByDesc('tanggal')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
