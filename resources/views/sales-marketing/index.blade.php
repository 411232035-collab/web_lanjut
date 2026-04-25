@extends('layouts.app')

@section('title', 'Daftar Sales & Marketing')

@section('content')
<div class="container-fluid mt-5">
    <!-- Header Section -->
    <div class="row mb-5">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold text-dark">
                <i class="fas fa-chart-line text-success"></i> Manajemen Sales & Marketing
            </h1>
            <p class="text-muted">Kelola kampanye sales dan marketing dengan efektif dan terukur</p>
        </div>
        <div class="col-lg-4 text-end">
            <a href="{{ route('sales-marketing.create') }}" class="btn btn-success btn-lg">
                <i class="fas fa-plus"></i> Buat Kampanye Baru
            </a>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text text-muted mb-1">Total Anggaran</p>
                            <h3 class="card-title text-primary">Rp {{ number_format($totalBudget, 0, ',', '.') }}</h3>
                        </div>
                        <i class="fas fa-wallet fa-3x text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text text-muted mb-1">Total Hasil</p>
                            <h3 class="card-title text-success">Rp {{ number_format($totalHasil, 0, ',', '.') }}</h3>
                        </div>
                        <i class="fas fa-trophy fa-3x text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text text-muted mb-1">Kampanye Sales</p>
                            <h3 class="card-title text-info">{{ $salesCount }}</h3>
                        </div>
                        <i class="fas fa-user-tie fa-3x text-info opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text text-muted mb-1">Kampanye Marketing</p>
                            <h3 class="card-title text-warning">{{ $marketingCount }}</h3>
                        </div>
                        <i class="fas fa-megaphone fa-3x text-warning opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-body">
            <form method="GET" action="{{ route('sales-marketing.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama, pelanggan, kampanye..." value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-bold">Tipe</label>
                    <select name="tipe" class="form-select">
                        <option value="">- Semua -</option>
                        <option value="sales" {{ request('tipe') == 'sales' ? 'selected' : '' }}>Sales</option>
                        <option value="marketing" {{ request('tipe') == 'marketing' ? 'selected' : '' }}>Marketing</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">- Semua -</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Alert Messages -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Cards Grid -->
    <div class="row g-4">
        @forelse($salesMarketing as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 campaign-card">
                    <!-- Card Header -->
                    <div class="card-header border-0 pb-0 pt-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-title mb-1 text-truncate">
                                    @if($item->tipe == 'sales')
                                        <i class="fas fa-user-tie text-info"></i>
                                    @else
                                        <i class="fas fa-megaphone text-warning"></i>
                                    @endif
                                    {{ $item->nama }}
                                </h6>
                                <small class="text-muted">{{ $item->kampanye ?? 'Kampanye tidak ada' }}</small>
                            </div>
                            @php
                                $statusBadge = [
                                    'active' => 'success',
                                    'inactive' => 'secondary',
                                    'completed' => 'info',
                                    'pending' => 'warning',
                                ][$item->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusBadge }}">{{ ucfirst($item->status) }}</span>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Pelanggan -->
                        @if($item->pelanggan)
                            <p class="mb-3">
                                <small class="text-muted"><i class="fas fa-user"></i> {{ $item->pelanggan }}</small>
                            </p>
                        @endif

                        <!-- Progress Bar -->
                        @if($item->budget && $item->hasil)
                            @php
                                $progress = ($item->hasil / $item->budget) * 100;
                                $progressColor = $progress >= 75 ? 'success' : ($progress >= 50 ? 'info' : 'warning');
                            @endphp
                            <div class="mb-3">
                                <small class="text-muted d-block mb-2">
                                    Pencapaian: {{ number_format($progress, 1) }}%
                                </small>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-{{ $progressColor }}" role="progressbar" style="width: {{ min($progress, 100) }}%"></div>
                                </div>
                            </div>
                        @endif

                        <!-- Budget & Hasil -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <small class="text-muted d-block">Anggaran</small>
                                <strong class="text-primary">Rp {{ number_format($item->budget, 0, ',', '.') }}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Hasil</small>
                                <strong class="text-success">Rp {{ number_format($item->hasil, 0, ',', '.') }}</strong>
                            </div>
                        </div>

                        <!-- Target -->
                        @if($item->target)
                            <p class="mb-2">
                                <small class="text-muted">Target:</small><br>
                                <small>{{ $item->target }}</small>
                            </p>
                        @endif
                    </div>

                    <!-- Card Footer -->
                    <div class="card-footer border-top-0 bg-transparent">
                        <div class="d-grid gap-2 d-sm-flex">
                            <a href="{{ route('sales-marketing.show', $item->id) }}" class="btn btn-sm btn-primary flex-grow-1">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                            <a href="{{ route('sales-marketing.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('sales-marketing.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                    <p class="text-muted">Tidak ada kampanye ditemukan</p>
                    <a href="{{ route('sales-marketing.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Buat Kampanye Pertama
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $salesMarketing->links() }}
    </div>
</div>

<style>
    .campaign-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .campaign-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15) !important;
    }
    
    .text-truncate {
        max-width: 200px;
    }
    
    .progress {
        border-radius: 0.25rem;
    }
</style>
@endsection
