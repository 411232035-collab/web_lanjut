@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-3">
        <div class="col-md-8">
            @if($berita->gambar)
                <img src="{{ asset('storage/' . $berita->gambar) }}" class="img-fluid mb-4 rounded" alt="{{ $berita->judul }}">
            @endif
            <h1>{{ $berita->judul }}</h1>
            <p class="text-muted">
                <small>
                    Oleh <strong>{{ $berita->penulis ?? 'Admin' }}</strong> •
                    {{ $berita->tanggal_publikasi?->format('d M Y') }} •
                    <span class="badge bg-secondary">{{ ucfirst($berita->kategori) }}</span> •
                    👁️ {{ $berita->views }} views
                </small>
            </p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('berita-update.edit', $berita->id) }}" class="btn btn-warning">✏️ Edit</a>
            <form action="{{ route('berita-update.destroy', $berita->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin?')">🗑️ Hapus</button>
            </form>
            <a href="{{ route('berita-update.index') }}" class="btn btn-secondary">⬅️ Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    {!! nl2br(e($berita->konten)) !!}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Informasi Berita</h5>
                </div>
                <div class="card-body">
                    <p><strong>Kategori:</strong> {{ ucfirst($berita->kategori) }}</p>
                    <p><strong>Penulis:</strong> {{ $berita->penulis ?? '-' }}</p>
                    <p><strong>Tanggal:</strong> {{ $berita->tanggal_publikasi?->format('d M Y H:i') ?? '-' }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $berita->dipublikasikan ? 'success' : 'warning' }}">
                            {{ $berita->dipublikasikan ? 'Dipublikasikan' : 'Draft' }}
                        </span>
                    </p>
                    <p><strong>Views:</strong> {{ $berita->views }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
