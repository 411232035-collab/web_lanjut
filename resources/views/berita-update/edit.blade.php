@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4">✏️ Edit Berita</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('berita-update.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Berita</label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" 
                           value="{{ old('judul', $berita->judul) }}" required>
                    @error('judul') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Konten Berita</label>
                    <textarea name="konten" class="form-control @error('konten') is-invalid @enderror" 
                              rows="8" required>{{ old('konten', $berita->konten) }}</textarea>
                    @error('konten') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Penulis</label>
                            <input type="text" name="penulis" class="form-control @error('penulis') is-invalid @enderror" 
                                   value="{{ old('penulis', $berita->penulis) }}">
                            @error('penulis') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-control @error('kategori') is-invalid @enderror">
                                <option value="update" {{ old('kategori', $berita->kategori) == 'update' ? 'selected' : '' }}>Update</option>
                                <option value="edukasi" {{ old('kategori', $berita->kategori) == 'edukasi' ? 'selected' : '' }}>Edukasi</option>
                                <option value="pemberitahuan" {{ old('kategori', $berita->kategori) == 'pemberitahuan' ? 'selected' : '' }}>Pemberitahuan</option>
                                <option value="tips" {{ old('kategori', $berita->kategori) == 'tips' ? 'selected' : '' }}>Tips</option>
                            </select>
                            @error('kategori') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    @if($berita->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $berita->gambar) }}" class="img-thumbnail" alt="{{ $berita->judul }}" style="max-width: 200px;">
                        </div>
                    @endif
                    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                    <small class="text-muted">Ukuran maksimal: 2MB (Biarkan kosong jika tidak ingin mengganti)</small>
                    @error('gambar') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="dipublikasikan" class="form-check-input" 
                           value="1" {{ old('dipublikasikan', $berita->dipublikasikan) ? 'checked' : '' }}>
                    <label class="form-check-label">Publikasikan berita ini</label>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">✅ Simpan Perubahan</button>
                    <a href="{{ route('berita-update.show', $berita->id) }}" class="btn btn-outline-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
