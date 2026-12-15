<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sppb extends Model
{
    use HasFactory;

    protected $table = 'sppb';
    protected $hidden = [
        'dokumen_fisik_data',
    ];
    protected $fillable = [
        'no_sppb',
        'customer',
        'tgl_sppb',
        'departement',
        'dokumen_fisik_nama',
        'dokumen_fisik_mime',
        'dokumen_fisik_data',
        'is_locked',
        'status',
    ];

    protected $casts = [
        'tgl_sppb' => 'date',
        'is_locked' => 'boolean',
    ];

    public function getKeteranganAttribute()
    {
        return $this->details->pluck('keterangan')->filter()->implode(', ');
    }

    public function details()
    {
        return $this->hasMany(DetailSppb::class, 'sppb_id')->orderBy('no_urut', 'asc');
    }
}
