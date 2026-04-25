<?php

namespace App\Http\Controllers;

use App\Models\JadwalShift;
use App\Models\Anggota;
use Illuminate\Http\Request;

class JadwalShiftWebController extends Controller
{
    /**
     * Tampilkan daftar jadwal vaksinasi
     */
    public function index()
    {
        $jadwal = JadwalShift::with('anggota')->paginate(15);
        return view('jadwal-shift.index', ['jadwal' => $jadwal]);
    }

    /**
     * Tampilkan form tambah jadwal
     */
    public function create()
    {
        $anggota = Anggota::all();
        return view('jadwal-shift.create', ['anggota' => $anggota]);
    }

    /**
     * Simpan jadwal baru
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

        JadwalShift::create($validated);

        return redirect()->route('jadwal-shift.index')
            ->with('success', 'Jadwal vaksinasi berhasil ditambahkan');
    }

    /**
     * Tampilkan detail jadwal
     */
    public function show($id)
    {
        $jadwal = JadwalShift::with('anggota')->findOrFail($id);
        return view('jadwal-shift.show', ['jadwal' => $jadwal]);
    }

    /**
     * Tampilkan form edit jadwal
     */
    public function edit($id)
    {
        $jadwal = JadwalShift::findOrFail($id);
        $anggota = Anggota::all();
        return view('jadwal-shift.edit', ['jadwal' => $jadwal, 'anggota' => $anggota]);
    }

    /**
     * Update jadwal
     */
    public function update(Request $request, $id)
    {
        $jadwal = JadwalShift::findOrFail($id);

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

        return redirect()->route('jadwal-shift.show', $jadwal->id)
            ->with('success', 'Jadwal berhasil diperbarui');
    }

    /**
     * Hapus jadwal
     */
    public function destroy($id)
    {
        $jadwal = JadwalShift::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('jadwal-shift.index')
            ->with('success', 'Jadwal berhasil dihapus');
    }
}
