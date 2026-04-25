@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="mb-4">✏️ Edit Laporan Driver</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('laporan-driver.update', $laporan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Tipe Kasus</label>
                    <select name="tipe_kasus" class="form-control @error('tipe_kasus') is-invalid @enderror" required>
                        <option value="positif" {{ old('tipe_kasus', $laporan->tipe_kasus) == 'positif' ? 'selected' : '' }}>Insiden Berat</option>
                        <option value="suspect" {{ old('tipe_kasus', $laporan->tipe_kasus) == 'suspect' ? 'selected' : '' }}>Kendala Operasional</option>
                        <option value="kontak_erat" {{ old('tipe_kasus', $laporan->tipe_kasus) == 'kontak_erat' ? 'selected' : '' }}>Masalah Pelayanan</option>
                        <option value="negatif" {{ old('tipe_kasus', $laporan->tipe_kasus) == 'negatif' ? 'selected' : '' }}>Insiden Ringan</option>
                    </select>
                    @error('tipe_kasus') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gejala</label>
                    <textarea name="gejala" class="form-control @error('gejala') is-invalid @enderror" rows="3">{{ old('gejala', $laporan->gejala) }}</textarea>
                    @error('gejala') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Tes</label>
                    <input type="text" name="lokasi_tes" class="form-control @error('lokasi_tes') is-invalid @enderror" 
                           value="{{ old('lokasi_tes', $laporan->lokasi_tes) }}">
                    @error('lokasi_tes') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Tes</label>
                    <input type="date" name="tanggal_tes" class="form-control @error('tanggal_tes') is-invalid @enderror" 
                           value="{{ old('tanggal_tes', $laporan->tanggal_tes?->format('Y-m-d')) }}">
                    @error('tanggal_tes') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Sembuh</label>
                    <input type="date" name="tanggal_sembuh" class="form-control @error('tanggal_sembuh') is-invalid @enderror" 
                           value="{{ old('tanggal_sembuh', $laporan->tanggal_sembuh?->format('Y-m-d')) }}">
                    <small class="text-muted">Kosongkan jika masih dalam proses penyembuhan</small>
                    @error('tanggal_sembuh') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan Tambahan</label>
                    <textarea name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="3">{{ old('catatan', $laporan->catatan) }}</textarea>
                    @error('catatan') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">✅ Simpan Perubahan</button>
                    <a href="{{ route('laporan-driver.show', $laporan->id) }}" class="btn btn-outline-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
