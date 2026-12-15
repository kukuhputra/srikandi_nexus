<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penawaran extends Model
{
    use HasFactory;

    protected $table = 'penawaran';
    protected $fillable = [
        'sppb_id',
        'tanggal_penawaran',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_penawaran' => 'date',
    ];

    public function sppb()
    {
        return $this->belongsTo(Sppb::class, 'sppb_id');
    }

    public function details()
    {
        return $this->hasMany(PenawaranDetail::class, 'penawaran_id');
    }
}
