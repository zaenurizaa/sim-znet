<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pcs', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pc', 20)->unique();
            $table->string('spesifikasi', 100);
            $table->integer('harga_per_jam');
            $table->enum('status', ['Tersedia', 'Sedang Dipakai'])->default('Tersedia');
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pc_id')->constrained('pcs')->onDelete('cascade');
            $table->string('nama_user', 50);
            $table->integer('durasi_jam');
            $table->integer('total_harga');
            $table->enum('status_billing', ['Pending', 'Lunas', 'Selesai'])->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('pcs');
    }
};