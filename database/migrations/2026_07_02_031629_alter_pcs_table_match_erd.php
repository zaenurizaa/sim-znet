<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pcs', function (Blueprint $table) {
            // Mengubah nama kolom status menjadi status_ketersediaan sesuai ERD Halaman 1
            if (Schema::hasColumn('pcs', 'status')) {
                $table->renameColumn('status', 'status_ketersediaan');
            }
            // Menambahkan foreign key paket_id jika belum ada
            if (!Schema::hasColumn('pcs', 'paket_id')) {
                $table->unsignedBigInteger('paket_id')->nullable()->after('spesifikasi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pcs', function (Blueprint $table) {
            if (Schema::hasColumn('pcs', 'status_ketersediaan')) {
                $table->renameColumn('status_ketersediaan', 'status');
            }
            $table->dropColumn('paket_id');
        });
    }
};