@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="mb-4">✏️ Edit Jadwal Shift</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('jadwal-shift.update', $jadwal->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Tanggal Jadwal</label>
                    <input type="date" name="tanggal_jadwal" class="form-control @error('tanggal_jadwal') is-invalid @enderror" 
                           value="{{ old('tanggal_jadwal', $jadwal->tanggal_jadwal->format('Y-m-d')) }}" required>
                    @error('tanggal_jadwal') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Vaksin</label>
                    <input type="text" name="lokasi_vaksin" class="form-control @error('lokasi_vaksin') is-invalid @enderror" 
                           value="{{ old('lokasi_vaksin', $jadwal->lokasi_vaksin) }}" required>
                    @error('lokasi_vaksin') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Vaksin</label>
                    <input type="text" name="jenis_vaksin" class="form-control @error('jenis_vaksin') is-invalid @enderror" 
                           value="{{ old('jenis_vaksin', $jadwal->jenis_vaksin) }}">
                    @error('jenis_vaksin') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                        <option value="terjadwal" {{ old('status', $jadwal->status) == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="selesai" {{ old('status', $jadwal->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ old('status', $jadwal->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                           value="{{ old('tanggal_selesai', $jadwal->tanggal_selesai?->format('Y-m-d')) }}">
                    @error('tanggal_selesai') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Petugas Vaksin</label>
                    <input type="text" name="petugas_vaksin" class="form-control @error('petugas_vaksin') is-invalid @enderror" 
                           value="{{ old('petugas_vaksin', $jadwal->petugas_vaksin) }}">
                    @error('petugas_vaksin') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="3">{{ old('catatan', $jadwal->catatan) }}</textarea>
                    @error('catatan') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">✅ Simpan Perubahan</button>
                    <a href="{{ route('jadwal-shift.show', $jadwal->id) }}" class="btn btn-outline-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
