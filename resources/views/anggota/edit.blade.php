@extends('layouts.admin')

@section('title', 'Edit Anggota')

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
                <h3 class="card-title">Form Edit Anggota</h3>
            </div>

            <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
                @csrf
                @method('PUT')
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
                               value="{{ old('nama', $anggota->nama) }}" required>
                        @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $anggota->email) }}" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>No. HP</label>
                        <input type="tel" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                               value="{{ old('no_hp', $anggota->no_hp) }}" required>
                        @error('no_hp') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" required>{{ old('alamat', $anggota->alamat) }}</textarea>
                        @error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                               value="{{ old('tanggal_lahir', $anggota->tanggal_lahir->format('Y-m-d')) }}" required>
                        @error('tanggal_lahir') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Bukti Pembayaran Uang Kas</label>
                        <textarea name="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror"
                                  rows="2" placeholder="Contoh: Transfer BCA 123456">{{ old('bukti_pembayaran', $anggota->bukti_pembayaran) }}</textarea>
                        @error('bukti_pembayaran') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn kbgg-btn">Simpan Perubahan</button>
                    <a href="{{ route('dashboard.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
