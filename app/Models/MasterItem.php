<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterItem extends Model
{
    use HasFactory;

    protected $table = 'master_items';
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'merk_ukuran',
        'satuan',
        'keterangan',
    ];
}
