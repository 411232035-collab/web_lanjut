@extends('layouts.app')

@section('title', 'Daftar Transaksi')

@section('content')
<div class="container-fluid mt-5">
    <!-- Header Section -->
    <div class="row mb-5">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold text-dark">
                <i class="fas fa-exchange-alt text-primary"></i> Manajemen Transaksi
            </h1>
            <p class="text-muted">Kelola semua transaksi penjualan, pembelian, dan pembayaran dengan mudah</p>
        </div>
        <div class="col-lg-4 text-end">
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Transaksi Baru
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
                            <p class="card-text text-muted mb-1">Total Pendapatan</p>
                            <h3 class="card-title text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                        </div>
                        <i class="fas fa-money-bill-wave fa-3x text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text text-muted mb-1">Total Pembelian</p>
                            <h3 class="card-title text-danger">Rp {{ number_format($totalPembelian, 0, ',', '.') }}</h3>
                        </div>
                        <i class="fas fa-shopping-cart fa-3x text-danger opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text text-muted mb-1">Transaksi Hari Ini</p>
                            <h3 class="card-title text-info">{{ $transaksiHariIni }}</h3>
                        </div>
                        <i class="fas fa-calendar-day fa-3x text-info opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="card-text text-muted mb-1">Menunggu Verifikasi</p>
                            <h3 class="card-title text-warning">{{ $transaksiMenunggu }}</h3>
                        </div>
                        <i class="fas fa-hourglass-half fa-3x text-warning opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-body">
            <form method="GET" action="{{ route('transaksi.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Kode, pelanggan..." value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-bold">Jenis Transaksi</label>
                    <select name="jenis" class="form-select">
                        <option value="">- Semua -</option>
                        <option value="penjualan" {{ request('jenis') == 'penjualan' ? 'selected' : '' }}>Penjualan</option>
                        <option value="pembelian" {{ request('jenis') == 'pembelian' ? 'selected' : '' }}>Pembelian</option>
                        <option value="retur" {{ request('jenis') == 'retur' ? 'selected' : '' }}>Retur</option>
                        <option value="pembayaran" {{ request('jenis') == 'pembayaran' ? 'selected' : '' }}>Pembayaran</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">- Semua -</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-bold">Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-bold">Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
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

    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light border-bottom">
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Pelanggan/Anggota</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $item)
                        <tr class="align-middle">
                            <td>
                                <strong>{{ $item->kode_transaksi }}</strong>
                            </td>
                            <td>{{ $item->tanggal->format('d M Y') }}</td>
                            <td>
                                @php
                                    $badgeClass = [
                                        'penjualan' => 'success',
                                        'pembelian' => 'info',
                                        'retur' => 'warning',
                                        'pembayaran' => 'primary',
                                    ][$item->jenis] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $badgeClass }}">{{ ucfirst($item->jenis) }}</span>
                            </td>
                            <td>
                                @if($item->anggota)
                                    <span class="text-primary">{{ $item->anggota->nama }}</span>
                                @else
                                    {{ $item->pelanggan ?? '-' }}
                                @endif
                            </td>
                            <td>
                                <strong class="text-success">Rp {{ number_format($item->total, 0, ',', '.') }}</strong>
                            </td>
                            <td>
                                @php
                                    $statusBadge = [
                                        'draft' => 'secondary',
                                        'pending' => 'warning',
                                        'selesai' => 'success',
                                        'dibatalkan' => 'danger',
                                    ][$item->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $statusBadge }}">{{ ucfirst($item->status) }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('transaksi.show', $item->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('transaksi.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('transaksi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">Tidak ada transaksi ditemukan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="card-footer border-top-0 bg-light">
            {{ $transaksi->links() }}
        </div>
    </div>
</div>

<style>
    .display-5 {
        letter-spacing: -1px;
    }
    
    .table-hover tbody tr {
        transition: background-color 0.15s ease-in-out;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    .btn-sm {
        padding: 0.375rem 0.6rem;
        font-size: 0.875rem;
    }
</style>
@endsection
