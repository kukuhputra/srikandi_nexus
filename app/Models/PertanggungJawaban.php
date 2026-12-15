<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PertanggungJawaban extends Model
{
    protected $table = 'pertanggung_jawabans';

    protected $fillable = [
        'nomor_laporan',
        'tanggal',
        'kegiatan',
        'keterangan',
        'status',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(PertanggungJawabanTransaction::class, 'pertanggung_jawaban_id');
    }
}
