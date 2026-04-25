<?php

namespace App\Http\Controllers;

use App\Models\LaporanDriver;
use App\Models\Anggota;
use Illuminate\Http\Request;

class LaporanDriverWebController extends Controller
{
    /**
     * Tampilkan daftar laporan kasus
     */
    public function index()
    {
        $laporan = LaporanDriver::with('anggota')->paginate(15);
        return view('laporan-driver.index', ['laporan' => $laporan]);
    }

    /**
     * Tampilkan form tambah laporan
     */
    public function create()
    {
        $anggota = Anggota::all();
        return view('laporan-driver.create', ['anggota' => $anggota]);
    }

    /**
     * Simpan laporan baru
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

        LaporanDriver::create($validated);

        return redirect()->route('laporan-driver.index')
            ->with('success', 'Laporan driver berhasil ditambahkan');
    }

    /**
     * Tampilkan detail laporan
     */
    public function show($id)
    {
        $laporan = LaporanDriver::with('anggota')->findOrFail($id);
        return view('laporan-driver.show', ['laporan' => $laporan]);
    }

    /**
     * Tampilkan form edit laporan
     */
    public function edit($id)
    {
        $laporan = LaporanDriver::findOrFail($id);
        $anggota = Anggota::all();
        return view('laporan-driver.edit', ['laporan' => $laporan, 'anggota' => $anggota]);
    }

    /**
     * Update laporan
     */
    public function update(Request $request, $id)
    {
        $laporan = LaporanDriver::findOrFail($id);

        $validated = $request->validate([
            'tipe_kasus' => 'in:positif,suspect,kontak_erat,negatif',
            'gejala' => 'nullable|string',
            'lokasi_tes' => 'nullable|string',
            'tanggal_tes' => 'nullable|date',
            'tanggal_sembuh' => 'nullable|date',
            'catatan' => 'nullable|string',
        ]);

        $laporan->update($validated);

        return redirect()->route('laporan-driver.show', $laporan->id)
            ->with('success', 'Laporan berhasil diperbarui');
    }

    /**
     * Hapus laporan
     */
    public function destroy($id)
    {
        $laporan = LaporanDriver::findOrFail($id);
        $laporan->delete();

        return redirect()->route('laporan-driver.index')
            ->with('success', 'Laporan berhasil dihapus');
    }
}
