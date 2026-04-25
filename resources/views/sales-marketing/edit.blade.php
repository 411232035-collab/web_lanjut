@extends('layouts.app')

@section('title', 'Edit Kampanye')

@section('content')
<div class="container mt-5">
    <div class="row mb-5">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold text-dark mb-2">
                <i class="fas fa-edit text-warning"></i> Edit Kampanye
            </h1>
            <p class="text-muted">Perbarui informasi kampanye</p>
        </div>
        <div class="col-lg-4 text-end">
            <a href="{{ route('sales-marketing.index') }}" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-5">
            <form action="{{ route('sales-marketing.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama Kampanye -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="nama" class="form-label fw-bold">
                            <i class="fas fa-heading"></i> Nama Kampanye
                        </label>
                        <input type="text" class="form-control form-control-lg @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama', $item->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tipe" class="form-label fw-bold">
                            <i class="fas fa-list"></i> Tipe Kampanye
                        </label>
                        <select class="form-select form-select-lg @error('tipe') is-invalid @enderror" 
                                id="tipe" name="tipe" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="sales" {{ old('tipe', $item->tipe) == 'sales' ? 'selected' : '' }}>Sales</option>
                            <option value="marketing" {{ old('tipe', $item->tipe) == 'marketing' ? 'selected' : '' }}>Marketing</option>
                        </select>
                        @error('tipe')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Pelanggan & Kampanye -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="pelanggan" class="form-label fw-bold">
                            <i class="fas fa-user"></i> Nama Pelanggan/Target
                        </label>
                        <input type="text" class="form-control form-control-lg @error('pelanggan') is-invalid @enderror" 
                               id="pelanggan" name="pelanggan" value="{{ old('pelanggan', $item->pelanggan) }}">
                        @error('pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="kampanye" class="form-label fw-bold">
                            <i class="fas fa-bullhorn"></i> Nama Kampanye/Channel
                        </label>
                        <input type="text" class="form-control form-control-lg @error('kampanye') is-invalid @enderror" 
                               id="kampanye" name="kampanye" value="{{ old('kampanye', $item->kampanye) }}">
                        @error('kampanye')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Target & Status -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="target" class="form-label fw-bold">
                            <i class="fas fa-bullseye"></i> Target/Tujuan
                        </label>
                        <input type="text" class="form-control form-control-lg @error('target') is-invalid @enderror" 
                               id="target" name="target" value="{{ old('target', $item->target) }}">
                        @error('target')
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
                            <option value="pending" {{ old('status', $item->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="active" {{ old('status', $item->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $item->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            <option value="completed" {{ old('status', $item->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Budget & Hasil -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="budget" class="form-label fw-bold">
                            <i class="fas fa-wallet"></i> Anggaran (Rp)
                        </label>
                        <input type="number" class="form-control form-control-lg @error('budget') is-invalid @enderror" 
                               id="budget" name="budget" value="{{ old('budget', $item->budget) }}" min="0" step="1000"
                               oninput="formatCurrency(this, 'budgetDisplay')">
                        @error('budget')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted" id="budgetDisplay">Rp 0</small>
                    </div>

                    <div class="col-md-6">
                        <label for="hasil" class="form-label fw-bold">
                            <i class="fas fa-chart-line"></i> Hasil/Outcome (Rp)
                        </label>
                        <input type="number" class="form-control form-control-lg @error('hasil') is-invalid @enderror" 
                               id="hasil" name="hasil" value="{{ old('hasil', $item->hasil) }}" min="0" step="1000"
                               oninput="formatCurrency(this, 'hasilDisplay')">
                        @error('hasil')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted" id="hasilDisplay">Rp 0</small>
                    </div>
                </div>

                <!-- Catatan -->
                <div class="mb-4">
                    <label for="catatan" class="form-label fw-bold">
                        <i class="fas fa-sticky-note"></i> Catatan/Deskripsi
                    </label>
                    <textarea class="form-control @error('catatan') is-invalid @enderror" 
                              id="catatan" name="catatan" rows="4">{{ old('catatan', $item->catatan) }}</textarea>
                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="d-grid gap-2 gap-md-3 d-md-flex justify-content-md-end">
                    <a href="{{ route('sales-marketing.index') }}" class="btn btn-lg btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="reset" class="btn btn-lg btn-warning">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-lg btn-success">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function formatCurrency(input, displayId) {
    let value = input.value.replace(/[^0-9]/g, '');
    let formatted = new Intl.NumberFormat('id-ID').format(value || 0);
    document.getElementById(displayId).textContent = 'Rp ' + formatted;
}

document.addEventListener('DOMContentLoaded', function() {
    formatCurrency(document.getElementById('budget'), 'budgetDisplay');
    formatCurrency(document.getElementById('hasil'), 'hasilDisplay');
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
