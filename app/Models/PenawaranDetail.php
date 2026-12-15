<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenawaranDetail extends Model
{
    use HasFactory;

    protected $table = 'detail_penawaran';
    protected $fillable = [
        'penawaran_id',
        'detail_sppb_id',
        'nama_supplier',
        'nama_barang',
        'merk_ukuran',
        'jumlah',
        'satuan',
        'harga_satuan',
        'total_harga',
        'keterangan',
    ];

    public function penawaran()
    {
        return $this->belongsTo(Penawaran::class, 'penawaran_id');
    }

    public function detailSppb()
    {
        return $this->belongsTo(DetailSppb::class, 'detail_sppb_id');
    }
}
