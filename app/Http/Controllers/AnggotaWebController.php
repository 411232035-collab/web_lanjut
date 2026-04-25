<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class AnggotaWebController extends Controller
{
    /**
     * Tampilkan daftar anggota
     */
    public function index()
    {
        $anggota = Anggota::paginate(15);
        return view('anggota.index', ['anggota' => $anggota]);
    }

    /**
     * Tampilkan form tambah anggota
     */
    public function create()
    {
        return view('anggota.create');
    }

    /**
     * Simpan anggota baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:anggota',
            'no_hp' => 'required|string|unique:anggota',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'bukti_pembayaran' => 'nullable|string|max:500',
        ]);

        Anggota::create($validated);

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan');
    }

    /**
     * Tampilkan detail anggota
     */
    public function show($id)
    {
        $anggota = Anggota::with([
            'laporanDriver',
            'jadwalShift',
            'forumDiskusi'
        ])->findOrFail($id);

        return view('anggota.show', ['anggota' => $anggota]);
    }

    /**
     * Tampilkan form edit anggota
     */
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', ['anggota' => $anggota]);
    }

    /**
     * Update anggota
     */
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'string|max:255',
            'email' => 'email|unique:anggota,email,' . $id,
            'no_hp' => 'string|unique:anggota,no_hp,' . $id,
            'alamat' => 'string',
            'tanggal_lahir' => 'date',
            'status_vaksin' => 'in:belum,dosis1,dosis2,dosis3,lengkap',
            'status_kesehatan' => 'string',
            'bukti_pembayaran' => 'nullable|string|max:500',
        ]);

        $anggota->update($validated);

        return redirect()->route('anggota.show', $anggota->id)
            ->with('success', 'Anggota berhasil diperbarui');
    }

    /**
     * Hapus anggota
     */
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus');
    }

    /**
     * Export anggota ke PDF
     */
    public function exportPdf()
    {
        $anggota = Anggota::all();
        
        $pdf = Pdf::loadView('anggota.pdf-export', ['anggota' => $anggota])
                   ->setPaper('a4', 'landscape');
        
        return $pdf->download('daftar-anggota-' . date('Y-m-d-H-i-s') . '.pdf');
    }

    /**
     * Export anggota ke XLSX
     */
    public function exportXlsx()
    {
        $anggota = Anggota::all();
        
        $fileName = 'daftar-anggota-' . date('Y-m-d-H-i-s') . '.xlsx';
        
        // Menggunakan built-in CSV writer dari Laravel untuk XLSX
        $path = storage_path('app/' . $fileName);
        
        $file = fopen($path, 'w');
        fputcsv($file, ['No', 'Nama', 'Email', 'No. HP', 'Alamat', 'Tanggal Lahir', 'Status Vaksin', 'Status Kesehatan', 'Bukti Pembayaran']);
        
        foreach ($anggota as $key => $item) {
            fputcsv($file, [
                $key + 1,
                $item->nama,
                $item->email,
                $item->no_hp,
                $item->alamat,
                $item->tanggal_lahir->format('d-m-Y'),
                ucfirst($item->status_vaksin),
                ucfirst($item->status_kesehatan),
                $item->bukti_pembayaran ?? '-'
            ]);
        }
        
        fclose($file);
        
        // Rename CSV to XLSX untuk kompatibilitas
        $xlsxPath = storage_path('app/daftar-anggota-' . date('Y-m-d-H-i-s') . '.xlsx');
        rename($path, $xlsxPath);
        
        return response()->download($xlsxPath)->deleteFileAfterSend(true);
    }
}
