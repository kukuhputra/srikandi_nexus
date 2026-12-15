<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateHistory extends Model
{
    protected $table = 'certificate_history';
    protected $guarded = [];

    public function certificate()
    {
        return $this->belongsTo(ShipCertificate::class, 'certificate_id');
    }
}
