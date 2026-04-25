@extends('layouts.admin')

@section('title', 'Dashboard Komunitas KBGG C\'19')

@section('content')
    <style>
        :root {
            --kbgg-gold: #d4af37;
            --kbgg-gold-soft: #f5e6b3;
            --kbgg-dark: #111217;
            --kbgg-dark-2: #1f2129;
        }
        .kbgg-box {
            background: linear-gradient(135deg, var(--kbgg-dark) 0%, var(--kbgg-dark-2) 100%) !important;
            color: #f7d979 !important;
            border: 1px solid rgba(212, 175, 55, 0.45);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
        }
        .kbgg-box .icon {
            color: rgba(212, 175, 55, 0.25) !important;
        }
        .kbgg-box .inner h3 {
            color: #ffd86b;
            font-weight: 700;
        }
        .kbgg-box .inner p {
            color: #f5e6b3;
        }
        .card {
            border: 1px solid rgba(212, 175, 55, 0.35);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.12);
        }
        .card-header {
            background: linear-gradient(135deg, var(--kbgg-dark) 0%, var(--kbgg-dark-2) 100%);
            color: var(--kbgg-gold);
            border-bottom: 1px solid rgba(212, 175, 55, 0.35);
        }
        .card-header .card-title,
        .card-header .badge {
            color: var(--kbgg-gold-soft);
        }
        .kbgg-btn {
            background: linear-gradient(135deg, #9b7b23, var(--kbgg-gold));
            color: #111 !important;
            border: none;
            font-weight: 700;
        }
        .kbgg-btn:hover {
            background: linear-gradient(135deg, var(--kbgg-gold), #e5c868);
            color: #111 !important;
        }
        .badge-kbgg {
            background: #2a2d35;
            color: var(--kbgg-gold-soft);
            border: 1px solid rgba(212, 175, 55, 0.35);
        }
    </style>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body d-flex flex-wrap align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1">Dashboard Komunitas KBGG C'19</h4>
                        <p class="text-muted mb-0">Kelola anggota, kehadiran, dan transaksi kas dalam satu halaman.</p>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <a href="{{ route('dashboard.export.pdf', request()->query()) }}" class="btn kbgg-btn btn-sm">
                            <i class="fas fa-file-pdf mr-1"></i> Export PDF
                        </a>
                        <a href="{{ route('dashboard.export.excel', request()->query()) }}" class="btn kbgg-btn btn-sm">
                            <i class="fas fa-file-excel mr-1"></i> Export Excel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box kbgg-box">
                <div class="inner">
                    <h3>{{ $totalAnggota }}</h3>
                    <p>Nama Anggota</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box kbgg-box">
                <div class="inner">
                    <h3>{{ $hadirHariIni }}</h3>
                    <p>Hadir Hari Ini</p>
                </div>
                <div class="icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box kbgg-box">
                <div class="inner">
                    <h3>{{ $tidakHadirHariIni }}</h3>
                    <p>Tidak Hadir Hari Ini</p>
                </div>
                <div class="icon"><i class="fas fa-user-times"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box kbgg-box">
                <div class="inner">
                    <h3>Rp {{ number_format($saldoKas, 0, ',', '.') }}</h3>
                    <p>Saldo Kas</p>
                </div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
            </div>
        </div>
    </div>

    <div class="row" id="kehadiran">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Tambah Anggota</h3></div>
                <form method="POST" action="{{ route('anggota.store') }}">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" required>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn kbgg-btn" type="submit">Simpan Anggota</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Input Kehadiran</h3></div>
                <form method="POST" action="{{ route('kehadiran.store') }}">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>Anggota</label>
                            <select name="anggota_id" class="form-control" required>
                                <option value="">Pilih anggota</option>
                                @foreach($anggotas as $anggota)
                                    <option value="{{ $anggota->id }}">{{ $anggota->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Status Kehadiran</label>
                            <select name="status" class="form-control" required>
                                <option value="hadir">A. Hadir</option>
                                <option value="tidak_hadir">B. Tidak Hadir</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <input type="text" name="catatan" class="form-control" placeholder="Opsional">
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn kbgg-btn" type="submit">Simpan Kehadiran</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Transaksi Uang Kas</h3></div>
                <form method="POST" action="{{ route('kas.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis</label>
                            <select name="jenis" class="form-control" required>
                                <option value="masuk">Kas Masuk</option>
                                <option value="keluar">Kas Keluar</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nominal</label>
                            <input type="number" min="0" name="nominal" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Anggota (opsional)</label>
                            <select name="anggota_id" class="form-control">
                                <option value="">Tanpa anggota</option>
                                @foreach($anggotas as $anggota)
                                    <option value="{{ $anggota->id }}">{{ $anggota->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Iuran Mingguan">
                        </div>
                        <div class="form-group">
                            <label>Bukti Transaksi (jpg/png/pdf)</label>
                            <input type="file" name="bukti_transaksi" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn kbgg-btn" type="submit">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row" id="kas">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Daftar Nama Anggota</h3></div>
                <div class="card-body table-responsive p-0" style="max-height: 420px;">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($anggotas as $anggota)
                                <tr>
                                    <td>{{ $anggota->nama }}</td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('anggota.edit', $anggota->id) }}" class="btn btn-xs btn-warning">Edit</a>
                                        <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger" onclick="return confirm('Hapus anggota ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center">Belum ada data anggota.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Kehadiran</h3>
                </div>
                <div class="card-body border-bottom">
                    <form method="GET" action="{{ route('dashboard.index') }}" class="row">
                        <div class="col-6">
                            <label class="small mb-1">Dari</label>
                            <input type="date" name="kehadiran_dari" class="form-control form-control-sm" value="{{ $kehadiranDari }}">
                        </div>
                        <div class="col-6">
                            <label class="small mb-1">Sampai</label>
                            <input type="date" name="kehadiran_sampai" class="form-control form-control-sm" value="{{ $kehadiranSampai }}">
                        </div>
                        <input type="hidden" name="kas_dari" value="{{ $kasDari }}">
                        <input type="hidden" name="kas_sampai" value="{{ $kasSampai }}">
                        <div class="col-12 mt-2">
                            <button class="btn btn-sm kbgg-btn" type="submit">Filter</button>
                            <a href="{{ route('dashboard.index') }}" class="btn btn-sm btn-default">Reset</a>
                        </div>
                    </form>
                </div>
                <div class="card-body table-responsive p-0" style="max-height: 420px;">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Anggota</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kehadiran as $item)
                                <tr>
                                    <td>
                                        <div>{{ $item->anggota->nama ?? '-' }}</div>
                                        <small class="text-muted">{{ $item->tanggal->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('kehadiran.update', $item->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <select class="form-control form-control-sm" name="status" onchange="this.form.submit()">
                                                <option value="hadir" @selected($item->status === 'hadir')>Hadir</option>
                                                <option value="tidak_hadir" @selected($item->status === 'tidak_hadir')>Tidak Hadir</option>
                                            </select>
                                            <input type="hidden" name="catatan" value="{{ $item->catatan }}">
                                        </form>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('kehadiran.destroy', $item->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-xs btn-danger" onclick="return confirm('Hapus data kehadiran?')" type="submit">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center">Belum ada data kehadiran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Transaksi Kas</h3>
                    <div class="card-tools">
                        <span class="badge badge-kbgg">Masuk: Rp {{ number_format($totalMasuk, 0, ',', '.') }}</span>
                        <span class="badge badge-kbgg">Keluar: Rp {{ number_format($totalKeluar, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="card-body border-bottom">
                    <form method="GET" action="{{ route('dashboard.index') }}" class="row">
                        <div class="col-6">
                            <label class="small mb-1">Dari</label>
                            <input type="date" name="kas_dari" class="form-control form-control-sm" value="{{ $kasDari }}">
                        </div>
                        <div class="col-6">
                            <label class="small mb-1">Sampai</label>
                            <input type="date" name="kas_sampai" class="form-control form-control-sm" value="{{ $kasSampai }}">
                        </div>
                        <input type="hidden" name="kehadiran_dari" value="{{ $kehadiranDari }}">
                        <input type="hidden" name="kehadiran_sampai" value="{{ $kehadiranSampai }}">
                        <div class="col-12 mt-2">
                            <button class="btn btn-sm kbgg-btn" type="submit">Filter</button>
                            <a href="{{ route('dashboard.index') }}" class="btn btn-sm btn-default">Reset</a>
                        </div>
                    </form>
                </div>
                <div class="card-body table-responsive p-0" style="max-height: 420px;">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Bukti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kasTransaksi as $item)
                                <tr>
                                    <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('kas.update', $item->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <select name="jenis" class="form-control form-control-sm mb-1">
                                                <option value="masuk" @selected($item->jenis === 'masuk')>Masuk</option>
                                                <option value="keluar" @selected($item->jenis === 'keluar')>Keluar</option>
                                            </select>
                                    </td>
                                    <td>
                                            <input type="number" min="0" name="nominal" value="{{ (int) $item->nominal }}" class="form-control form-control-sm">
                                            <input type="hidden" name="keterangan" value="{{ $item->keterangan }}">
                                    </td>
                                    <td>
                                        @if($item->bukti_transaksi)
                                            @php
                                                $ext = strtolower(pathinfo($item->bukti_transaksi, PATHINFO_EXTENSION));
                                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                            @endphp
                                            @if($isImage)
                                                <a href="{{ asset('storage/' . $item->bukti_transaksi) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $item->bukti_transaksi) }}" alt="Bukti" style="width:40px;height:40px;object-fit:cover;border-radius:6px;">
                                                </a>
                                            @endif
                                            <div class="mt-1">
                                                <a href="{{ asset('storage/' . $item->bukti_transaksi) }}" target="_blank" class="btn btn-xs btn-secondary mr-1">Lihat</a>
                                                <a href="{{ asset('storage/' . $item->bukti_transaksi) }}" download class="btn btn-xs btn-primary">Download</a>
                                            </div>
                                        @endif
                                        <input type="file" name="bukti_transaksi" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf">
                                    </td>
                                    <td class="text-nowrap">
                                            <button type="submit" class="btn btn-xs btn-warning">Edit</button>
                                        </form>
                                        <form method="POST" action="{{ route('kas.destroy', $item->id) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger" onclick="return confirm('Hapus transaksi kas?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">Belum ada transaksi kas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
