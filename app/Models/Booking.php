<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'pc_id',
        'nama_user',
        'durasi_jam',
        'total_harga',
        'status_billing'
    ];

    // Relasi balik ke tabel pcs
    public function pc()
    {
        return $this->belongsTo(Pc::class, 'pc_id');
    }
}