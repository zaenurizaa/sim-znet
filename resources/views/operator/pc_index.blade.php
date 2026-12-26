@extends('layouts.admin')

@section('title', 'Kelola Terminal PC')
@section('page_title', 'Kelola Terminal PC')
@section('page_subtitle', 'Tambah workstation baru, edit spesifikasi hardware, atau hapus unit PC dari jaringan.')

{{-- FIX: gunakan block form agar HTML tidak di-escape --}}
@section('breadcrumb')
<span class="text-slate-600">Kelola Terminal PC</span>
@endsection

@section('admin_content')

{{-- ===== SEARCH & FILTER BAR ===== --}}
<div class="bg-white border border-slate-200 rounded-2xl p-4 mb-6 shadow-sm">
    <form method="GET" action="{{ route('operator.pc.index') }}" class="flex flex-wrap gap-3 items-center w-full">
        {{-- Search --}}
        <div class="relative flex-1 min-w-40">
            <x-icon name="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
            <input type="text" name="cari" value="{{ request('cari') }}"
                   placeholder="Cari nama PC..."
                   class="w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium focus:bg-white focus:border-indigo-500 focus:outline-none transition">
        </div>

        {{-- Filter Tipe --}}
        <select name="tipe" class="border border-slate-200 rounded-xl bg-slate-50 text-xs font-semibold py-2.5 px-4 focus:bg-white focus:border-indigo-500 focus:outline-none transition">
            <option value="">Semua Tipe</option>
            <option value="VVIP" {{ request('tipe') === 'VVIP' ? 'selected' : '' }}>VVIP</option>
            <option value="VIP"  {{ request('tipe') === 'VIP'  ? 'selected' : '' }}>VIP</option>
            <option value="REG"  {{ request('tipe') === 'REG'  ? 'selected' : '' }}>REG</option>
        </select>

        {{-- Filter Status --}}
        <select name="status" class="border border-slate-200 rounded-xl bg-slate-50 text-xs font-semibold py-2.5 px-4 focus:bg-white focus:border-indigo-500 focus:outline-none transition">
            <option value="">Semua Status</option>
            <option value="Tersedia"       {{ request('status') === 'Tersedia'       ? 'selected' : '' }}>Tersedia</option>
            <option value="Sedang Dipakai" {{ request('status') === 'Sedang Dipakai' ? 'selected' : '' }}>Sedang Dipakai</option>
        </select>

        <button type="submit"
            class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl transition">
            <x-icon name="funnel" class="w-3.5 h-3.5" />
            Filter
        </button>

        @if(request('cari') || request('tipe') || request('status'))
        <a href="{{ route('operator.pc.index') }}" class="flex items-center gap-1 text-rose-500 hover:text-rose-600 font-semibold text-xs transition">
            <x-icon name="x-mark" class="w-3.5 h-3.5" />
            Reset
        </a>
        @endif
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

    {{-- ===== FORM TAMBAH PC ===== --}}
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center gap-2 mb-5">
            <div class="w-8 h-8 bg-indigo-50 rounded-xl flex items-center justify-center">
                <x-icon name="plus" class="w-4 h-4 text-indigo-600" />
            </div>
            <h2 class="text-sm font-bold text-indigo-700 uppercase tracking-wide">Tambah PC Baru</h2>
        </div>

        <form action="{{ route('operator.pc.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">
                    Nama / Nomor Terminal <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nomor_pc" value="{{ old('nomor_pc') }}"
                       placeholder="Contoh: PC-09 VIP"
                       required maxlength="20"
                       class="w-full border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-3 px-4 focus:bg-white focus:border-indigo-500 focus:outline-none transition @error('nomor_pc') border-rose-400 @enderror">
                @error('nomor_pc')
                    <p class="text-rose-500 text-[10px] mt-1 font-medium">{{ $message }}</p>
                @enderror
                <p class="text-[10px] text-slate-400 mt-1">Tips: Sertakan tipe di nama (REG/VIP/VVIP) agar badge tampil otomatis.</p>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">
                    Spesifikasi Hardware <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="spesifikasi" value="{{ old('spesifikasi') }}"
                       placeholder="Contoh: RTX 4060 | i7 | 16GB | 240Hz"
                       required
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
                    <input type="number" name="harga_per_jam" value="{{ old('harga_per_jam') }}"
                           placeholder="5000" min="1000" step="500" required
                           class="w-full border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-3 pl-9 pr-4 focus:bg-white focus:border-indigo-500 focus:outline-none transition @error('harga_per_jam') border-rose-400 @enderror">
                </div>
                @error('harga_per_jam')
                    <p class="text-rose-500 text-[10px] mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs uppercase tracking-widest py-4 rounded-xl transition shadow-md">
                <x-icon name="plus" class="w-4 h-4" />
                Daftarkan Terminal PC
            </button>
        </form>
    </div>

    {{-- ===== TABEL PC ===== --}}
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        @php
            $cari    = request('cari');
            $tipeF   = request('tipe');
            $statusF = request('status');

            $pcsFilt = $pcs->filter(function($pc) use ($cari, $tipeF, $statusF) {
                $nomUpper = strtoupper($pc->nomor_pc);
                $tipePC   = str_contains($nomUpper, 'VVIP') ? 'VVIP' : (str_contains($nomUpper, 'VIP') ? 'VIP' : 'REG');
                if ($cari && !str_contains(strtolower($pc->nomor_pc), strtolower($cari))
                          && !str_contains(strtolower($pc->spesifikasi), strtolower($cari))) return false;
                if ($tipeF && $tipePC !== $tipeF) return false;
                if ($statusF && $pc->status_ketersediaan !== $statusF) return false;
                return true;
            });
        @endphp

        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <x-icon name="computer" class="w-4 h-4 text-slate-400" />
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                    Daftar Unit <span class="text-slate-400 font-medium">({{ $pcsFilt->count() }} unit)</span>
                </p>
            </div>
        </div>

        <table class="w-full text-left border-collapse text-xs text-slate-600">
            <thead>
                <tr class="bg-slate-50/70 border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                    <th class="px-5 py-3.5">Unit</th>
                    <th class="px-5 py-3.5">Spesifikasi</th>
                    <th class="px-5 py-3.5">Tarif / Jam</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white font-medium text-slate-700">
                @forelse($pcsFilt as $pc)
                @php
                    $nomPc   = strtoupper($pc->nomor_pc);
                    $tipePc  = str_contains($nomPc,'VVIP') ? 'VVIP' : (str_contains($nomPc,'VIP') ? 'VIP' : 'REG');
                    $badgePc = match($tipePc) {
                        'VVIP' => 'bg-amber-50 border-amber-200 text-amber-700',
                        'VIP'  => 'bg-indigo-50 border-indigo-200 text-indigo-700',
                        default => 'bg-slate-100 border-slate-200 text-slate-600',
                    };
                    $iconPc = match($tipePc) {
                        'VVIP' => 'sparkles',
                        'VIP'  => 'star',
                        default => 'computer',
                    };
                @endphp
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-5 py-4">
                        <div class="inline-flex items-center gap-1 text-[9px] font-bold uppercase px-2 py-0.5 rounded-lg border {{ $badgePc }} mb-1">
                            <x-icon name="{{ $iconPc }}" class="w-2.5 h-2.5" />
                            {{ $tipePc }}
                        </div>
                        <p class="font-bold text-slate-900 uppercase tracking-tight">{{ $pc->nomor_pc }}</p>
                    </td>
                    <td class="px-5 py-4 text-slate-500 font-mono text-[11px]">{{ $pc->spesifikasi }}</td>
                    <td class="px-5 py-4 text-indigo-600 font-bold">Rp {{ number_format($pc->harga_per_jam, 0, ',', '.') }}/jam</td>
                    <td class="px-5 py-4">
                        @if($pc->status_ketersediaan === 'Tersedia')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full inline-block"></span> Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 bg-rose-500 rounded-full inline-block animate-pulse"></span> Aktif
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('operator.pc.edit', $pc->id) }}"
                               class="inline-flex items-center gap-1.5 bg-indigo-50 border border-indigo-200 text-indigo-600 hover:bg-indigo-100 font-bold text-[10px] uppercase tracking-wider px-3 py-1.5 rounded-xl transition">
                                <x-icon name="pencil" class="w-3 h-3" />
                                Edit
                            </a>
                            <button type="button"
                                @if($pc->status_ketersediaan === 'Sedang Dipakai')
                                    onclick="showToast('PC ini sedang aktif. Hentikan sesi terlebih dahulu sebelum menghapus.', 'warning')"
                                    class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 text-slate-400 cursor-not-allowed font-bold text-[10px] uppercase tracking-wider px-3 py-1.5 rounded-xl"
                                @else
                                    onclick="showConfirm({
                                        title: 'Hapus {{ addslashes($pc->nomor_pc) }}?',
                                        desc: 'Unit ini akan dihapus permanen dari sistem beserta riwayat bookingnya. Aksi ini tidak bisa dibatalkan.',
                                        iconBg: 'bg-rose-500',
                                        action: '{{ route('operator.pc.destroy', $pc->id) }}',
                                        method: 'DELETE',
                                        btnText: 'Ya, Hapus Permanen',
                                        btnClass: 'bg-rose-600 hover:bg-rose-700'
                                    })"
                                    class="inline-flex items-center gap-1.5 bg-rose-50 border border-rose-200 text-rose-600 hover:bg-rose-100 font-bold text-[10px] uppercase tracking-wider px-3 py-1.5 rounded-xl transition"
                                @endif
                            >
                                <x-icon name="trash" class="w-3 h-3" />
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-14 text-center">
                        <div class="flex flex-col items-center gap-2 text-slate-400">
                            <x-icon name="inbox" class="w-10 h-10 text-slate-300" />
                            <p class="font-semibold text-slate-500">Tidak ada PC yang sesuai filter.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection