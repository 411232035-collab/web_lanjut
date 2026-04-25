@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>Detail Laporan Driver</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('laporan-driver.edit', $laporan->id) }}" class="btn btn-warning">✏️ Edit</a>
            <a href="{{ route('laporan-driver.index') }}" class="btn btn-secondary">⬅️ Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Informasi Laporan</h5>
                </div>
                <div class="card-body">
                    <p><strong>Anggota:</strong> <a href="{{ route('anggota.show', $laporan->anggota->id) }}">{{ $laporan->anggota->nama }}</a></p>
                    <p><strong>Tipe Kasus:</strong> 
                        <span class="badge bg-{{ $laporan->tipe_kasus == 'positif' ? 'danger' : ($laporan->tipe_kasus == 'negatif' ? 'success' : 'warning') }}">
                            {{ ucfirst($laporan->tipe_kasus) }}
                        </span>
                    </p>
                    <p><strong>Tanggal Laporan:</strong> {{ $laporan->tanggal_laporan->format('d-m-Y') }}</p>
                    <p><strong>Gejala:</strong> {{ $laporan->gejala ?? '-' }}</p>
                    <p><strong>Lokasi Tes:</strong> {{ $laporan->lokasi_tes ?? '-' }}</p>
                    <p><strong>Tanggal Tes:</strong> {{ $laporan->tanggal_tes?->format('d-m-Y') ?? '-' }}</p>
                    <p><strong>Tanggal Sembuh:</strong> 
                        @if($laporan->tanggal_sembuh)
                            <span class="badge bg-success">{{ $laporan->tanggal_sembuh->format('d-m-Y') }}</span>
                        @else
                            <span class="badge bg-warning">Masih dalam proses penyembuhan</span>
                        @endif
                    </p>
                    <p><strong>Catatan:</strong> {{ $laporan->catatan ?? '-' }}</p>
                    <p><strong>Tercatat pada:</strong> {{ $laporan->created_at->format('d-m-Y H:i') }}</p>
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
                    <p class="mb-3">{{ $laporan->anggota->nama }}</p>
                    
                    <p class="mb-1"><strong>Email:</strong></p>
                    <p class="mb-3">{{ $laporan->anggota->email }}</p>
                    
                    <p class="mb-1"><strong>No. HP:</strong></p>
                    <p class="mb-3">{{ $laporan->anggota->no_hp }}</p>
                    
                    <p class="mb-1"><strong>Status Vaksin:</strong></p>
                    <p class="mb-3"><span class="badge bg-info">{{ ucfirst($laporan->anggota->status_vaksin) }}</span></p>
                    
                    <a href="{{ route('anggota.show', $laporan->anggota->id) }}" class="btn btn-sm btn-primary w-100">
                        Lihat Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
