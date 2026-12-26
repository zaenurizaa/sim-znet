@extends('layouts.admin')

@section('title', 'Edit Terminal PC')
@section('page_title', 'Edit Spesifikasi PC')
@section('page_subtitle', 'Ubah rincian hardware atau sesuaikan tarif billing untuk unit ini.')

@section('breadcrumb')
<a href="{{ route('operator.pc.index') }}" class="text-indigo-600 hover:text-indigo-700 font-medium transition">Kelola Terminal PC</a>
<span class="mx-1 text-slate-400">›</span>
<span class="text-slate-600">Edit Unit</span>
@endsection

@section('admin_content')
<div class="max-w-2xl bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center">
            <x-icon name="pencil" class="w-5 h-5 text-indigo-600" />
        </div>
        <div>
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Form Edit Unit</h2>
            <p class="text-[11px] text-slate-400 font-medium mt-0.5">Edit detail untuk terminal {{ $pc->nomor_pc }}.</p>
        </div>
    </div>

    <form action="{{ route('operator.pc.update', $pc->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">
                Nama / Nomor Terminal <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="nomor_pc" value="{{ old('nomor_pc', $pc->nomor_pc) }}"
                   placeholder="Contoh: PC-09 VIP" required maxlength="20"
                   class="w-full border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-3 px-4 focus:bg-white focus:border-indigo-500 focus:outline-none transition @error('nomor_pc') border-rose-400 @enderror">
            @error('nomor_pc')
                <p class="text-rose-500 text-[10px] mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">
                Spesifikasi Hardware <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="spesifikasi" value="{{ old('spesifikasi', $pc->spesifikasi) }}"
                   placeholder="Contoh: RTX 4060 | i7 | 16GB | 240Hz" required
                   class="w-full border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-3 px-4 focus:bg-white focus:border-indigo-500 focus:outline-none transition @error('spesifikasi') border-rose-400 @enderror">
            @error('spesifikasi')
                <p class="text-rose-500 text-[10px] mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">
                Tarif Per Jam (Rp) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">Rp</span>
                <input type="number" name="harga_per_jam" value="{{ old('harga_per_jam', $pc->harga_per_jam) }}"
                       placeholder="5000" min="1000" step="500" required
                       class="w-full border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-3 pl-9 pr-4 focus:bg-white focus:border-indigo-500 focus:outline-none transition @error('harga_per_jam') border-rose-400 @enderror">
            </div>
            @error('harga_per_jam')
                <p class="text-rose-500 text-[10px] mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('operator.pc.index') }}"
                class="flex-1 flex justify-center items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-[11px] uppercase tracking-wider py-3.5 rounded-xl transition">
                <x-icon name="arrow-left" class="w-3.5 h-3.5" />
                Batal
            </a>
            <button type="submit"
                class="flex-1 flex justify-center items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-[11px] uppercase tracking-wider py-3.5 rounded-xl transition shadow-sm">
                <x-icon name="save" class="w-3.5 h-3.5" />
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection