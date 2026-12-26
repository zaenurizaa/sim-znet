<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\PcController;

// Halaman Utama Pelanggan (SIM-Znet 4)
Route::get('/', [BookingController::class, 'index'])->name('booking.index');
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');

// Rute Tambahan Menghilangkan Error Route Not Found
Route::get('/booking/create/{id_pc}', [BookingController::class, 'create'])->name('client.transaksi.create');

// Rute khusus Operator / Admin (Wajib Login)
Route::middleware(['auth'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('/dashboard', [OperatorController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [OperatorController::class, 'laporan'])->name('laporan');
    Route::post('/validasi/{id}', [OperatorController::class, 'validasi'])->name('validasi');
    Route::post('/hentikan/{id_pc}', [OperatorController::class, 'hentikan'])->name('hentikan');

    // RUTE CRUD PC (Sudah Ditambahkan Rute Edit)
    Route::get('/pc', [PcController::class, 'index'])->name('pc.index');
    Route::post('/pc/store', [PcController::class, 'store'])->name('pc.store');
    Route::get('/pc/edit/{id}', [PcController::class, 'edit'])->name('pc.edit'); // <-- TAMBAHKAN BARIS INI
    Route::put('/pc/update/{id}', [PcController::class, 'update'])->name('pc.update');
    Route::delete('/pc/delete/{id}', [PcController::class, 'destroy'])->name('pc.destroy');
});

require __DIR__.'/auth.php';