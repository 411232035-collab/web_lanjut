@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
<div class="container mt-5">
    <div class="row mb-5">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-dark mb-2">
                <i class="fas fa-edit text-primary"></i> Edit Transaksi
            </h1>
            <p class="text-muted">Perbarui informasi transaksi</p>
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
            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Kode Transaksi -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="kode_transaksi" class="form-label fw-bold">
                            <i class="fas fa-barcode"></i> Kode Transaksi
                        </label>
                        <input type="text" class="form-control form-control-lg @error('kode_transaksi') is-invalid @enderror" 
                               id="kode_transaksi" name="kode_transaksi" value="{{ old('kode_transaksi', $transaksi->kode_transaksi) }}">
                        @error('kode_transaksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal" class="form-label fw-bold">
                            <i class="fas fa-calendar"></i> Tanggal Transaksi
                        </label>
                        <input type="date" class="form-control form-control-lg @error('tanggal') is-invalid @enderror" 
                               id="tanggal" name="tanggal" value="{{ old('tanggal', $transaksi->tanggal->format('Y-m-d')) }}" required>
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
                                id="jenis" name="jenis" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="penjualan" {{ old('jenis', $transaksi->jenis) == 'penjualan' ? 'selected' : '' }}>Penjualan</option>
                            <option value="pembelian" {{ old('jenis', $transaksi->jenis) == 'pembelian' ? 'selected' : '' }}>Pembelian</option>
                            <option value="retur" {{ old('jenis', $transaksi->jenis) == 'retur' ? 'selected' : '' }}>Retur</option>
                            <option value="pembayaran" {{ old('jenis', $transaksi->jenis) == 'pembayaran' ? 'selected' : '' }}>Pembayaran</option>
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
                            <option value="draft" {{ old('status', $transaksi->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="pending" {{ old('status', $transaksi->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="selesai" {{ old('status', $transaksi->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ old('status', $transaksi->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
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
                               id="pelanggan" name="pelanggan" value="{{ old('pelanggan', $transaksi->pelanggan) }}" placeholder="Nama pelanggan (opsional)">
                        @error('pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="anggota_id" class="form-label fw-bold">
                            <i class="fas fa-users"></i> Anggota
                        </label>
                        <select class="form-select form-select-lg @error('anggota_id') is-invalid @enderror" 
                                id="anggota_id" name="anggota_id">
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($anggota as $a)
                                <option value="{{ $a->id }}" {{ old('anggota_id', $transaksi->anggota_id) == $a->id ? 'selected' : '' }}>
                                    {{ $a->nama }}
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
                               id="total" name="total" value="{{ old('total', $transaksi->total) }}" min="0" step="100" required
                               oninput="formatCurrency(this)">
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
                              id="keterangan" name="keterangan" rows="4" placeholder="Masukkan keterangan transaksi...">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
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
                        <i class="fas fa-save"></i> Simpan Perubahan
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
</style>
@endsection
