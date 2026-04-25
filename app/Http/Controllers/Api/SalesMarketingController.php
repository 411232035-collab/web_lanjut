<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SalesMarketing;
use Illuminate\Http\Request;

class SalesMarketingController extends Controller
{
    public function index()
    {
        $items = SalesMarketing::paginate(15);

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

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

        $item = SalesMarketing::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data sales & marketing berhasil dibuat',
            'data' => $item,
        ], 201);
    }

    public function show($id)
    {
        $item = SalesMarketing::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Data sales & marketing tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = SalesMarketing::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Data sales & marketing tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nama' => 'string|max:255',
            'tipe' => 'in:sales,marketing',
            'pelanggan' => 'nullable|string|max:255',
            'kampanye' => 'nullable|string|max:255',
            'target' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
            'hasil' => 'nullable|numeric|min:0',
            'status' => 'in:active,inactive,completed,pending',
            'catatan' => 'nullable|string',
        ]);

        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data sales & marketing berhasil diperbarui',
            'data' => $item,
        ]);
    }

    public function destroy($id)
    {
        $item = SalesMarketing::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Data sales & marketing tidak ditemukan',
            ], 404);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data sales & marketing berhasil dihapus',
        ]);
    }

    public function byTipe($tipe)
    {
        $items = SalesMarketing::byTipe($tipe)->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }
}
