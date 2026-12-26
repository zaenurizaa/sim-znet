<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pc;

class PcController extends Controller
{
    /**
     * Menampilkan semua daftar PC
     */
    public function index()
    {
        $pcs = Pc::orderBy('nomor_pc', 'asc')->get();
        return view('operator.pc_index', compact('pcs'));
    }

    /**
     * Menyimpan data PC baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_pc' => 'required|unique:pcs,nomor_pc',
            'spesifikasi' => 'required',
            'harga_per_jam' => 'required|numeric',
        ]);

        Pc::create([
            'nomor_pc' => $request->nomor_pc,
            'spesifikasi' => $request->spesifikasi,
            'harga_per_jam' => $request->harga_per_jam,
            'status_ketersediaan' => 'Tersedia' // PERBAIKAN: Sesuaikan nama kolom database
        ]);

        return redirect()->back()->with('success', 'Terminal PC baru berhasil ditambahkan ke jaringan!');
    }

    /**
     * PERBAIKAN UTAMA: Menambahkan Method Edit yang Hilang
     * Menampilkan Form Edit PC
     */
    public function edit(string $id)
    {
        $pc = Pc::findOrFail($id);
        return view('operator.pc_edit', compact('pc'));
    }

    /**
     * Memperbarui data PC (Update)
     */
    public function update(Request $request, string $id)
    {
        $pc = Pc::findOrFail($id);
        
        $request->validate([
            'nomor_pc' => 'required|unique:pcs,nomor_pc,' . $id,
            'spesifikasi' => 'required',
            'harga_per_jam' => 'required|numeric',
        ]);

        // Mengupdate data secara spesifik agar aman
        $pc->update([
            'nomor_pc' => $request->nomor_pc,
            'spesifikasi' => $request->spesifikasi,
            'harga_per_jam' => $request->harga_per_jam,
        ]);

        return redirect()->route('operator.pc.index')->with('success', 'Informasi PC berhasil diperbarui!');
    }

    /**
     * Menghapus PC dari database
     */
    public function destroy(string $id)
    {
        $pc = Pc::findOrFail($id);
        $pc->delete();

        return redirect()->back()->with('success', 'Terminal PC berhasil dihapus dari sistem!');
    }
}