<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailSppb extends Model
{
    use HasFactory;

    protected $table = 'detail_sppb';
    protected $fillable = [
        'sppb_id',
        'no_urut',
        'kode_barang',
        'nama_barang',
        'merk_ukuran',
        'jumlah',
        'satuan',
        'keterangan',
    ];

    public function sppb()
    {
        return $this->belongsTo(Sppb::class, 'sppb_id');
    }

    public function penawaranDetails()
    {
        return $this->hasMany(PenawaranDetail::class, 'detail_sppb_id');
    }

    public function deliveryDetails()
    {
        return $this->hasMany(DeliveryDetail::class, 'detail_sppb_id');
    }
}
