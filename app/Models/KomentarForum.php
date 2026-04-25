<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KomentarForum extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'komentar_forum';
    protected $guarded = ['id'];
    protected $fillable = [
        'forum_diskusi_id',
        'anggota_id',
        'konten',
        'likes',
    ];

    // Relasi dengan Forum Diskusi
    public function forumDiskusi()
    {
        return $this->belongsTo(ForumDiskusi::class);
    }

    // Relasi dengan Anggota
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}
