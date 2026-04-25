<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesMarketing extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sales_marketings';
    protected $guarded = ['id'];

    protected $fillable = [
        'nama',
        'tipe',
        'pelanggan',
        'kampanye',
        'target',
        'budget',
        'hasil',
        'status',
        'catatan',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'hasil' => 'decimal:2',
    ];

    public function scopeByTipe($query, $tipe)
    {
        return $query->where('tipe', $tipe);
    }
}
