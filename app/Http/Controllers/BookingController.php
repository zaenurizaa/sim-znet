<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pc;

class BookingController extends Controller
{
    /**
     * Menampilkan halaman daftar billing PC untuk pelanggan.
     * Mendukung filter by tipe (REG/VIP/VVIP) dan status ketersediaan.
     */
    public function index(Request $request)
    {
        $tipe   = $request->get('tipe');
        $status = $request->get('status');

        $query = Pc::query();

        // Filter by tipe PC (ekstrak dari nama nomor_pc)
        if ($tipe === 'VVIP') {
            $query->where('nomor_pc', 'like', '%VVIP%');
        } elseif ($tipe === 'VIP') {
            $query->where('nomor_pc', 'like', '%VIP%')
                  ->where('nomor_pc', 'not like', '%VVIP%');
        } elseif ($tipe === 'REG') {
            $query->where('nomor_pc', 'not like', '%VIP%');
        }

        // Filter by status ketersediaan
        if ($status) {
            $query->where('status_ketersediaan', $status);
        }

        $pcs = $query->orderBy('nomor_pc', 'asc')->get();

        $totalPC     = Pc::count();
        $pcKosong    = Pc::where('status_ketersediaan', 'Tersedia')->count();
        $pcDigunakan = Pc::where('status_ketersediaan', 'Sedang Dipakai')->count();

        // FIX T-01: Pindahkan query DB dari View ke Controller
        $pendingPcIds = DB::table('bookings')
            ->where('status_billing', 'Pending')
            ->pluck('pc_id')
            ->toArray();

        // Deteksi Paket Malam otomatis (pukul 22:00 – 06:00 WIB)
        $currentHour  = (int) now('Asia/Jakarta')->format('H');
        $isPaketMalam = ($currentHour >= 22 || $currentHour < 6);

        return view('booking', compact(
            'pcs', 'totalPC', 'pcKosong', 'pcDigunakan',
            'tipe', 'status', 'pendingPcIds', 'isPaketMalam'
        ));
    }

    /**
     * Menampilkan form pemesanan sesi PC dengan flash session (membuka modal).
     */
    public function create(int $id_pc)
    {
        $pcTerpilih = Pc::findOrFail($id_pc);

        $pcs = Pc::orderBy('nomor_pc', 'asc')->get();

        $totalPC     = Pc::count();
        $pcKosong    = Pc::where('status_ketersediaan', 'Tersedia')->count();
        $pcDigunakan = Pc::where('status_ketersediaan', 'Sedang Dipakai')->count();

        $pendingPcIds = DB::table('bookings')
            ->where('status_billing', 'Pending')
            ->pluck('pc_id')
            ->toArray();

        $currentHour  = (int) now('Asia/Jakarta')->format('H');
        $isPaketMalam = ($currentHour >= 22 || $currentHour < 6);

        $tipe   = null;
        $status = null;

        session()->flash('open_booking_modal', true);

        return view('booking', compact(
            'pcs', 'totalPC', 'pcKosong', 'pcDigunakan',
            'pcTerpilih', 'pendingPcIds', 'isPaketMalam', 'tipe', 'status'
        ));
    }

    /**
     * Memproses pengajuan booking sesi billing dengan kalkulasi Paket Malam.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pc_id'      => 'required|exists:pcs,id',
            'nama_user'  => 'required|string|max:50',
            'durasi_jam' => 'required|integer|min:1|max:24',
        ]);

        $pc = Pc::findOrFail($request->pc_id);

        // Hitung harga dengan otomatis diskon Paket Malam 20%
        $currentHour  = (int) now('Asia/Jakarta')->format('H');
        $isPaketMalam = ($currentHour >= 22 || $currentHour < 6);
        $hargaPerJam  = $isPaketMalam
            ? (int) round($pc->harga_per_jam * 0.8)
            : $pc->harga_per_jam;
        $totalHarga   = $hargaPerJam * (int) $request->durasi_jam;

        DB::table('bookings')->insert([
            'pc_id'          => $request->pc_id,
            'nama_user'      => $request->nama_user,
            'durasi_jam'     => $request->durasi_jam,
            'total_harga'    => $totalHarga,
            'status_billing' => 'Pending',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        $pesanMalam = $isPaketMalam
            ? ' Harga Malam (diskon 20%) berhasil diterapkan.'
            : '';

        return redirect()->route('booking.index')
            ->with('success', "Permintaan sewa {$pc->nomor_pc} berhasil dikirim!{$pesanMalam} Silakan bayar tunai ke kasir operator.");
    }
}