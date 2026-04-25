<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForumDiskusi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'forum_diskusi';
    protected $guarded = ['id'];
    protected $fillable = [
        'anggota_id',
        'judul',
        'konten',
        'kategori',
        'views',
        'likes',
    ];

    // Relasi dengan Anggota
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    // Relasi dengan Komentar Forum
    public function komentarForum()
    {
        return $this->hasMany(KomentarForum::class);
    }

    // Get jumlah komentar
    public function totalKomentar()
    {
        return $this->komentarForum()->count();
    }
}
