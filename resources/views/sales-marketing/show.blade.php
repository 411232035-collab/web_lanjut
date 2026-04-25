@extends('layouts.app')

@section('title', 'Detail Kampanye')

@section('content')
<div class="container mt-5">
    <div class="row mb-5">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-dark mb-2">
                <i class="fas fa-chart-bar text-success"></i> Detail Kampanye
            </h1>
            <p class="text-muted">Informasi lengkap kampanye</p>
        </div>
        <div class="col-lg-4 text-end">
            <a href="{{ route('sales-marketing.edit', $item->id) }}" class="btn btn-warning btn-lg me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('sales-marketing.index') }}" class="btn btn-secondary btn-lg">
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
        <div class="card-header bg-success text-white py-4">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="mb-0">
                        @if($item->tipe == 'sales')
                            <i class="fas fa-user-tie"></i>
                        @else
                            <i class="fas fa-megaphone"></i>
                        @endif
                        {{ $item->nama }}
                    </h3>
                </div>
                <div class="col-auto">
                    @php
                        $statusBadge = [
                            'active' => 'success',
                            'inactive' => 'secondary',
                            'completed' => 'info',
                            'pending' => 'warning',
                        ][$item->status] ?? 'secondary';
                    @endphp
                    <span class="badge bg-light text-dark p-3 me-2">{{ ucfirst($item->tipe) }}</span>
                    <span class="badge bg-{{ $statusBadge }} p-3">{{ ucfirst($item->status) }}</span>
                </div>
            </div>
        </div>

        <div class="card-body p-5">
            <!-- Budget & Hasil Progress -->
            <div class="row mb-5">
                <div class="col-md-6">
                    <h5 class="text-muted mb-3"><i class="fas fa-wallet"></i> Anggaran</h5>
                    <h2 class="text-primary mb-3">Rp {{ number_format($item->budget, 0, ',', '.') }}</h2>
                </div>
                <div class="col-md-6">
                    <h5 class="text-muted mb-3"><i class="fas fa-trophy"></i> Hasil/Outcome</h5>
                    <h2 class="text-success mb-3">Rp {{ number_format($item->hasil, 0, ',', '.') }}</h2>
                </div>
            </div>

            <!-- Progress Tracking -->
            @if($item->budget && $item->hasil)
                <div class="mb-5">
                    <h5 class="text-muted mb-3"><i class="fas fa-chart-pie"></i> Pencapaian Target</h5>
                    @php
                        $progress = ($item->hasil / $item->budget) * 100;
                        $progressColor = $progress >= 75 ? 'success' : ($progress >= 50 ? 'info' : 'warning');
                    @endphp
                    
                    <div class="progress mb-3" style="height: 30px;">
                        <div class="progress-bar bg-{{ $progressColor }}" role="progressbar" style="width: {{ min($progress, 100) }}%">
                            <span class="fw-bold text-white">{{ number_format($progress, 1) }}%</span>
                        </div>
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-md-4">
                            <small class="text-muted">Pencapaian</small><br>
                            <strong>{{ number_format($progress, 1) }}%</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Sisa Target</small><br>
                            <strong>Rp {{ number_format($item->budget - $item->hasil, 0, ',', '.') }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">ROI</small><br>
                            @php
                                $roi = ($item->hasil / $item->budget) * 100;
                            @endphp
                            <strong class="text-{{ $roi > 100 ? 'success' : 'danger' }}">{{ number_format($roi, 1) }}%</strong>
                        </div>
                    </div>
                </div>
            @endif

            <hr class="my-5">

            <!-- Campaign Details -->
            <div class="row mb-5">
                @if($item->pelanggan)
                    <div class="col-md-6 mb-4">
                        <h5 class="text-muted mb-3"><i class="fas fa-user"></i> Pelanggan/Target</h5>
                        <div class="card bg-light border-0 p-3">
                            <h6 class="fw-bold">{{ $item->pelanggan }}</h6>
                        </div>
                    </div>
                @endif

                @if($item->kampanye)
                    <div class="col-md-6 mb-4">
                        <h5 class="text-muted mb-3"><i class="fas fa-bullhorn"></i> Kampanye/Channel</h5>
                        <div class="card bg-light border-0 p-3">
                            <h6 class="fw-bold">{{ $item->kampanye }}</h6>
                        </div>
                    </div>
                @endif

                @if($item->target)
                    <div class="col-md-6 mb-4">
                        <h5 class="text-muted mb-3"><i class="fas fa-bullseye"></i> Target/Tujuan</h5>
                        <div class="card bg-light border-0 p-3">
                            <p class="mb-0">{{ $item->target }}</p>
                        </div>
                    </div>
                @endif
            </div>

            @if($item->catatan)
                <hr class="my-5">
                <div>
                    <h5 class="text-muted mb-3"><i class="fas fa-sticky-note"></i> Catatan</h5>
                    <p class="text-dark bg-light p-4 rounded">{{ $item->catatan }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Additional Info -->
    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <h5 class="mb-0"><i class="fas fa-calendar"></i> Timeline</h5>
                </div>
                <div class="card-body">
                    <div class="row g-0">
                        <div class="col-6 border-end border-bottom">
                            <small class="text-muted d-block">Dibuat</small>
                            <strong class="small">{{ $item->created_at->format('d M Y') }}</strong><br>
                            <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                        </div>
                        <div class="col-6 border-bottom">
                            <small class="text-muted d-block">Diperbarui</small>
                            <strong class="small">{{ $item->updated_at->format('d M Y') }}</strong><br>
                            <small class="text-muted">{{ $item->updated_at->format('H:i') }}</small>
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
                    <a href="{{ route('sales-marketing.edit', $item->id) }}" class="btn btn-warning w-100 mb-2">
                        <i class="fas fa-edit"></i> Edit Kampanye
                    </a>
                    <form action="{{ route('sales-marketing.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash"></i> Hapus Kampanye
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .progress {
        border-radius: 0.5rem;
        background-color: #e9ecef;
    }
    
    .card {
        transition: transform 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
</style>
@endsection
