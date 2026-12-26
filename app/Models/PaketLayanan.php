<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketLayanan extends Model
{
    use HasFactory;

    protected $table = 'paket_layanan';

    protected $fillable = [
        'nama_paket',
        'durasi_jam',
        'harga'
    ];

    /**
     * Relasi One-to-Many ke entitas PC
     */
    public function pcs()
    {
        return $this->hasMany(Pc::class, 'paket_id');
    }
}