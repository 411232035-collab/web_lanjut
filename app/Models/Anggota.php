<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\LaporanDriver;
use App\Models\JadwalShift;

class Anggota extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'anggota';
    protected $guarded = ['id'];
    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'alamat',
        'tanggal_lahir',
        'status_vaksin',
        'status_kesehatan',
        'bukti_pembayaran',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'terdaftar_pada' => 'datetime',
    ];

    // Relasi dengan Laporan Driver
    public function laporanDriver()
    {
        return $this->hasMany(LaporanDriver::class);
    }

    // Relasi dengan Jadwal Shift
    public function jadwalShift()
    {
        return $this->hasMany(JadwalShift::class);
    }

    // Relasi dengan Forum Diskusi
    public function forumDiskusi()
    {
        return $this->hasMany(ForumDiskusi::class);
    }

    // Relasi dengan Komentar Forum
    public function komentarForum()
    {
        return $this->hasMany(KomentarForum::class);
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class);
    }

    public function kasTransaksi()
    {
        return $this->hasMany(KasTransaksi::class);
    }
}
