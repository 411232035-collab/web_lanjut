@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-3">
        <div class="col-md-8">
            <h2>{{ $forum->judul }}</h2>
            <p class="text-muted">
                Oleh <strong>{{ $forum->anggota->nama }}</strong> • 
                {{ $forum->created_at->format('d M Y H:i') }} • 
                Kategori: <span class="badge bg-info">{{ $forum->kategori }}</span>
            </p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('forum-diskusi.index') }}" class="btn btn-secondary">⬅️ Kembali</a>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    {{ $forum->konten }}
                </div>
                <div class="card-footer bg-light d-flex justify-content-between">
                    <span>👁️ {{ $forum->views }} views • 💬 {{ $forum->komentarForum->count() }} komentar</span>
                    <span>❤️ {{ $forum->likes }} likes</span>
                </div>
            </div>

            <!-- Komentar -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">💬 Komentar ({{ $forum->komentarForum->count() }})</h5>
                </div>

                <div class="card-body border-bottom">
                    <h6>Tambah Komentar</h6>
                    <form action="{{ route('forum-diskusi.add-comment', $forum->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="anggota_id" value="1">
                        <textarea name="konten" class="form-control mb-2" rows="3" placeholder="Tulis komentar Anda..." required></textarea>
                        <button type="submit" class="btn btn-sm btn-primary">Post Komentar</button>
                    </form>
                </div>

                <div class="card-body">
                    @forelse($forum->komentarForum as $komentar)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong>{{ $komentar->anggota->nama }}</strong>
                                    <small class="text-muted">{{ $komentar->created_at->format('d M Y H:i') }}</small>
                                </div>
                                <span class="badge bg-light text-dark">❤️ {{ $komentar->likes }}</span>
                            </div>
                            <p class="mt-2">{{ $komentar->konten }}</p>
                            <form action="{{ route('komentar.like', $komentar->id) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-link">👍 Suka</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada komentar. Jadilah yang pertama!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Tentang Penulis</h5>
                </div>
                <div class="card-body text-center">
                    <h6>{{ $forum->anggota->nama }}</h6>
                    <p class="text-muted">{{ $forum->anggota->email }}</p>
                    <p class="text-muted">{{ $forum->anggota->no_hp }}</p>
                    <a href="{{ route('anggota.show', $forum->anggota->id) }}" class="btn btn-sm btn-primary">Lihat Profil</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
