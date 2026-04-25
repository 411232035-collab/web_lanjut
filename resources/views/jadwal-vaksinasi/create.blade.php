@extends('layouts.admin')

@section('title', 'Jadwalkan Vaksinasi')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-green-600 to-emerald-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 class="text-4xl font-bold text-white mb-2">💉 Jadwalkan Program Vaksinasi</h1>
            <p class="text-green-100">Buat jadwal vaksinasi baru untuk komunitas</p>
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
            <form action="{{ route('jadwal-vaksinasi.store') }}" method="POST" class="p-8">
                @csrf

                {{-- Section 1: Informasi Jadwal --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <span class="text-3xl mr-2">📅</span>
                        Informasi Jadwal Vaksinasi
                    </h2>
                    <div class="border-l-4 border-green-500 pl-4 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Lokasi Vaksinasi</label>
                                <input type="text" name="lokasi_vaksinasi" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('lokasi_vaksinasi') border-red-500 @enderror" 
                                       placeholder="Rumah sakit / Klinik / Puskesmas" value="{{ old('lokasi_vaksinasi') }}" required>
                                @error('lokasi_vaksinasi') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Alamat Lengkap</label>
                                <input type="text" name="alamat_lengkap" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('alamat_lengkap') border-red-500 @enderror" 
                                       placeholder="Alamat lokasi vaksinasi" value="{{ old('alamat_lengkap') }}">
                                @error('alamat_lengkap') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Tanggal Pelaksanaan</label>
                                <input type="date" name="tanggal_pelaksanaan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('tanggal_pelaksanaan') border-red-500 @enderror" 
                                       value="{{ old('tanggal_pelaksanaan') }}" required>
                                @error('tanggal_pelaksanaan') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Jam Mulai - Jam Selesai</label>
                                <div class="flex gap-2">
                                    <input type="time" name="jam_mulai" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('jam_mulai') border-red-500 @enderror" 
                                           value="{{ old('jam_mulai') }}">
                                    <span class="flex items-center">-</span>
                                    <input type="time" name="jam_selesai" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('jam_selesai') border-red-500 @enderror" 
                                           value="{{ old('jam_selesai') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 2: Informasi Vaksin --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <span class="text-3xl mr-2">💊</span>
                        Informasi Vaksin
                    </h2>
                    <div class="border-l-4 border-green-500 pl-4 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Jenis Vaksin</label>
                                <input type="text" name="jenis_vaksin" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('jenis_vaksin') border-red-500 @enderror" 
                                       placeholder="Moderna, Pfizer, Sinovac, AstraZeneca, etc" value="{{ old('jenis_vaksin') }}" required>
                                @error('jenis_vaksin') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Kuota Peserta</label>
                                <input type="number" name="kuota_peserta" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('kuota_peserta') border-red-500 @enderror" 
                                       placeholder="Jumlah peserta yang dapat divaksinasi" value="{{ old('kuota_peserta') }}" min="1" required>
                                @error('kuota_peserta') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 3: Informasi Petugas --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <span class="text-3xl mr-2">👨‍⚕️</span>
                        Informasi Petugas Kesehatan
                    </h2>
                    <div class="border-l-4 border-green-500 pl-4 space-y-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Nama Petugas Kesehatan</label>
                            <input type="text" name="petugas_kesehatan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('petugas_kesehatan') border-red-500 @enderror" 
                                   placeholder="Nama dokter atau petugas medis" value="{{ old('petugas_kesehatan') }}">
                            @error('petugas_kesehatan') <small class="text-red-500">{{ $message }}</small> @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Kontak Petugas</label>
                            <input type="text" name="kontak_petugas" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('kontak_petugas') border-red-500 @enderror" 
                                   placeholder="Nomor telepon atau email" value="{{ old('kontak_petugas') }}">
                            @error('kontak_petugas') <small class="text-red-500">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 4: Status & Catatan --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <span class="text-3xl mr-2">📋</span>
                        Status & Catatan
                    </h2>
                    <div class="border-l-4 border-green-500 pl-4 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Status Jadwal</label>
                                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('status') border-red-500 @enderror" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="terjadwal" {{ old('status') == 'terjadwal' ? 'selected' : '' }}>📅 Terjadwal</option>
                                    <option value="berjalan" {{ old('status') == 'berjalan' ? 'selected' : '' }}>⏳ Berjalan</option>
                                    <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                                    <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>❌ Dibatalkan</option>
                                </select>
                                @error('status') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Tanggal Pelaksanaan Selesai (jika sudah)</label>
                                <input type="date" name="tanggal_pelaksanaan_selesai" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('tanggal_pelaksanaan_selesai') border-red-500 @enderror" 
                                       value="{{ old('tanggal_pelaksanaan_selesai') }}">
                                @error('tanggal_pelaksanaan_selesai') <small class="text-red-500">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Catatan & Informasi Tambahan</label>
                            <textarea name="catatan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('catatan') border-red-500 @enderror" 
                                      rows="3" placeholder="Informasi penting, persyaratan khusus, atau catatan lainnya...">{{ old('catatan') }}</textarea>
                            @error('catatan') <small class="text-red-500">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex gap-4 pt-6 border-t border-gray-200">
                    <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition shadow">
                        ✅ Simpan Jadwal Vaksinasi
                    </button>
                    <a href="{{ route('jadwal-vaksinasi.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded-lg transition text-center">
                        ❌ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
