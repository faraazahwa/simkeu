<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    protected $table = 'periodes';

    protected $fillable = [
        'client_id',
        'periode',
        'tanggal_mulai',
        'tanggal_selesai',
        'status'
    ];

    // Relasi ke Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'periode_id');
    }

    public function populasi()
    {
        return $this->hasMany(Populasi::class);
    }
}