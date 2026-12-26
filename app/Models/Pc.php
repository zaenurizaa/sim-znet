<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pc extends Model
{
    use HasFactory;

    protected $table = 'pcs';

    // PERBAIKAN: Menambahkan 'harga_per_jam' ke dalam fillable
    protected $fillable = [
        'nomor_pc',
        'spesifikasi',
        'harga_per_jam',       // <-- WAJIB DITAMBAHKAN DI SINI
        'status_ketersediaan', // Menggantikan kolom 'status' sebelumnya
        'paket_id'             // Foreign Key ke tabel paket_layanan
    ];

    /**
     * Relasi Many-to-One ke Paket Layanan (Sesuai ERD)
     */
    public function paket()
    {
        return $this->belongsTo(PaketLayanan::class, 'paket_id');
    }

    /**
     * Relasi One-to-Many ke Transaksi (Sesuai ERD)
     */
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_pc');
    }
}