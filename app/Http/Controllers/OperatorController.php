<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pc;

class OperatorController extends Controller
{
    /**
     * Menampilkan Dashboard Operator dengan statistik lengkap dan sesi aktif.
     */
    public function dashboard()
    {
        // Antrean booking yang menunggu validasi pembayaran
        $antrean = DB::table('bookings')
            ->join('pcs', 'bookings.pc_id', '=', 'pcs.id')
            ->select('bookings.*', 'pcs.nomor_pc')
            ->where('bookings.status_billing', 'Pending')
            ->orderBy('bookings.created_at', 'asc')
            ->get();

        // Semua PC untuk live monitor
        $pcs = Pc::orderBy('nomor_pc', 'asc')->get();

        // Statistik pendapatan hari ini
        $pendapatanHariIni = DB::table('bookings')
            ->where('status_billing', 'Selesai')
            ->whereDate('updated_at', today())
            ->sum('total_harga');

        $totalTransaksiHariIni = DB::table('bookings')
            ->where('status_billing', 'Selesai')
            ->whereDate('updated_at', today())
            ->count();

        // Sesi aktif (Lunas) dengan info waktu untuk countdown timer
        // Di-key by pc_id agar mudah diakses di view per card PC
        $sesiAktif = DB::table('bookings')
            ->join('pcs', 'bookings.pc_id', '=', 'pcs.id')
            ->select('bookings.*', 'pcs.nomor_pc')
            ->where('bookings.status_billing', 'Lunas')
            ->get()
            ->keyBy('pc_id');

        return view('operator.dashboard', compact(
            'antrean', 'pcs', 'pendapatanHariIni',
            'totalTransaksiHariIni', 'sesiAktif'
        ));
    }

    /**
     * Memproses Validasi / Terima Pembayaran Billing.
     * Otomatis memperbarui status PC menjadi 'Sedang Dipakai'.
     */
    public function validasi($id)
    {
        $booking = DB::table('bookings')->where('id', $id)->first();

        if (!$booking) {
            return redirect()->back()
                ->with('error', 'Data reservasi tidak ditemukan. Mungkin sudah diproses oleh operator lain.');
        }

        DB::table('bookings')->where('id', $id)->update([
            'status_billing' => 'Lunas',
            'updated_at'     => now(),
        ]);

        Pc::where('id', $booking->pc_id)->update([
            'status_ketersediaan' => 'Sedang Dipakai',
            'updated_at'          => now(),
        ]);

        return redirect()->route('operator.dashboard')
            ->with('success', 'Billing aktif! Sesi PC berhasil dimulai dan sedang berjalan.');
    }

    /**
     * Menghentikan Sesi Billing Aktif PC.
     * Mengembalikan status PC menjadi 'Tersedia'.
     */
    public function hentikan($id_pc)
    {
        $pc = Pc::find($id_pc);

        DB::table('bookings')
            ->where('pc_id', $id_pc)
            ->where('status_billing', 'Lunas')
            ->update([
                'status_billing' => 'Selesai',
                'updated_at'     => now(),
            ]);

        Pc::where('id', $id_pc)->update([
            'status_ketersediaan' => 'Tersedia',
            'updated_at'          => now(),
        ]);

        $namaPC = $pc ? $pc->nomor_pc : "PC #{$id_pc}";

        return redirect()->route('operator.dashboard')
            ->with('success', "Sesi {$namaPC} berhasil dihentikan. Unit kini kembali tersedia untuk pelanggan baru.");
    }

    /**
     * Menampilkan Laporan Keuangan dengan filter tanggal dan statistik per PC.
     */
    public function laporan(Request $request)
    {
        $dariTanggal   = $request->get('dari_tanggal');
        $sampaiTanggal = $request->get('sampai_tanggal');

        $query = DB::table('bookings')
            ->join('pcs', 'bookings.pc_id', '=', 'pcs.id')
            ->select('bookings.*', 'pcs.nomor_pc')
            ->where('bookings.status_billing', 'Selesai');

        if ($dariTanggal) {
            $query->whereDate('bookings.updated_at', '>=', $dariTanggal);
        }
        if ($sampaiTanggal) {
            $query->whereDate('bookings.updated_at', '<=', $sampaiTanggal);
        }

        $riwayat = $query->orderBy('bookings.updated_at', 'desc')->get();

        $totalPendapatan   = $riwayat->sum('total_harga');
        $totalTransaksi    = $riwayat->count();
        $rataRataTransaksi = $totalTransaksi > 0
            ? (int) round($totalPendapatan / $totalTransaksi)
            : 0;

        // Statistik & riwayat dikelompokkan per PC (untuk tab Performa PC)
        $riwayatPerPc = DB::table('bookings')
            ->join('pcs', 'bookings.pc_id', '=', 'pcs.id')
            ->select(
                'pcs.id as pc_id',
                'pcs.nomor_pc',
                DB::raw('COUNT(*) as total_sesi'),
                DB::raw('SUM(bookings.total_harga) as total_pendapatan'),
                DB::raw('SUM(bookings.durasi_jam) as total_jam')
            )
            ->where('bookings.status_billing', 'Selesai')
            ->groupBy('pcs.id', 'pcs.nomor_pc')
            ->orderBy('total_pendapatan', 'desc')
            ->get();

        return view('operator.laporan', compact(
            'riwayat', 'totalPendapatan', 'totalTransaksi',
            'rataRataTransaksi', 'dariTanggal', 'sampaiTanggal', 'riwayatPerPc'
        ));
    }
}