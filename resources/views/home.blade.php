@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4">�️ Komunitas Driver Gojek</h1>
        <p class="lead">Platform manajemen dan dukungan komunitas driver Gojek</p>
        <div class="mt-4">
            <a href="{{ route('forum-diskusi.index') }}" class="btn btn-light btn-lg me-2">Diskusi</a>
            <a href="{{ route('berita-update.index') }}" class="btn btn-outline-light btn-lg">Berita</a>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container py-5">
    <h2 class="text-center mb-5">Fitur Utama</h2>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <h4>👥 Kelola Driver</h4>
                    <p class="card-text">Catat data dan status driver komunitas dengan mudah</p>
                    <a href="{{ route('anggota.index') }}" class="btn btn-sm btn-primary">Kelola Driver</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <h4>📋 Laporan Driver</h4>
                    <p class="card-text">Pantau dan catat kendala atau insiden driver secara real-time</p>
                    <a href="{{ route('laporan-driver.index') }}" class="btn btn-sm btn-danger">Lihat Laporan</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <h4>⏰ Jadwal Shift</h4>
                    <p class="card-text">Atur dan pantau jadwal shift dan tugas driver</p>
                    <a href="{{ route('jadwal-shift.index') }}" class="btn btn-sm btn-success">Lihat Jadwal</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <h4>💬 Forum Diskusi</h4>
                    <p class="card-text">Tempat berbagi informasi dan pengalaman driver Gojek</p>
                    <a href="{{ route('forum-diskusi.index') }}" class="btn btn-sm btn-info">Buka Forum</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <h4>📰 Berita & Update</h4>
                    <p class="card-text">Dapatkan informasi terbaru seputar driver dan layanan Gojek</p>
                    <a href="{{ route('berita-update.index') }}" class="btn btn-sm btn-secondary">Baca Berita</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <h4>📊 Dashboard</h4>
                    <p class="card-text">Lihat statistik dan kinerja komunitas driver</p>
                    <a href="{{ route('dashboard.index') }}" class="btn btn-sm btn-warning">Buka Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Section -->
<div class="bg-light py-5">
    <div class="container text-center">
        <h2 class="mb-5">Statistik Komunitas</h2>
        <div class="row">
            <div class="col-md-3">
                <div class="p-4">
                    <h4 class="display-6 text-primary">{{ \App\Models\Anggota::count() }}</h4>
                    <p class="text-muted">Total Anggota</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <h4 class="display-6 text-danger">{{ \App\Models\LaporanDriver::count() }}</h4>
                    <p class="text-muted">Laporan Insiden</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <h4 class="display-6 text-success">{{ \App\Models\Anggota::where('status_vaksin', '!=', 'belum')->count() }}</h4>
                    <p class="text-muted">Driver Terverifikasi</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4">
                    <h4 class="display-6 text-info">{{ \App\Models\BeritaUpdate::published()->count() }}</h4>
                    <p class="text-muted">Total Berita</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-primary text-white py-5">
    <div class="container text-center">
        <h2 class="mb-3">Bergabunglah dengan Komunitas Kami</h2>
        <p class="lead mb-4">Bersama kita lebih kuat mendukung driver Gojek dan meningkatkan layanan bersama</p>
        <a href="{{ route('dashboard.index') }}" class="btn btn-light btn-lg me-2">Ke Dashboard</a>
        <a href="{{ route('forum-diskusi.index') }}" class="btn btn-outline-light btn-lg">Diskusi</a>
    </div>
</div>

@endsection
