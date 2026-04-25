<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kehadiran dan Kas</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h2, h3 { margin: 0 0 10px 0; }
        .meta { margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #bbb; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Laporan Komunitas KBGG C'19</h2>
    <div class="meta">
        <div>Tanggal cetak: {{ now()->format('d-m-Y H:i') }}</div>
        <div>Filter Kehadiran: {{ $filters['kehadiran_dari'] ?? '-' }} s/d {{ $filters['kehadiran_sampai'] ?? '-' }}</div>
        <div>Filter Kas: {{ $filters['kas_dari'] ?? '-' }} s/d {{ $filters['kas_sampai'] ?? '-' }}</div>
    </div>

    <h3>Daftar Kehadiran</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Anggota</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kehadiran as $item)
                <tr>
                    <td>{{ optional($item->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ optional($item->anggota)->nama ?? '-' }}</td>
                    <td>{{ $item->status === 'hadir' ? 'Hadir' : 'Tidak Hadir' }}</td>
                    <td>{{ $item->catatan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Tidak ada data kehadiran.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Transaksi Uang Kas</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Nama Anggota</th>
                <th>Nominal</th>
                <th>Keterangan</th>
                <th>Download Bukti</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kasTransaksi as $item)
                <tr>
                    <td>{{ optional($item->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($item->jenis) }}</td>
                    <td>{{ optional($item->anggota)->nama ?? '-' }}</td>
                    <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>
                        @if($item->bukti_transaksi)
                            {{ asset('storage/' . $item->bukti_transaksi) }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada data transaksi kas.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p><strong>Total Kas Masuk:</strong> Rp {{ number_format($totalMasukExport, 0, ',', '.') }}</p>
    <p><strong>Total Kas Keluar:</strong> Rp {{ number_format($totalKeluarExport, 0, ',', '.') }}</p>
    <p><strong>Saldo Kas:</strong> Rp {{ number_format($totalMasukExport - $totalKeluarExport, 0, ',', '.') }}</p>
</body>
</html>
