@extends('layouts.admin')

@section('title', 'Forum Diskusi')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">💬 Forum Diskusi Komunitas</h1>
                    <p class="text-purple-100">Berbagi pengalaman dan pengetahuan bersama anggota komunitas</p>
                </div>
                <a href="{{ route('forum-diskusi.create') }}" class="bg-white text-purple-600 hover:bg-purple-50 font-bold py-3 px-6 rounded-lg transition shadow-md">
                    + Buat Diskusi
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
                    <input type="text" name="search" placeholder="Cari judul atau topik diskusi..." value="{{ request('search') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded-lg transition">
                    🔍 Cari
                </button>
            </form>
        </div>

        {{-- Forum Posts Grid --}}
        <div class="space-y-6">
            @forelse($forum as $item)
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden border-l-4 border-purple-500">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-2">
                                    <a href="{{ route('forum-diskusi.show', $item->id) }}" class="hover:text-purple-600 transition">
                                        {{ $item->judul }}
                                    </a>
                                </h3>
                                <p class="text-gray-600 text-sm line-clamp-2">{{ $item->konten }}</p>
                            </div>
                            <span class="text-3xl ml-4">💬</span>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                #{{ $item->kategori ?? 'Umum' }}
                            </span>
                        </div>

                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex items-center justify-between text-sm text-gray-500 mb-3">
                                <div class="flex items-center space-x-4">
                                    <span class="font-semibold text-gray-800">👤 {{ $item->anggota->nama ?? 'Anonymous' }}</span>
                                    <span>📅 {{ $item->created_at->locale('id')->isoFormat('D MMMM YYYY') }}</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <div class="flex gap-4 text-gray-600">
                                    <span title="Total views">👁️ {{ $item->views ?? 0 }} views</span>
                                    <span title="Total comments">💬 {{ $item->komentarForum->count() ?? 0 }} komentar</span>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 font-semibold">❤️ {{ $item->likes ?? 0 }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-6 py-3 flex gap-2">
                        <a href="{{ route('forum-diskusi.show', $item->id) }}" class="text-purple-600 hover:text-purple-800 font-medium">
                            👁️ Baca Lengkap
                        </a>
                        <a href="{{ route('forum-diskusi.edit', $item->id) }}" class="text-yellow-600 hover:text-yellow-800 font-medium">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('forum-diskusi.destroy', $item->id) }}" method="POST" style="display:inline" 
                            onsubmit="return confirm('Yakin hapus diskusi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">🗑️ Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <p class="text-2xl text-gray-500 mb-4">📭 Belum ada diskusi</p>
                    <p class="text-gray-600 mb-6">Jadilah yang pertama memulai diskusi di komunitas ini</p>
                    <a href="{{ route('forum-diskusi.create') }}" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-8 rounded-lg transition">
                        + Mulai Diskusi Baru
                    </a>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($forum->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $forum->links('pagination::tailwind') }}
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
</style>
@endsection
