@extends('layouts.admin')

@section('title', 'Detail Anggota')

@section('content')
<style>
    .kbgg-btn {
        background: linear-gradient(135deg, #9b7b23, #d4af37);
        color: #111 !important;
        border: none;
        font-weight: 700;
    }
    .kbgg-btn:hover {
        background: linear-gradient(135deg, #d4af37, #e5c868);
        color: #111 !important;
    }
    .badge-kbgg {
        background: #2a2d35;
        color: #f5e6b3;
        border: 1px solid rgba(212, 175, 55, 0.35);
        padding: 0.35rem 0.6rem;
    }
</style>
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>Detail Anggota</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('anggota.edit', $anggota->id) }}" class="btn kbgg-btn">✏️ Edit</a>
            <a href="{{ route('anggota.index') }}" class="btn btn-default">⬅️ Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Informasi Umum</h5>
                </div>
                <div class="card-body">
                    <p><strong>Nama:</strong> {{ $anggota->nama }}</p>
                    <p><strong>Email:</strong> {{ $anggota->email }}</p>
                    <p><strong>No. HP:</strong> {{ $anggota->no_hp }}</p>
                    <p><strong>Bukti Pembayaran:</strong> {{ $anggota->bukti_pembayaran ? $anggota->bukti_pembayaran : '-' }}</p>
                    <p><strong>Alamat:</strong> {{ $anggota->alamat }}</p>
                    <p><strong>Tanggal Lahir:</strong> {{ $anggota->tanggal_lahir->format('d-m-Y') }}</p>
                    <p><strong>Terdaftar:</strong> {{ $anggota->terdaftar_pada->format('d-m-Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Status Kesehatan</h5>
                </div>
                <div class="card-body">
                    <p><strong>Status Vaksinasi:</strong> <span class="badge badge-kbgg">{{ ucfirst($anggota->status_vaksin) }}</span></p>
                    <p><strong>Status Kesehatan:</strong> <span class="badge badge-kbgg">{{ ucfirst($anggota->status_kesehatan) }}</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan Driver -->
    <div class="card mt-4">
        <div class="card-header">
            <h5>📋 Laporan Driver ({{ $anggota->laporanDriver->count() }})</h5>
        </div>
        <div class="card-body">
            @forelse($anggota->laporanDriver as $laporan)
                <div class="border-bottom pb-2 mb-2">
                    <strong>{{ $laporan->tipe_kasus }}</strong> - {{ $laporan->tanggal_laporan->format('d-m-Y') }}
                    <p class="text-muted mb-0">{{ $laporan->gejala }}</p>
                </div>
            @empty
                <p class="text-muted">Belum ada laporan driver</p>
            @endforelse
        </div>
    </div>

    <!-- Jadwal Shift -->
    <div class="card mt-4">
        <div class="card-header">
            <h5>⏰ Jadwal Shift ({{ $anggota->jadwalShift->count() }})</h5>
        </div>
        <div class="card-body">
            @forelse($anggota->jadwalShift as $jadwal)
                <div class="border-bottom pb-2 mb-2">
                    <strong>{{ ucfirst($jadwal->dosis) }}</strong> - {{ $jadwal->tanggal_jadwal->format('d-m-Y') }}
                    <p class="text-muted mb-0">{{ $jadwal->lokasi_vaksin }} ({{ $jadwal->jenis_vaksin ?? 'Belum ada' }})</p>
                </div>
            @empty
                <p class="text-muted">Belum ada jadwal shift</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
