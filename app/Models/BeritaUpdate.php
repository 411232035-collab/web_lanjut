<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BeritaUpdate extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'berita_update';
    protected $guarded = ['id'];
    protected $fillable = [
        'judul',
        'konten',
        'penulis',
        'kategori',
        'gambar',
        'views',
        'dipublikasikan',
        'tanggal_publikasi',
    ];

    protected $casts = [
        'dipublikasikan' => 'boolean',
        'tanggal_publikasi' => 'datetime',
    ];

    // Scope untuk berita yang dipublikasikan
    public function scopePublished($query)
    {
        return $query->where('dipublikasikan', true);
    }

    // Scope berdasarkan kategori
    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }
}
