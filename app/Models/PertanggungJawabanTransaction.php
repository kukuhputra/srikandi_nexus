<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PertanggungJawabanTransaction extends Model
{
    protected $table = 'pertanggung_jawaban_transactions';

    protected $fillable = [
        'pertanggung_jawaban_id',
        'tipe',
        'tanggal',
        'uraian',
        'kategori',
        'jumlah',
        'nota_foto',
        'nota_mime',
    ];

    public function pertanggungJawaban(): BelongsTo
    {
        return $this->belongsTo(PertanggungJawaban::class, 'pertanggung_jawaban_id');
    }
}
