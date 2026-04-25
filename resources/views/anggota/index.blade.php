@extends('layouts.admin')

@section('title', 'Data Anggota')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>Daftar Anggota KBGG C'19</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
            <a href="{{ route('anggota.export.pdf') }}" class="btn btn-danger">📄 Export PDF</a>
            <a href="{{ route('anggota.export.xlsx') }}" class="btn btn-success">📊 Export Excel</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Bukti Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggota as $item)
                    <tr>
                        <td>{{ ($anggota->currentPage() - 1) * $anggota->perPage() + $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td>{{ $item->bukti_pembayaran ? $item->bukti_pembayaran : '-' }}</td>
                        <td>
                            <a href="{{ route('anggota.show', $item->id) }}" class="btn btn-sm btn-info">👁️ Lihat</a>
                            <a href="{{ route('anggota.edit', $item->id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>
                            <form action="{{ route('anggota.destroy', $item->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada anggota</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <nav class="mt-4">
        {{ $anggota->links() }}
    </nav>
</div>
@endsection
