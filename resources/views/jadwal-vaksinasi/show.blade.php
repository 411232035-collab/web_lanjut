@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>Detail Jadwal Shift</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('jadwal-shift.edit', $jadwal->id) }}" class="btn btn-warning">✏️ Edit</a>
            <a href="{{ route('jadwal-shift.index') }}" class="btn btn-secondary">⬅️ Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5>Informasi Jadwal</h5>
                </div>
                <div class="card-body">
                    <p><strong>Anggota:</strong> <a href="{{ route('anggota.show', $jadwal->anggota->id) }}">{{ $jadwal->anggota->nama }}</a></p>
                    <p><strong>Dosis:</strong> <span class="badge bg-info">{{ ucfirst($jadwal->dosis) }}</span></p>
                    <p><strong>Tanggal Jadwal:</strong> {{ $jadwal->tanggal_jadwal->format('d-m-Y') }}</p>
                    <p><strong>Lokasi Vaksin:</strong> {{ $jadwal->lokasi_vaksin }}</p>
                    <p><strong>Jenis Vaksin:</strong> {{ $jadwal->jenis_vaksin ?? '-' }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $jadwal->status == 'selesai' ? 'success' : ($jadwal->status == 'dibatalkan' ? 'danger' : 'warning') }}">
                            {{ ucfirst($jadwal->status) }}
                        </span>
                    </p>
                    <p><strong>Tanggal Selesai:</strong> {{ $jadwal->tanggal_selesai?->format('d-m-Y') ?? '-' }}</p>
                    <p><strong>Petugas Vaksin:</strong> {{ $jadwal->petugas_vaksin ?? '-' }}</p>
                    <p><strong>Catatan:</strong> {{ $jadwal->catatan ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Data Anggota</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Nama:</strong></p>
                    <p class="mb-3">{{ $jadwal->anggota->nama }}</p>
                    
                    <p class="mb-1"><strong>Email:</strong></p>
                    <p class="mb-3">{{ $jadwal->anggota->email }}</p>
                    
                    <p class="mb-1"><strong>No. HP:</strong></p>
                    <p class="mb-3">{{ $jadwal->anggota->no_hp }}</p>
                    
                    <a href="{{ route('anggota.show', $jadwal->anggota->id) }}" class="btn btn-sm btn-primary w-100">
                        Lihat Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
