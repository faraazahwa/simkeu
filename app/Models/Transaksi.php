<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'tanggal',
        'jenis',
        'jumlah',
        'keterangan',
        'periode_id'
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }
}