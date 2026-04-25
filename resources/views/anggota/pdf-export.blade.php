@extends('layouts.app')

@section('content')
<div class="container-fluid mt-5">
    <div style="margin-bottom: 40px;">
        <h1 class="mb-4">📋 Daftar Anggota Komunitas Driver Gojek</h1>
        <p style="color: #666;">Laporan dibuat pada: {{ date('d F Y H:i:s') }}</p>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
        <thead>
            <tr style="background-color: #FFD700; color: #333; font-weight: bold;">
                <th style="border: 1px solid #333; padding: 10px;">No</th>
                <th style="border: 1px solid #333; padding: 10px;">Nama</th>
                <th style="border: 1px solid #333; padding: 10px;">Email</th>
                <th style="border: 1px solid #333; padding: 10px;">No. HP</th>
                <th style="border: 1px solid #333; padding: 10px;">Alamat</th>
                <th style="border: 1px solid #333; padding: 10px;">Tanggal Lahir</th>
                <th style="border: 1px solid #333; padding: 10px;">Status Vaksin</th>
                <th style="border: 1px solid #333; padding: 10px;">Status Kesehatan</th>
                <th style="border: 1px solid #333; padding: 10px;">Bukti Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($anggota as $key => $item)
                <tr style="background-color: {{ $loop->even ? '#ffffff' : '#f9f9f9' }};">
                    <td style="border: 1px solid #ddd; padding: 10px;">{{ $key + 1 }}</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">{{ $item->nama }}</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">{{ $item->email }}</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">{{ $item->no_hp }}</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">{{ $item->alamat }}</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">{{ $item->tanggal_lahir->format('d-m-Y') }}</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">{{ ucfirst($item->status_vaksin) }}</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">{{ ucfirst($item->status_kesehatan) }}</td>
                    <td style="border: 1px solid #ddd; padding: 10px;">{{ $item->bukti_pembayaran ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="border: 1px solid #ddd; padding: 20px; text-align: center; color: #999;">Belum ada anggota</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd;">
        <p style="color: #666; font-size: 12px;">
            Total Anggota: <strong>{{ $anggota->count() }}</strong> | 
            Tanggal Cetak: {{ date('d M Y H:i') }}
        </p>
    </div>
</div>
@endsection
