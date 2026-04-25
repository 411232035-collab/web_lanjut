@extends('layouts.admin')

@section('title', 'Program Vaksinasi COVID-19')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-green-600 to-emerald-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">💉 Program Vaksinasi COVID-19</h1>
                    <p class="text-green-100">Kelola jadwal dan monitoring vaksinasi komunitas</p>
                </div>
                <a href="{{ route('jadwal-vaksinasi.create') }}" class="bg-white text-green-600 hover:bg-green-50 font-bold py-3 px-6 rounded-lg transition shadow-md">
                    + Jadwalkan Vaksinasi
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
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <p class="text-gray-600 text-sm font-medium">Total Jadwal</p>
                <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $jadwals->total() ?? 0 }}</h3>
                <p class="text-gray-500 text-xs mt-1">Jadwal vaksinasi</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                <p class="text-gray-600 text-sm font-medium">Sudah Dilaksanakan</p>
                <h3 class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $jadwals->where('status', 'selesai')->count() ?? 0 }}
                </h3>
                <p class="text-gray-500 text-xs mt-1">Vaksinasi selesai</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
                <p class="text-gray-600 text-sm font-medium">Sedang Berjalan</p>
                <h3 class="text-3xl font-bold text-orange-600 mt-2">
                    {{ $jadwals->where('status', 'berjalan')->count() ?? 0 }}
                </h3>
                <p class="text-gray-500 text-xs mt-1">Vaksinasi aktif</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                <p class="text-gray-600 text-sm font-medium">Pembatalan</p>
                <h3 class="text-3xl font-bold text-purple-600 mt-2">
                    {{ $jadwals->where('status', 'dibatalkan')->count() ?? 0 }}
                </h3>
                <p class="text-gray-500 text-xs mt-1">Jadwal dibatalkan</p>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-xs">
                    <input type="text" name="search" placeholder="Cari lokasi atau anggota..." value="{{ request('search') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                </div>
                <div>
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="">Semua Status</option>
                        <option value="berjalan" {{ request('status') == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition">
                    🔍 Cari
                </button>
            </form>
        </div>

        {{-- Table Section --}}
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-green-600 to-emerald-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">No</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Lokasi Vaksinasi</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Tanggal & Waktu</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Jenis Vaksin</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Kuota Peserta</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($jadwals as $jadwal)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">{{ $jadwal->lokasi_vaksinasi ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-500">📍 {{ $jadwal->alamat_lengkap ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <div class="font-semibold">{{ $jadwal->tanggal_pelaksanaan->locale('id')->isoFormat('D MMMM YYYY') }}</div>
                                    <div class="text-sm text-gray-500">🕐 {{ $jadwal->jam_mulai ?? '-' }} - {{ $jadwal->jam_selesai ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <span class="inline-block px-3 py-1 rounded-full bg-blue-100 text-blue-800 font-semibold">
                                        {{ $jadwal->jenis_vaksin ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <div class="font-semibold text-green-600">{{ $jadwal->kuota_peserta ?? 0 }} orang</div>
                                    <div class="text-xs text-gray-500 mt-1">Petugas: {{ $jadwal->petugas_kesehatan ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($jadwal->status == 'selesai')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                            ✅ Selesai
                                        </span>
                                    @elseif($jadwal->status == 'berjalan')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-100 text-orange-800">
                                            ⏳ Berjalan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                            ❌ Dibatalkan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex gap-2">
                                        <a href="{{ route('jadwal-vaksinasi.show', $jadwal->id) }}" 
                                            class="text-blue-600 hover:text-blue-800 font-medium">
                                            👁️ Lihat
                                        </a>
                                        <a href="{{ route('jadwal-vaksinasi.edit', $jadwal->id) }}" 
                                            class="text-yellow-600 hover:text-yellow-800 font-medium">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('jadwal-vaksinasi.destroy', $jadwal->id) }}" method="POST" style="display:inline" 
                                            onsubmit="return confirm('Yakin hapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">🗑️ Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    <p class="text-lg">📭 Belum ada jadwal vaksinasi</p>
                                    <a href="{{ route('jadwal-vaksinasi.create') }}" class="text-green-600 hover:text-green-800 mt-2 inline-block">
                                        Buat jadwal vaksinasi baru →
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($jadwals->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                    <div class="text-sm text-gray-600">
                        Menampilkan {{ $jadwals->firstItem() }} hingga {{ $jadwals->lastItem() }} dari {{ $jadwals->total() }} jadwal
                    </div>
                    <div class="flex gap-2">
                        {{ $jadwals->links('pagination::tailwind') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
