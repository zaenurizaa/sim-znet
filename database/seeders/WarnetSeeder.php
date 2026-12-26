<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class WarnetSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Operator untuk Login Kasir (Sesuai database kamu)
        User::updateOrCreate(
            ['email' => 'admin@znet.com'],
            [
                'name' => 'Operator SIM-ZNET',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Data Komputer Terminal Warnet
        $pcs = [
            ['nomor_pc' => 'PC-01 VIP', 'spesifikasi' => 'RTX 4060 | i7 13th | RAM 32GB | 240Hz', 'harga_per_jam' => 8000, 'status' => 'Tersedia'],
            ['nomor_pc' => 'PC-02 VIP', 'spesifikasi' => 'RTX 4060 | i7 13th | RAM 32GB | 240Hz', 'harga_per_jam' => 8000, 'status' => 'Sedang Dipakai'],
            ['nomor_pc' => 'PC-03 VVIP', 'spesifikasi' => 'RTX 4070 Ti | i9 14th | RAM 32GB | 360Hz', 'harga_per_jam' => 12000, 'status' => 'Tersedia'],
            ['nomor_pc' => 'PC-04 VVIP', 'spesifikasi' => 'RTX 4070 Ti | i9 14th | RAM 32GB | 360Hz', 'harga_per_jam' => 12000, 'status' => 'Tersedia'],
            ['nomor_pc' => 'PC-05 REG', 'spesifikasi' => 'RTX 3060 | i5 12th | RAM 16GB | 144Hz', 'harga_per_jam' => 5000, 'status' => 'Tersedia'],
            ['nomor_pc' => 'PC-06 REG', 'spesifikasi' => 'RTX 3060 | i5 12th | RAM 16GB | 144Hz', 'harga_per_jam' => 5000, 'status' => 'Sedang Dipakai'],
        ];

        foreach ($pcs as $pc) {
            DB::table('pcs')->updateOrInsert(['nomor_pc' => $pc['nomor_pc']], array_merge($pc, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}