<?php

namespace Database\Seeders;

use App\Models\SalesMarketing;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SalesMarketingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = [
            // Sales Campaigns
            [
                'nama' => 'Kampanye Sales Q1 2026',
                'tipe' => 'sales',
                'pelanggan' => 'PT Maju Jaya Indonesia',
                'kampanye' => 'Direct Sales',
                'target' => '100 unit terjual',
                'budget' => 50000000,
                'hasil' => 75000000,
                'status' => 'selesai',
                'catatan' => 'Kampanye Q1 berhasil melampaui target sebesar 50%',
            ],
            [
                'nama' => 'Sales Outbound April',
                'tipe' => 'sales',
                'pelanggan' => 'Bengkel Ramayana',
                'kampanye' => 'Cold Calling',
                'target' => '50 leads',
                'budget' => 30000000,
                'hasil' => 25000000,
                'status' => 'active',
                'catatan' => 'Campaign masih berjalan, target mencapai 75%',
            ],
            [
                'nama' => 'Sales Executive Regional',
                'tipe' => 'sales',
                'pelanggan' => 'Multi Klien',
                'kampanye' => 'Regional Coverage',
                'target' => '200 klien baru',
                'budget' => 100000000,
                'hasil' => 45000000,
                'status' => 'active',
                'catatan' => 'Masih dalam fase awal, sudah 5 klien baru didapat',
            ],
            // Marketing Campaigns
            [
                'nama' => 'Marketing Digital Media Sosial',
                'tipe' => 'marketing',
                'pelanggan' => 'Brand Awareness',
                'kampanye' => 'Instagram & TikTok Ads',
                'target' => '500K impressions',
                'budget' => 25000000,
                'hasil' => 18000000,
                'status' => 'active',
                'catatan' => 'Campaign Instagram & TikTok sedang berjalan dengan engagement rate 8%',
            ],
            [
                'nama' => 'Email Marketing Campaign',
                'tipe' => 'marketing',
                'pelanggan' => 'Database Existing',
                'kampanye' => 'Newsletter Promo',
                'target' => '10% click-through rate',
                'budget' => 15000000,
                'hasil' => 12000000,
                'status' => 'selesai',
                'catatan' => 'Email marketing berhasil dengan CTR 12%, melampaui target',
            ],
            [
                'nama' => 'Content Marketing Blog',
                'tipe' => 'marketing',
                'pelanggan' => 'SEO & Organic Traffic',
                'kampanye' => 'Blog Posts & Articles',
                'target' => '100K monthly visitors',
                'budget' => 20000000,
                'hasil' => 15000000,
                'status' => 'active',
                'catatan' => 'Publikasi 20 artikel per bulan, traffic terus meningkat',
            ],
            [
                'nama' => 'Event Marketing - Pameran Otomotif',
                'tipe' => 'marketing',
                'pelanggan' => 'Brand Activation',
                'kampanye' => 'Pameran IIMS 2026',
                'target' => '5000 pengunjung booth',
                'budget' => 75000000,
                'hasil' => 0,
                'status' => 'pending',
                'catatan' => 'Event akan dilaksanakan bulan Juni 2026',
            ],
            [
                'nama' => 'PR & Media Relations',
                'tipe' => 'marketing',
                'pelanggan' => 'Media Coverage',
                'kampanye' => 'Press Release & Interviews',
                'target' => '20 media publications',
                'budget' => 40000000,
                'hasil' => 28000000,
                'status' => 'active',
                'catatan' => 'Sudah mendapat liputan dari 14 media partner',
            ],
            [
                'nama' => 'Influencer Marketing',
                'tipe' => 'marketing',
                'pelanggan' => 'Social Media Influencers',
                'kampanye' => 'Kolaborasi dengan 10 Influencers',
                'target' => '100K reach per influencer',
                'budget' => 60000000,
                'hasil' => 35000000,
                'status' => 'inactive',
                'catatan' => 'Campaign dihentikan sementara, akan dijalankan kembali bulan depan',
            ],
        ];

        foreach ($datas as $data) {
            SalesMarketing::create($data);
        }
    }
}
