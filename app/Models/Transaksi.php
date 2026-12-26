<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'id_pelanggan',
        'id_operator',
        'id_pc',
        'id_paket',
        'waktu_mulai',
        'waktu_selesai',
        'total_bayar',
        'status_pembayaran'
    ];
}