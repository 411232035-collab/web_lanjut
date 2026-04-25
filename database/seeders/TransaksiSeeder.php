<?php

namespace Database\Seeders;

use App\Models\Transaksi;
use App\Models\Anggota;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $anggota = Anggota::all();

        $datas = [
            // Penjualan
            [
                'kode_transaksi' => 'TRX-20260401001',
                'jenis' => 'penjualan',
                'tanggal' => Carbon::now()->subDays(10),
                'pelanggan' => 'PT Maju Jaya Indonesia',
                'anggota_id' => $anggota->first()?->id,
                'total' => 5000000,
                'status' => 'selesai',
                'keterangan' => 'Penjualan sepeda motor ke PT Maju Jaya',
            ],
            [
                'kode_transaksi' => 'TRX-20260402001',
                'jenis' => 'penjualan',
                'tanggal' => Carbon::now()->subDays(8),
                'pelanggan' => 'Toko Elektronik Sentosa',
                'anggota_id' => $anggota->first()?->id,
                'total' => 3500000,
                'status' => 'selesai',
                'keterangan' => 'Penjualan aksesori motor',
            ],
            [
                'kode_transaksi' => 'TRX-20260403001',
                'jenis' => 'penjualan',
                'tanggal' => Carbon::now()->subDays(5),
                'pelanggan' => 'Bengkel Ramayana',
                'anggota_id' => $anggota->last()?->id,
                'total' => 2000000,
                'status' => 'pending',
                'keterangan' => 'Penjualan suku cadang motor',
            ],
            // Pembelian
            [
                'kode_transaksi' => 'TRX-20260404001',
                'jenis' => 'pembelian',
                'tanggal' => Carbon::now()->subDays(7),
                'pelanggan' => 'Supplier Barang Elektronik',
                'anggota_id' => $anggota->first()?->id,
                'total' => 7500000,
                'status' => 'selesai',
                'keterangan' => 'Pembelian stok elektronik bulanan',
            ],
            [
                'kode_transaksi' => 'TRX-20260405001',
                'jenis' => 'pembelian',
                'tanggal' => Carbon::now()->subDays(3),
                'pelanggan' => 'Distributor Resmi Yamaha',
                'anggota_id' => $anggota->skip(1)->first()?->id,
                'total' => 4200000,
                'status' => 'selesai',
                'keterangan' => 'Pembelian suku cadang original',
            ],
            // Pembayaran
            [
                'kode_transaksi' => 'TRX-20260406001',
                'jenis' => 'pembayaran',
                'tanggal' => Carbon::now()->subDays(2),
                'pelanggan' => 'PT Maju Jaya Indonesia',
                'anggota_id' => $anggota->first()?->id,
                'total' => 5000000,
                'status' => 'selesai',
                'keterangan' => 'Pembayaran transaksi TRX-20260401001',
            ],
            // Retur
            [
                'kode_transaksi' => 'TRX-20260407001',
                'jenis' => 'retur',
                'tanggal' => Carbon::now()->subDay(),
                'pelanggan' => 'Toko Elektronik Sentosa',
                'anggota_id' => $anggota->first()?->id,
                'total' => 500000,
                'status' => 'selesai',
                'keterangan' => 'Retur barang cacat',
            ],
            // Transaksi hari ini
            [
                'kode_transaksi' => 'TRX-20260425001',
                'jenis' => 'penjualan',
                'tanggal' => Carbon::now(),
                'pelanggan' => 'Customer Baru XYZ',
                'anggota_id' => $anggota->random()?->id,
                'total' => 1500000,
                'status' => 'draft',
                'keterangan' => 'Penjualan hari ini - belum diverifikasi',
            ],
            [
                'kode_transaksi' => 'TRX-20260425002',
                'jenis' => 'pembayaran',
                'tanggal' => Carbon::now(),
                'pelanggan' => 'Bengkel Ramayana',
                'anggota_id' => $anggota->random()?->id,
                'total' => 2000000,
                'status' => 'pending',
                'keterangan' => 'Pembayaran pending - menunggu verifikasi',
            ],
        ];

        foreach ($datas as $data) {
            Transaksi::create($data);
        }
    }
}
