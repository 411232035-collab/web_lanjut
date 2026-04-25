@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4">+ Buat Diskusi Baru</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('forum-diskusi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Penulis (Anggota)</label>
                    <select name="anggota_id" class="form-control @error('anggota_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($anggota as $item)
                            <option value="{{ $item->id }}" {{ old('anggota_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('anggota_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Diskusi</label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" 
                           placeholder="Masukkan judul diskusi" value="{{ old('judul') }}" required>
                    @error('judul') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Konten/Isi Diskusi</label>
                    <textarea name="konten" class="form-control @error('konten') is-invalid @enderror" 
                              rows="6" placeholder="Tulis diskusi Anda..." required>{{ old('konten') }}</textarea>
                    @error('konten') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-control @error('kategori') is-invalid @enderror">
                        <option value="umum" {{ old('kategori') == 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="kesehatan" {{ old('kategori') == 'kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                        <option value="vaksinasi" {{ old('kategori') == 'vaksinasi' ? 'selected' : '' }}>Vaksinasi</option>
                        <option value="pencegahan" {{ old('kategori') == 'pencegahan' ? 'selected' : '' }}>Pencegahan</option>
                    </select>
                    @error('kategori') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">✅ Buat Diskusi</button>
                    <a href="{{ route('forum-diskusi.index') }}" class="btn btn-outline-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
