@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container mt-5">
    <div class="row mb-5">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-dark mb-2">
                <i class="fas fa-receipt text-primary"></i> Detail Transaksi
            </h1>
            <p class="text-muted">Informasi lengkap transaksi</p>
        </div>
        <div class="col-lg-4 text-end">
            <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning btn-lg me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Main Info Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-primary text-white py-4">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="mb-0">
                        <i class="fas fa-barcode"></i> {{ $transaksi->kode_transaksi }}
                    </h3>
                </div>
                <div class="col-auto">
                    @php
                        $badgeClass = [
                            'penjualan' => 'success',
                            'pembelian' => 'info',
                            'retur' => 'warning',
                            'pembayaran' => 'primary',
                        ][$transaksi->jenis] ?? 'secondary';
                        
                        $statusBadge = [
                            'draft' => 'secondary',
                            'pending' => 'warning',
                            'selesai' => 'success',
                            'dibatalkan' => 'danger',
                        ][$transaksi->status] ?? 'secondary';
                    @endphp
                    <span class="badge bg-light text-dark p-3 me-2">{{ ucfirst($transaksi->jenis) }}</span>
                    <span class="badge bg-{{ $statusBadge }} p-3">{{ ucfirst($transaksi->status) }}</span>
                </div>
            </div>
        </div>

        <div class="card-body p-5">
            <div class="row mb-5">
                <div class="col-md-6">
                    <h5 class="text-muted mb-3"><i class="fas fa-calendar"></i> Tanggal & Waktu</h5>
                    <h3 class="text-dark">{{ $transaksi->tanggal->format('d M Y') }}</h3>
                    <small class="text-muted">{{ $transaksi->created_at->format('H:i:s') }}</small>
                </div>
                <div class="col-md-6">
                    <h5 class="text-muted mb-3"><i class="fas fa-money-bill-wave"></i> Total Transaksi</h5>
                    <h3 class="text-success">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</h3>
                </div>
            </div>

            <hr class="my-5">

            <div class="row mb-5">
                <div class="col-md-6">
                    <h5 class="text-muted mb-3"><i class="fas fa-user"></i> Pelanggan/Anggota</h5>
                    @if($transaksi->anggota)
                        <div class="card bg-light border-0 p-3">
                            <h6 class="mb-1 fw-bold">{{ $transaksi->anggota->nama }}</h6>
                            <small class="text-muted">
                                <i class="fas fa-envelope"></i> {{ $transaksi->anggota->email }}<br>
                                <i class="fas fa-phone"></i> {{ $transaksi->anggota->no_hp }}
                            </small>
                        </div>
                    @elseif($transaksi->pelanggan)
                        <h6 class="fw-bold">{{ $transaksi->pelanggan }}</h6>
                    @else
                        <p class="text-muted">-</p>
                    @endif
                </div>

                <div class="col-md-6">
                    <h5 class="text-muted mb-3"><i class="fas fa-info-circle"></i> Jenis Transaksi</h5>
                    <p class="fw-bold">
                        @php
                            $jenisLabel = [
                                'penjualan' => 'Penjualan / Pendapatan',
                                'pembelian' => 'Pembelian / Pengeluaran',
                                'retur' => 'Retur Barang',
                                'pembayaran' => 'Pembayaran / Cicilan',
                            ][$transaksi->jenis] ?? ucfirst($transaksi->jenis);
                        @endphp
                        {{ $jenisLabel }}
                    </p>
                </div>
            </div>

            @if($transaksi->keterangan)
                <hr class="my-5">
                <div>
                    <h5 class="text-muted mb-3"><i class="fas fa-sticky-note"></i> Keterangan</h5>
                    <p class="text-dark bg-light p-3 rounded">{{ $transaksi->keterangan }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Additional Info -->
    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat</h5>
                </div>
                <div class="card-body">
                    <div class="row g-0">
                        <div class="col-6 border-end border-bottom">
                            <small class="text-muted d-block">Dibuat</small>
                            <strong>{{ $transaksi->created_at->format('d M Y H:i') }}</strong>
                        </div>
                        <div class="col-6 border-bottom">
                            <small class="text-muted d-block">Diperbarui</small>
                            <strong>{{ $transaksi->updated_at->format('d M Y H:i') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0"><i class="fas fa-cog"></i> Aksi</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning w-100 mb-2">
                        <i class="fas fa-edit"></i> Edit Transaksi
                    </a>
                    <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash"></i> Hapus Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
</style>
@endsection
