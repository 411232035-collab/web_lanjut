<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\KasTransaksi;
use App\Models\Kehadiran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $kehadiranDari = $request->query('kehadiran_dari');
        $kehadiranSampai = $request->query('kehadiran_sampai');
        $kasDari = $request->query('kas_dari');
        $kasSampai = $request->query('kas_sampai');

        $totalAnggota = Anggota::count();
        $hadirHariIni = Kehadiran::whereDate('tanggal', today())->where('status', 'hadir')->count();
        $tidakHadirHariIni = Kehadiran::whereDate('tanggal', today())->where('status', 'tidak_hadir')->count();
        $totalMasuk = KasTransaksi::where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = KasTransaksi::where('jenis', 'keluar')->sum('nominal');
        $saldoKas = $totalMasuk - $totalKeluar;

        $kehadiranQuery = Kehadiran::with('anggota')->latest('tanggal')->latest('id');
        if ($kehadiranDari) {
            $kehadiranQuery->whereDate('tanggal', '>=', $kehadiranDari);
        }
        if ($kehadiranSampai) {
            $kehadiranQuery->whereDate('tanggal', '<=', $kehadiranSampai);
        }

        $kasQuery = KasTransaksi::with('anggota')->latest('tanggal')->latest('id');
        if ($kasDari) {
            $kasQuery->whereDate('tanggal', '>=', $kasDari);
        }
        if ($kasSampai) {
            $kasQuery->whereDate('tanggal', '<=', $kasSampai);
        }

        return view('dashboard.index', [
            'totalAnggota' => $totalAnggota,
            'hadirHariIni' => $hadirHariIni,
            'tidakHadirHariIni' => $tidakHadirHariIni,
            'saldoKas' => $saldoKas,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'kehadiranDari' => $kehadiranDari,
            'kehadiranSampai' => $kehadiranSampai,
            'kasDari' => $kasDari,
            'kasSampai' => $kasSampai,
            'anggotas' => Anggota::orderBy('nama')->get(),
            'kehadiran' => $kehadiranQuery->take(50)->get(),
            'kasTransaksi' => $kasQuery->take(50)->get(),
        ]);
    }

    public function storeKehadiran(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,tidak_hadir',
            'catatan' => 'nullable|string|max:255',
        ]);

        Kehadiran::create($validated);

        return redirect()->route('dashboard.index')->with('success', 'Kehadiran berhasil ditambahkan.');
    }

    public function updateKehadiran(Request $request, Kehadiran $kehadiran): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:hadir,tidak_hadir',
            'catatan' => 'nullable|string|max:255',
        ]);

        $kehadiran->update($validated);

        return redirect()->route('dashboard.index')->with('success', 'Kehadiran berhasil diperbarui.');
    }

    public function destroyKehadiran(Kehadiran $kehadiran): RedirectResponse
    {
        $kehadiran->delete();

        return redirect()->route('dashboard.index')->with('success', 'Data kehadiran berhasil dihapus.');
    }

    public function storeKas(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:masuk,keluar',
            'nominal' => 'required|numeric|min:0',
            'anggota_id' => 'nullable|exists:anggota,id',
            'keterangan' => 'nullable|string|max:255',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        if ($request->hasFile('bukti_transaksi')) {
            $validated['bukti_transaksi'] = $request->file('bukti_transaksi')->store('bukti-transaksi', 'public');
        }

        KasTransaksi::create($validated);

        return redirect()->route('dashboard.index')->with('success', 'Transaksi kas berhasil ditambahkan.');
    }

    public function updateKas(Request $request, KasTransaksi $kasTransaksi): RedirectResponse
    {
        $validated = $request->validate([
            'jenis' => 'required|in:masuk,keluar',
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        if ($request->hasFile('bukti_transaksi')) {
            if ($kasTransaksi->bukti_transaksi) {
                Storage::disk('public')->delete($kasTransaksi->bukti_transaksi);
            }
            $validated['bukti_transaksi'] = $request->file('bukti_transaksi')->store('bukti-transaksi', 'public');
        }

        $kasTransaksi->update($validated);

        return redirect()->route('dashboard.index')->with('success', 'Transaksi kas berhasil diperbarui.');
    }

    public function destroyKas(KasTransaksi $kasTransaksi): RedirectResponse
    {
        if ($kasTransaksi->bukti_transaksi) {
            Storage::disk('public')->delete($kasTransaksi->bukti_transaksi);
        }

        $kasTransaksi->delete();

        return redirect()->route('dashboard.index')->with('success', 'Transaksi kas berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $kehadiran = $this->getKehadiranForExport($request);
        $kasTransaksi = $this->getKasForExport($request);

        $pdf = Pdf::loadView('dashboard.export-pdf', [
            'kehadiran' => $kehadiran,
            'kasTransaksi' => $kasTransaksi,
            'totalMasukExport' => $kasTransaksi->where('jenis', 'masuk')->sum('nominal'),
            'totalKeluarExport' => $kasTransaksi->where('jenis', 'keluar')->sum('nominal'),
            'filters' => $request->only(['kehadiran_dari', 'kehadiran_sampai', 'kas_dari', 'kas_sampai']),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kehadiran-kas-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $kehadiran = $this->getKehadiranForExport($request);
        $kasTransaksi = $this->getKasForExport($request);

        $filename = 'laporan-kehadiran-kas-' . now()->format('Ymd-His') . '.xlsx';
        $tempPath = storage_path('app/' . $filename);

        $writer = new Writer();
        $writer->openToFile($tempPath);

        $writer->addRow(Row::fromValues(['LAPORAN KEHADIRAN']));
        $writer->addRow(Row::fromValues(['Tanggal', 'Nama Anggota', 'Status', 'Catatan']));
        foreach ($kehadiran as $item) {
            $writer->addRow(Row::fromValues([
                optional($item->tanggal)->format('Y-m-d'),
                optional($item->anggota)->nama,
                $item->status === 'hadir' ? 'Hadir' : 'Tidak Hadir',
                $item->catatan,
            ]));
        }

        $writer->addRow(Row::fromValues([]));
        $writer->addRow(Row::fromValues(['LAPORAN TRANSAKSI KAS']));
        $writer->addRow(Row::fromValues(['Tanggal', 'Jenis', 'Nama Anggota', 'Nominal', 'Keterangan', 'URL Bukti Transaksi']));
        foreach ($kasTransaksi as $item) {
            $writer->addRow(Row::fromValues([
                optional($item->tanggal)->format('Y-m-d'),
                ucfirst($item->jenis),
                optional($item->anggota)->nama,
                (float) $item->nominal,
                $item->keterangan,
                $item->bukti_transaksi ? asset('storage/' . $item->bukti_transaksi) : '-',
            ]));
        }

        $writer->close();

        return response()->download($tempPath, $filename)->deleteFileAfterSend(true);
    }

    private function getKehadiranForExport(Request $request)
    {
        $query = Kehadiran::with('anggota')->orderByDesc('tanggal')->orderByDesc('id');
        if ($request->filled('kehadiran_dari')) {
            $query->whereDate('tanggal', '>=', $request->query('kehadiran_dari'));
        }
        if ($request->filled('kehadiran_sampai')) {
            $query->whereDate('tanggal', '<=', $request->query('kehadiran_sampai'));
        }

        return $query->get();
    }

    private function getKasForExport(Request $request)
    {
        $query = KasTransaksi::with('anggota')->orderByDesc('tanggal')->orderByDesc('id');
        if ($request->filled('kas_dari')) {
            $query->whereDate('tanggal', '>=', $request->query('kas_dari'));
        }
        if ($request->filled('kas_sampai')) {
            $query->whereDate('tanggal', '<=', $request->query('kas_sampai'));
        }

        return $query->get();
    }
}
