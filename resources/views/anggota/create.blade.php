@extends('layouts.admin')

@section('title', 'Tambah Anggota')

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
</style>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Anggota Baru</h3>
            </div>

            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama') }}" required>
                        @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>No. HP</label>
                        <input type="tel" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                               value="{{ old('no_hp') }}" required>
                        @error('no_hp') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                  rows="3" required>{{ old('alamat') }}</textarea>
                        @error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                               value="{{ old('tanggal_lahir') }}" required>
                        @error('tanggal_lahir') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Bukti Pembayaran Uang Kas</label>
                        <input type="text" name="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror"
                               value="{{ old('bukti_pembayaran') }}" placeholder="Contoh: Transfer BCA 123456">
                        @error('bukti_pembayaran') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn kbgg-btn">Simpan</button>
                    <a href="{{ route('dashboard.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
