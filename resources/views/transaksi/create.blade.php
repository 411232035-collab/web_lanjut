@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="container mt-5">
    <div class="row mb-5">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-dark mb-2">
                <i class="fas fa-plus-circle text-primary"></i> Buat Transaksi Baru
            </h1>
            <p class="text-muted">Tambahkan transaksi penjualan, pembelian, atau pembayaran</p>
        </div>
        <div class="col-lg-4 text-end">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-5">
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <!-- Kode Transaksi -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="kode_transaksi" class="form-label fw-bold">
                            <i class="fas fa-barcode"></i> Kode Transaksi
                        </label>
                        <input type="text" class="form-control form-control-lg @error('kode_transaksi') is-invalid @enderror" 
                               id="kode_transaksi" name="kode_transaksi" value="{{ old('kode_transaksi', $kodeTransaksi) }}" readonly>
                        @error('kode_transaksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Kode otomatis</small>
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal" class="form-label fw-bold">
                            <i class="fas fa-calendar"></i> Tanggal Transaksi
                        </label>
                        <input type="date" class="form-control form-control-lg @error('tanggal') is-invalid @enderror" 
                               id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Jenis Transaksi -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="jenis" class="form-label fw-bold">
                            <i class="fas fa-exchange-alt"></i> Jenis Transaksi
                        </label>
                        <select class="form-select form-select-lg @error('jenis') is-invalid @enderror" 
                                id="jenis" name="jenis" required onchange="updateJenisUI()">
                            <option value="">-- Pilih Jenis --</option>
                            <option value="penjualan" {{ old('jenis') == 'penjualan' ? 'selected' : '' }}>
                                <i class="fas fa-arrow-up"></i> Penjualan
                            </option>
                            <option value="pembelian" {{ old('jenis') == 'pembelian' ? 'selected' : '' }}>
                                <i class="fas fa-arrow-down"></i> Pembelian
                            </option>
                            <option value="retur" {{ old('jenis') == 'retur' ? 'selected' : '' }}>
                                <i class="fas fa-undo"></i> Retur
                            </option>
                            <option value="pembayaran" {{ old('jenis') == 'pembayaran' ? 'selected' : '' }}>
                                <i class="fas fa-money-check"></i> Pembayaran
                            </option>
                        </select>
                        @error('jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label fw-bold">
                            <i class="fas fa-info-circle"></i> Status
                        </label>
                        <select class="form-select form-select-lg @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Pelanggan / Anggota -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="pelanggan" class="form-label fw-bold">
                            <i class="fas fa-user"></i> Nama Pelanggan
                        </label>
                        <input type="text" class="form-control form-control-lg @error('pelanggan') is-invalid @enderror" 
                               id="pelanggan" name="pelanggan" value="{{ old('pelanggan') }}" placeholder="Nama pelanggan (opsional)">
                        @error('pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="anggota_id" class="form-label fw-bold">
                            <i class="fas fa-users"></i> Anggota (Opsional)
                        </label>
                        <select class="form-select form-select-lg @error('anggota_id') is-invalid @enderror" 
                                id="anggota_id" name="anggota_id">
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($anggota as $a)
                                <option value="{{ $a->id }}" {{ old('anggota_id') == $a->id ? 'selected' : '' }}>
                                    {{ $a->nama }} ({{ $a->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Total -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="total" class="form-label fw-bold">
                            <i class="fas fa-money-bill-wave"></i> Jumlah Total (Rp)
                        </label>
                        <input type="number" class="form-control form-control-lg @error('total') is-invalid @enderror" 
                               id="total" name="total" value="{{ old('total', 0) }}" min="0" step="100" required
                               placeholder="0" oninput="formatCurrency(this)">
                        @error('total')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted" id="totalDisplay">Total: Rp 0</small>
                    </div>
                </div>

                <!-- Keterangan -->
                <div class="mb-4">
                    <label for="keterangan" class="form-label fw-bold">
                        <i class="fas fa-sticky-note"></i> Keterangan / Catatan
                    </label>
                    <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                              id="keterangan" name="keterangan" rows="4" placeholder="Masukkan keterangan transaksi...">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="d-grid gap-2 gap-md-3 d-md-flex justify-content-md-end">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-lg btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="reset" class="btn btn-lg btn-warning">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-lg btn-primary">
                        <i class="fas fa-save"></i> Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function formatCurrency(input) {
    let value = input.value.replace(/[^0-9]/g, '');
    let formatted = new Intl.NumberFormat('id-ID').format(value || 0);
    document.getElementById('totalDisplay').textContent = 'Total: Rp ' + formatted;
}

function updateJenisUI() {
    const jenis = document.getElementById('jenis').value;
    const pelangganLabel = document.querySelector('label[for="pelanggan"]');
    
    if (jenis === 'penjualan' || jenis === 'pembelian') {
        pelangganLabel.innerHTML = '<i class="fas fa-user"></i> Nama Pelanggan';
    } else if (jenis === 'retur') {
        pelangganLabel.innerHTML = '<i class="fas fa-undo"></i> Retur Dari';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    formatCurrency(document.getElementById('total'));
});
</script>

<style>
    .form-label {
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
</style>
@endsection
