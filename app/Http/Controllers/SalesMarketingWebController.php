<?php

namespace App\Http\Controllers;

use App\Models\SalesMarketing;
use Illuminate\Http\Request;

class SalesMarketingWebController extends Controller
{
    /**
     * Tampilkan daftar sales & marketing
     */
    public function index(Request $request)
    {
        $query = SalesMarketing::query();

        // Filter berdasarkan tipe
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                  ->orWhere('pelanggan', 'like', "%$search%")
                  ->orWhere('kampanye', 'like', "%$search%");
            });
        }

        $salesMarketing = $query->orderByDesc('created_at')->paginate(15);

        // Hitung statistik
        $totalBudget = SalesMarketing::sum('budget');
        $totalHasil = SalesMarketing::sum('hasil');
        $salesCount = SalesMarketing::where('tipe', 'sales')->count();
        $marketingCount = SalesMarketing::where('tipe', 'marketing')->count();
        $activeCount = SalesMarketing::where('status', 'active')->count();

        return view('sales-marketing.index', [
            'salesMarketing' => $salesMarketing,
            'totalBudget' => $totalBudget,
            'totalHasil' => $totalHasil,
            'salesCount' => $salesCount,
            'marketingCount' => $marketingCount,
            'activeCount' => $activeCount,
        ]);
    }

    /**
     * Tampilkan form tambah sales & marketing
     */
    public function create()
    {
        $tipe = ['sales', 'marketing'];
        $status = ['active', 'inactive', 'completed', 'pending'];

        return view('sales-marketing.create', [
            'tipe' => $tipe,
            'status' => $status,
        ]);
    }

    /**
     * Simpan sales & marketing baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:sales,marketing',
            'pelanggan' => 'nullable|string|max:255',
            'kampanye' => 'nullable|string|max:255',
            'target' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
            'hasil' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,completed,pending',
            'catatan' => 'nullable|string',
        ]);

        SalesMarketing::create($validated);

        return redirect()->route('sales-marketing.index')
            ->with('success', 'Data sales & marketing berhasil ditambahkan');
    }

    /**
     * Tampilkan detail sales & marketing
     */
    public function show($id)
    {
        $item = SalesMarketing::findOrFail($id);

        // Hitung progress
        $progress = 0;
        if ($item->budget && $item->budget > 0) {
            $progress = ($item->hasil / $item->budget) * 100;
        }

        return view('sales-marketing.show', [
            'item' => $item,
            'progress' => $progress,
        ]);
    }

    /**
     * Tampilkan form edit sales & marketing
     */
    public function edit($id)
    {
        $item = SalesMarketing::findOrFail($id);
        $tipe = ['sales', 'marketing'];
        $status = ['active', 'inactive', 'completed', 'pending'];

        return view('sales-marketing.edit', [
            'item' => $item,
            'tipe' => $tipe,
            'status' => $status,
        ]);
    }

    /**
     * Update sales & marketing
     */
    public function update(Request $request, $id)
    {
        $item = SalesMarketing::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:sales,marketing',
            'pelanggan' => 'nullable|string|max:255',
            'kampanye' => 'nullable|string|max:255',
            'target' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
            'hasil' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,completed,pending',
            'catatan' => 'nullable|string',
        ]);

        $item->update($validated);

        return redirect()->route('sales-marketing.show', $id)
            ->with('success', 'Data sales & marketing berhasil diperbarui');
    }

    /**
     * Hapus sales & marketing
     */
    public function destroy($id)
    {
        $item = SalesMarketing::findOrFail($id);
        $item->delete();

        return redirect()->route('sales-marketing.index')
            ->with('success', 'Data sales & marketing berhasil dihapus');
    }

    /**
     * Export laporan sales & marketing
     */
    public function exportReport(Request $request)
    {
        $query = SalesMarketing::query();

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderByDesc('created_at')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
