<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AnggotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = [
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'no_hp' => '08123456789',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta',
                'tanggal_lahir' => '1990-05-15',
            ],
            [
                'nama' => 'Siti Nurhaliza',
                'email' => 'siti@example.com',
                'no_hp' => '08234567890',
                'alamat' => 'Jl. Gatot Subroto No. 456, Bandung',
                'tanggal_lahir' => '1992-03-22',
            ],
            [
                'nama' => 'Ahmad Wijaya',
                'email' => 'ahmad@example.com',
                'no_hp' => '08345678901',
                'alamat' => 'Jl. Ahmad Yani No. 789, Surabaya',
                'tanggal_lahir' => '1988-07-10',
            ],
            [
                'nama' => 'Rina Kusuma',
                'email' => 'rina@example.com',
                'no_hp' => '08456789012',
                'alamat' => 'Jl. Sudirman No. 321, Medan',
                'tanggal_lahir' => '1991-11-28',
            ],
            [
                'nama' => 'Doni Hartawan',
                'email' => 'doni@example.com',
                'no_hp' => '08567890123',
                'alamat' => 'Jl. Jend. Sudirman No. 654, Makassar',
                'tanggal_lahir' => '1989-09-14',
            ],
        ];

        foreach ($datas as $data) {
            Anggota::create($data);
        }
    }
}

