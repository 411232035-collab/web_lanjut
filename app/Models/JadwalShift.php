<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JadwalShift extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jadwal_vaksinasi';
    protected $guarded = ['id'];
    protected $fillable = [
        'anggota_id',
        'dosis',
        'tanggal_jadwal',
        'lokasi_vaksin',
        'jenis_vaksin',
        'status',
        'tanggal_selesai',
        'petugas_vaksin',
        'catatan',
    ];

    protected $casts = [
        'tanggal_jadwal' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // Relasi dengan Anggota
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}
