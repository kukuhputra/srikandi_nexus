<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipCertificate extends Model
{
    protected $guarded = [];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'endorse_1_date' => 'date',
        'endorse_2_date' => 'date',
        'endorse_3_date' => 'date',
        'endorse_4_date' => 'date',
    ];

    public function history()
    {
        return $this->hasMany(CertificateHistory::class, 'certificate_id');
    }
}
