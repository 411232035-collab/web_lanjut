@extends('layouts.admin')

@section('title', 'Berita & Update COVID-19')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-yellow-500 to-orange-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">📰 Berita & Update COVID-19</h1>
                    <p class="text-yellow-100">Informasi terbaru dan perkembangan situasi pandemi</p>
                </div>
                <a href="{{ route('berita-update.create') }}" class="bg-white text-orange-600 hover:bg-orange-50 font-bold py-3 px-6 rounded-lg transition shadow-md">
                    + Buat Berita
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

        {{-- Filter Section --}}
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-xs">
                    <input type="text" name="search" placeholder="Cari judul berita..." value="{{ request('search') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                </div>
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg transition">
                    🔍 Cari
                </button>
            </form>
        </div>

        {{-- News Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @forelse($berita as $item)
                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition overflow-hidden flex flex-col">
                    {{-- Image --}}
                    @if($item->gambar)
                        <div class="relative h-48 overflow-hidden bg-gray-200">
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" 
                                class="w-full h-full object-cover hover:scale-105 transition duration-300">
                            <div class="absolute top-3 right-3">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-orange-500 text-white">
                                    {{ $item->kategori ?? 'Umum' }}
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="h-48 bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center">
                            <span class="text-6xl">📰</span>
                        </div>
                    @endif

                    {{-- Content --}}
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">
                            {{ $item->judul }}
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3 flex-1">
                            {{ $item->konten }}
                        </p>

                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                                <span>📅 {{ $item->tanggal_publikasi?->locale('id')->isoFormat('D MMMM YYYY') }}</span>
                                <span>✍️ Admin</span>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('berita-update.show', $item->id) }}" class="flex-1 text-center text-yellow-600 hover:text-yellow-800 font-medium py-2 border border-yellow-300 rounded-lg hover:bg-yellow-50 transition">
                                    👁️ Baca Lengkap
                                </a>
                                <a href="{{ route('berita-update.edit', $item->id) }}" class="text-yellow-600 hover:text-yellow-800 font-medium py-2 px-4 border border-yellow-300 rounded-lg hover:bg-yellow-50 transition">
                                    ✏️
                                </a>
                                <form action="{{ route('berita-update.destroy', $item->id) }}" method="POST" style="display:inline" 
                                    onsubmit="return confirm('Yakin hapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium py-2 px-4 border border-red-300 rounded-lg hover:bg-red-50 transition">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="bg-white rounded-lg shadow-md p-12 text-center">
                        <p class="text-2xl text-gray-500 mb-4">📭 Belum ada berita</p>
                        <p class="text-gray-600 mb-6">Mulai berbagi informasi penting untuk komunitas</p>
                        <a href="{{ route('berita-update.create') }}" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-lg transition">
                            + Buat Berita Baru
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($berita->hasPages())
            <div class="flex justify-center">
                {{ $berita->links('pagination::tailwind') }}
            </div>
        @endif
    </div>
</div>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
