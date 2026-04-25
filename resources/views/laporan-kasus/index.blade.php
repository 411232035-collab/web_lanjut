@extends('layouts.admin')

@section('title', 'Laporan Kasus COVID-19')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-red-600 to-pink-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">📋 Laporan Kasus COVID-19</h1>
                    <p class="text-red-100">Kelola dan pantau laporan kasus komunitas</p>
                </div>
                <a href="{{ route('laporan-kasus.create') }}" class="bg-white text-red-600 hover:bg-red-50 font-bold py-3 px-6 rounded-lg transition shadow-md">
                    + Lapor Kasus Baru
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow">
                <div class="flex items-center">
                    <span class="text-2xl mr-3">✅</span>
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Statistics Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
                <p class="text-gray-600 text-sm font-medium">Total Kasus</p>
                <h3 class="text-3xl font-bold text-red-600 mt-2">{{ $laporans->total() ?? 0 }}</h3>
                <p class="text-gray-500 text-xs mt-1">Semua kasus terdaftar</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
                <p class="text-gray-600 text-sm font-medium">Kasus Aktif</p>
                <h3 class="text-3xl font-bold text-orange-600 mt-2">
                    {{ $laporans->where('status', 'aktif')->count() ?? 0 }}
                </h3>
                <p class="text-gray-500 text-xs mt-1">Memerlukan perhatian</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <p class="text-gray-600 text-sm font-medium">Kasus Sembuh</p>
                <h3 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $laporans->where('status', 'sembuh')->count() ?? 0 }}
                </h3>
                <p class="text-gray-500 text-xs mt-1">Pasien pulih</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-gray-500">
                <p class="text-gray-600 text-sm font-medium">Meninggal</p>
                <h3 class="text-3xl font-bold text-gray-600 mt-2">
                    {{ $laporans->where('status', 'meninggal')->count() ?? 0 }}
                </h3>
                <p class="text-gray-500 text-xs mt-1">Mohon doa</p>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-xs">
                    <input type="text" name="search" placeholder="Cari nama anggota..." value="{{ request('search') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                </div>
                <div>
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="sembuh" {{ request('status') == 'sembuh' ? 'selected' : '' }}>Sembuh</option>
                        <option value="meninggal" {{ request('status') == 'meninggal' ? 'selected' : '' }}>Meninggal</option>
                    </select>
                </div>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg transition">
                    🔍 Cari
                </button>
            </form>
        </div>

        {{-- Table Section --}}
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-red-600 to-pink-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">No</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Nama Anggota</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal Laporan</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Gejala Utama</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($laporans as $laporan)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">{{ $laporan->anggota->nama ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-500">{{ $laporan->anggota->no_hp ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $laporan->tanggal_laporan->locale('id')->isoFormat('D MMMM YYYY') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <span class="inline-block max-w-xs truncate" title="{{ $laporan->gejala_utama }}">
                                        {{ $laporan->gejala_utama }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($laporan->status == 'aktif')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                            🔴 Aktif
                                        </span>
                                    @elseif($laporan->status == 'sembuh')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                            ✅ Sembuh
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                            ⚫ Meninggal
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex gap-2">
                                        <a href="{{ route('laporan-kasus.show', $laporan->id) }}" 
                                            class="text-blue-600 hover:text-blue-800 font-medium">
                                            👁️ Lihat
                                        </a>
                                        <a href="{{ route('laporan-kasus.edit', $laporan->id) }}" 
                                            class="text-yellow-600 hover:text-yellow-800 font-medium">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('laporan-kasus.destroy', $laporan->id) }}" method="POST" style="display:inline" 
                                            onsubmit="return confirm('Yakin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">🗑️ Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <p class="text-lg">📭 Belum ada laporan kasus</p>
                                    <a href="{{ route('laporan-kasus.create') }}" class="text-red-600 hover:text-red-800 mt-2 inline-block">
                                        Mulai lapor kasus →
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($laporans->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                    <div class="text-sm text-gray-600">
                        Menampilkan {{ $laporans->firstItem() }} hingga {{ $laporans->lastItem() }} dari {{ $laporans->total() }} kasus
                    </div>
                    <div class="flex gap-2">
                        {{ $laporans->links('pagination::tailwind') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
