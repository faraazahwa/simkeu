<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Populasi extends Model
{
    use HasFactory;

    protected $table = 'populasi_ayam';

    protected $fillable = [
    'periode_id',
    'tanggal_mulai',
    'tanggal_panen',
    'ayam_masuk',
    'ayam_mati',
    'ayam_terjual',
    'total_pembayaran',
    'status'
    ];

    // RELASI KE TRANSAKSI
    public function transaksis()
    {
        return $this->hasMany(\App\Models\Transaksi::class, 'periode_id');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }
}