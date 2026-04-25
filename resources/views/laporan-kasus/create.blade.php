@extends('layouts.admin')

@section('title', 'Lapor Kasus COVID-19')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-red-600 to-pink-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 class="text-4xl font-bold text-white mb-2">📝 Lapor Kasus COVID-19</h1>
            <p class="text-red-100">Sampaikan informasi kasus untuk membantu monitoring komunitas</p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Error Messages --}}
        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow">
                <h3 class="font-bold text-red-800 mb-2">⚠️ Terjadi Kesalahan</h3>
                <ul class="text-red-700 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <form action="{{ route('laporan-kasus.store') }}" method="POST" class="p-8">
                @csrf

                {{-- Section 1: Data Anggota --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <span class="text-3xl mr-2">👤</span>
                        Data Anggota Komunitas
                    </h2>
                    <div class="border-l-4 border-blue-500 pl-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Nama Anggota</label>
                            <select name="anggota_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('anggota_id') border-red-500 @enderror" required>
                                <option value="">-- Pilih Anggota --</option>
                                @foreach($anggota as $item)
                                    <option value="{{ $item->id }}" {{ old('anggota_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('anggota_id') <small class="text-red-500">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2: Informasi Laporan --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <span class="text-3xl mr-2">📋</span>
                        Informasi Laporan
                    </h2>
                    <div class="border-l-4 border-blue-500 pl-4 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Tanggal Laporan</label>
                                <input type="date" name="tanggal_laporan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('tanggal_laporan') border-red-500 @enderror" 
                                       value="{{ old('tanggal_laporan', now()->format('Y-m-d')) }}" required>
                                @error('tanggal_laporan') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Status Kasus</label>
                                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('status') border-red-500 @enderror" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>🔴 Aktif</option>
                                    <option value="sembuh" {{ old('status') == 'sembuh' ? 'selected' : '' }}>✅ Sembuh</option>
                                    <option value="meninggal" {{ old('status') == 'meninggal' ? 'selected' : '' }}>⚫ Meninggal</option>
                                </select>
                                @error('status') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Gejala Utama</label>
                            <input type="text" name="gejala_utama" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('gejala_utama') border-red-500 @enderror" 
                                   placeholder="Contoh: Demam, batuk, sesak napas" value="{{ old('gejala_utama') }}" required>
                            @error('gejala_utama') <small class="text-red-500">{{ $message }}</small> @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Deskripsi Kondisi</label>
                            <textarea name="deskripsi_kondisi" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('deskripsi_kondisi') border-red-500 @enderror" 
                                      rows="4" placeholder="Jelaskan kondisi kesehatan secara detail...">{{ old('deskripsi_kondisi') }}</textarea>
                            @error('deskripsi_kondisi') <small class="text-red-500">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 3: Riwayat Kesehatan --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <span class="text-3xl mr-2">🏥</span>
                        Riwayat Kesehatan
                    </h2>
                    <div class="border-l-4 border-blue-500 pl-4 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Lokasi Tes/Pemeriksaan</label>
                                <input type="text" name="lokasi_tes" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('lokasi_tes') border-red-500 @enderror" 
                                       placeholder="Rumah sakit / Klinik / Puskesmas" value="{{ old('lokasi_tes') }}">
                                @error('lokasi_tes') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Tanggal Tes/Pemeriksaan</label>
                                <input type="date" name="tanggal_tes" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('tanggal_tes') border-red-500 @enderror" 
                                       value="{{ old('tanggal_tes') }}">
                                @error('tanggal_tes') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Tanggal Mulai Gejala</label>
                            <input type="date" name="tanggal_mulai_gejala" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('tanggal_mulai_gejala') border-red-500 @enderror" 
                                   value="{{ old('tanggal_mulai_gejala') }}">
                            @error('tanggal_mulai_gejala') <small class="text-red-500">{{ $message }}</small> @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Tanggal Sembuh (jika sudah)</label>
                            <input type="date" name="tanggal_sembuh" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('tanggal_sembuh') border-red-500 @enderror" 
                                   value="{{ old('tanggal_sembuh') }}">
                            @error('tanggal_sembuh') <small class="text-red-500">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 4: Catatan Tambahan --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <span class="text-3xl mr-2">📝</span>
                        Catatan Tambahan
                    </h2>
                    <div class="border-l-4 border-blue-500 pl-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Catatan & Observasi</label>
                            <textarea name="catatan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('catatan') border-red-500 @enderror" 
                                      rows="3" placeholder="Informasi penting atau observasi lainnya...">{{ old('catatan') }}</textarea>
                            @error('catatan') <small class="text-red-500">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex gap-4 pt-6 border-t border-gray-200">
                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition shadow">
                        ✅ Simpan Laporan Kasus
                    </button>
                    <a href="{{ route('laporan-kasus.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded-lg transition text-center">
                        ❌ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
