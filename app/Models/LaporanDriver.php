<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaporanDriver extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'laporan_kasus';
    protected $guarded = ['id'];
    protected $fillable = [
        'anggota_id',
        'tanggal_laporan',
        'tipe_kasus',
        'gejala',
        'lokasi_tes',
        'tanggal_tes',
        'tanggal_sembuh',
        'catatan',
    ];

    protected $casts = [
        'tanggal_laporan' => 'date',
        'tanggal_tes' => 'date',
        'tanggal_sembuh' => 'date',
    ];

    // Relasi dengan Anggota
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}
