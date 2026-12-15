<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryDetail extends Model
{
    use HasFactory;

    protected $table = 'delivery_details';

    protected $fillable = [
        'delivery_id',
        'sppb_id',
        'detail_sppb_id',
        'nama_barang',
        'merk_ukuran',
        'jumlah_kirim',
        'satuan',
        'keterangan',
    ];

    public function delivery()
    {
        return $this->belongsTo(Delivery::class, 'delivery_id');
    }

    public function sppb()
    {
        return $this->belongsTo(Sppb::class, 'sppb_id');
    }

    public function detailSppb()
    {
        return $this->belongsTo(DetailSppb::class, 'detail_sppb_id');
    }
}
