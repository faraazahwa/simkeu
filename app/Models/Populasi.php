<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Populasi extends Model
{
    use HasFactory;

    protected $table = 'populasi_ayam';

    protected $fillable = [
        'periode',
        'tanggal_mulai',
        'tanggal_panen',
        'ayam_masuk',
        'ayam_mati',
        'ayam_terjual',
        'total_pembayaran',
        'status'
    ];
}