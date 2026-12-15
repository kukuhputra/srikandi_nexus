<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    protected $table = 'deliveries';

    protected $fillable = [
        'no_delivery',
        'tanggal_kirim',
        'customer',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'tanggal_kirim' => 'date',
    ];

    public function details()
    {
        return $this->hasMany(DeliveryDetail::class, 'delivery_id');
    }

    public function sppbs()
    {
        return $this->belongsToMany(Sppb::class, 'delivery_details', 'delivery_id', 'sppb_id')->distinct();
    }
}
