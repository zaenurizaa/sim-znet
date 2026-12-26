@extends('layouts.admin')

@section('title', 'Laporan Keuangan')
@section('page_title', 'Laporan Keuangan')
@section('page_subtitle', 'Rekapitulasi omzet dan riwayat transaksi dari seluruh sesi warnet yang telah selesai.')

{{-- FIX: gunakan block form agar HTML tidak di-escape --}}
@section('breadcrumb')
<span class="text-slate-600">Laporan Keuangan</span>
@endsection

@section('admin_content')
<div class="space-y-6">

    {{-- ===== FILTER TANGGAL ===== --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm no-print">
        <form method="GET" action="{{ route('operator.laporan') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" value="{{ $dariTanggal }}"
                       class="border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-2.5 px-4 focus:bg-white focus:border-indigo-500 focus:outline-none transition">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" value="{{ $sampaiTanggal }}"
                       class="border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-2.5 px-4 focus:bg-white focus:border-indigo-500 focus:outline-none transition">
            </div>
            <button type="submit"
                class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl transition shadow-sm">
                <x-icon name="search" class="w-3.5 h-3.5" />
                Terapkan Filter
            </button>
            @if($dariTanggal || $sampaiTanggal)
            <a href="{{ route('operator.laporan') }}"
               class="flex items-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl transition">
                <x-icon name="x-mark" class="w-3.5 h-3.5" />
                Reset
            </a>
            @endif
            <div class="ml-auto">
                <button type="button" onclick="window.print()"
                    class="flex items-center gap-2 bg-slate-900 hover:bg-slate-700 text-white font-semibold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl transition">
                    <x-icon name="printer" class="w-3.5 h-3.5" />
                    Cetak / Ekspor
                </button>
            </div>
        </form>

        @if($dariTanggal || $sampaiTanggal)
        <div class="mt-3 flex items-center gap-2 text-[11px] font-medium text-indigo-600">
            <x-icon name="clock" class="w-3.5 h-3.5" />
            <span>Menampilkan data
                @if($dariTanggal) dari <strong>{{ \Carbon\Carbon::parse($dariTanggal)->isoFormat('D MMM YYYY') }}</strong> @endif
                @if($sampaiTanggal) sampai <strong>{{ \Carbon\Carbon::parse($sampaiTanggal)->isoFormat('D MMM YYYY') }}</strong> @endif
            </span>
        </div>
        @endif
    </div>

    {{-- ===== STATS SUMMARY ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 mb-1">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-emerald-700">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-emerald-500 font-medium mt-1">Pendapatan Kotor</p>
                </div>
                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <x-icon name="banknotes" class="w-5 h-5 text-emerald-600" />
                </div>
            </div>
        </div>
        <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-indigo-600 mb-1">Total Transaksi</p>
                    <p class="text-2xl font-bold text-indigo-700">{{ number_format($totalTransaksi) }}</p>
                    <p class="text-[11px] text-indigo-400 font-medium mt-1">Sesi selesai</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <x-icon name="receipt" class="w-5 h-5 text-indigo-600" />
                </div>
            </div>
        </div>
        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Rata-rata / Sesi</p>
                    <p class="text-2xl font-bold text-slate-700">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-slate-400 font-medium mt-1">Per transaksi</p>
                </div>
                <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center">
                    <x-icon name="chart-bar" class="w-5 h-5 text-slate-500" />
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PERFORMA PER PC ===== --}}
    @if($riwayatPerPc->isNotEmpty())
    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
            <x-icon name="trophy" class="w-4 h-4 text-amber-500" />
            <div>
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Performa per Unit PC</h2>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Peringkat PC berdasarkan total pendapatan yang dihasilkan.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 font-bold uppercase tracking-wider text-[10px] border-b border-slate-100">
                        <th class="px-6 py-3">Rank</th>
                        <th class="px-6 py-3">Terminal PC</th>
                        <th class="px-6 py-3">Total Sesi</th>
                        <th class="px-6 py-3">Total Jam</th>
                        <th class="px-6 py-3">Total Pendapatan</th>
                        <th class="px-6 py-3">Kontribusi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @foreach($riwayatPerPc as $idx => $stat)
                    @php
                        $nomStat   = strtoupper($stat->nomor_pc ?? '');
                        $tipeStat  = str_contains($nomStat,'VVIP') ? 'VVIP' : (str_contains($nomStat,'VIP') ? 'VIP' : 'REG');
                        $badgeStat = match($tipeStat) {
                            'VVIP' => 'bg-amber-50 border-amber-200 text-amber-700',
                            'VIP'  => 'bg-indigo-50 border-indigo-200 text-indigo-700',
                            default => 'bg-slate-100 border-slate-200 text-slate-600',
                        };
                        $iconStat = match($tipeStat) { 'VVIP' => 'sparkles', 'VIP' => 'star', default => 'computer' };
                        $kontribusi = $totalPendapatan > 0
                            ? round(($stat->total_pendapatan / $totalPendapatan) * 100, 1) : 0;
                        $rankLabel = match($idx) { 0 => '#1', 1 => '#2', 2 => '#3', default => '#'.($idx+1) };
                        $rankClass = match($idx) {
                            0 => 'text-amber-600 font-bold',
                            1 => 'text-slate-500 font-bold',
                            2 => 'text-orange-500 font-bold',
                            default => 'text-slate-400 font-medium'
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-3.5">
                            <span class="text-sm {{ $rankClass }}">{{ $rankLabel }}</span>
                        </td>
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 text-[9px] font-bold uppercase px-1.5 py-0.5 rounded border {{ $badgeStat }}">
                                    <x-icon name="{{ $iconStat }}" class="w-2.5 h-2.5" />
                                    {{ $tipeStat }}
                                </span>
                                <span class="font-bold text-slate-900 uppercase">{{ $stat->nomor_pc }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 font-mono">{{ $stat->total_sesi }} sesi</td>
                        <td class="px-6 py-3.5 font-mono">{{ $stat->total_jam }} jam</td>
                        <td class="px-6 py-3.5 text-emerald-600 font-bold">Rp {{ number_format($stat->total_pendapatan, 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-2">
                                <div class="w-20 bg-slate-100 rounded-full h-1.5">
                                    <div class="bg-indigo-500 h-1.5 rounded-full" style="width: {{ $kontribusi }}%"></div>
                                </div>
                                <span class="text-[10px] font-semibold text-slate-500">{{ $kontribusi }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ===== RIWAYAT TRANSAKSI ===== --}}
    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <x-icon name="document" class="w-4 h-4 text-slate-400" />
                <div>
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Riwayat Transaksi</h2>
                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">Semua sesi billing yang berstatus Selesai.</p>
                </div>
            </div>
            <span class="bg-slate-100 text-slate-500 text-[10px] font-bold px-3 py-1.5 rounded-full">
                {{ $totalTransaksi }} data
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 font-bold uppercase tracking-wider text-[10px] border-b border-slate-100">
                        <th class="px-6 py-3.5">ID</th>
                        <th class="px-6 py-3.5">Terminal PC</th>
                        <th class="px-6 py-3.5">Nama Pelanggan</th>
                        <th class="px-6 py-3.5">Durasi</th>
                        <th class="px-6 py-3.5">Total Bayar</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Waktu Selesai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($riwayat as $log)
                    @php
                        $nomLog  = strtoupper($log->nomor_pc ?? '');
                        $tipeLog = str_contains($nomLog,'VVIP') ? 'VVIP' : (str_contains($nomLog,'VIP') ? 'VIP' : 'REG');
                        $badgeLog = match($tipeLog) {
                            'VVIP' => 'bg-amber-50 border-amber-200 text-amber-700',
                            'VIP'  => 'bg-indigo-50 border-indigo-200 text-indigo-700',
                            default => 'bg-slate-100 border-slate-200 text-slate-600',
                        };
                        $iconLog = match($tipeLog) { 'VVIP' => 'sparkles', 'VIP' => 'star', default => 'computer' };
                    @endphp
                    <tr class="hover:bg-slate-50/50 font-medium text-slate-700">
                        <td class="px-6 py-4 text-slate-400 font-mono text-[10px]">#{{ str_pad($log->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 text-[9px] font-bold uppercase px-1.5 py-0.5 rounded border {{ $badgeLog }}">
                                    <x-icon name="{{ $iconLog }}" class="w-2.5 h-2.5" />
                                    {{ $tipeLog }}
                                </span>
                                <span class="font-bold text-slate-900 uppercase">{{ $log->nomor_pc ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $log->nama_user }}</td>
                        <td class="px-6 py-4 font-mono">{{ $log->durasi_jam }} Jam</td>
                        <td class="px-6 py-4 font-bold text-emerald-600">Rp {{ number_format($log->total_harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-emerald-100 border border-emerald-200 text-emerald-700">
                                <x-icon name="check" class="w-2.5 h-2.5" />
                                Selesai
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-400 font-medium">
                            {{ \Carbon\Carbon::parse($log->updated_at)->isoFormat('D MMM YYYY, HH:mm') }} WIB
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-14 text-center">
                            <div class="flex flex-col items-center gap-2 text-slate-400">
                                <x-icon name="inbox" class="w-10 h-10 text-slate-300" />
                                <p class="font-semibold text-slate-500">Belum ada riwayat transaksi.</p>
                                <p class="text-[11px]">Transaksi akan muncul setelah sesi billing dihentikan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection