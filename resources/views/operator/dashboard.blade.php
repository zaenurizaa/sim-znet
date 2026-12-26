@extends('layouts.admin')

@section('title', 'Dashboard Operator')
@section('page_title', 'Dashboard Shift')
@section('page_subtitle', 'Pantau antrean billing masuk dan kendalikan status terminal secara realtime.')

@section('admin_content')
<div class="space-y-7">

    {{-- ===== STATS CARDS ===== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between mb-3">
                <div class="w-9 h-9 bg-slate-100 rounded-xl flex items-center justify-center">
                    <x-icon name="computer" class="w-4.5 h-4.5 text-slate-500" />
                </div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Unit</span>
            </div>
            <p class="text-3xl font-bold text-slate-900">{{ $pcs->count() }}</p>
            <p class="text-[11px] text-slate-400 font-medium mt-1">Komputer terdaftar</p>
        </div>

        <div class="bg-white border border-emerald-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between mb-3">
                <div class="w-9 h-9 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <x-icon name="check-circle" class="w-4.5 h-4.5 text-emerald-500" />
                </div>
                <span class="text-[10px] font-bold text-emerald-500 uppercase tracking-wider">Tersedia</span>
            </div>
            <p class="text-3xl font-bold text-emerald-700">{{ $pcs->where('status_ketersediaan','Tersedia')->count() }}</p>
            <p class="text-[11px] text-emerald-500 font-medium mt-1">Siap digunakan</p>
        </div>

        <div class="bg-white border border-rose-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between mb-3">
                <div class="w-9 h-9 bg-rose-50 rounded-xl flex items-center justify-center">
                    <x-icon name="play" class="w-4.5 h-4.5 text-rose-500" />
                </div>
                <span class="text-[10px] font-bold text-rose-500 uppercase tracking-wider">Aktif</span>
            </div>
            <p class="text-3xl font-bold text-rose-700">{{ $pcs->where('status_ketersediaan','Sedang Dipakai')->count() }}</p>
            <p class="text-[11px] text-rose-400 font-medium mt-1">Sedang digunakan</p>
        </div>

        <div class="bg-white border border-indigo-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start justify-between mb-3">
                <div class="w-9 h-9 bg-indigo-50 rounded-xl flex items-center justify-center">
                    <x-icon name="banknotes" class="w-4.5 h-4.5 text-indigo-500" />
                </div>
                <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-wider">Omzet Hari Ini</span>
            </div>
            <p class="text-xl font-bold text-indigo-700">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
            <p class="text-[11px] text-indigo-400 font-medium mt-1">{{ $totalTransaksiHariIni }} transaksi selesai</p>
        </div>
    </div>

    {{-- ===== ANTREAN VALIDASI ===== --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <x-icon name="inbox" class="w-4 h-4 text-slate-400" />
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Antrean Validasi Pembayaran</h2>
                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">Konfirmasi setelah pelanggan membayar tunai di kasir.</p>
                </div>
            </div>
            @if(count($antrean) > 0)
                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider animate-pulse">
                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full inline-block"></span>
                    {{ count($antrean) }} Menunggu
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider">
                    <x-icon name="check" class="w-3 h-3" />
                    Kosong
                </span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-5">Terminal PC</th>
                        <th class="py-3 px-5">Pelanggan</th>
                        <th class="py-3 px-5">Durasi</th>
                        <th class="py-3 px-5">Total Bayar</th>
                        <th class="py-3 px-5">Waktu Antri</th>
                        <th class="py-3 px-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($antrean as $item)
                    @php
                        $menit = \Carbon\Carbon::parse($item->created_at)->diffInMinutes(now());
                        $nomAntr = strtoupper($item->nomor_pc);
                        $tipeAntr = str_contains($nomAntr,'VVIP') ? 'VVIP' : (str_contains($nomAntr,'VIP') ? 'VIP' : 'REG');
                        $badgeAntr = match($tipeAntr) {
                            'VVIP' => 'bg-amber-50 border-amber-200 text-amber-700',
                            'VIP'  => 'bg-indigo-50 border-indigo-200 text-indigo-700',
                            default => 'bg-slate-100 border-slate-200 text-slate-600',
                        };
                        $iconAntr = match($tipeAntr) { 'VVIP' => 'sparkles', 'VIP' => 'star', default => 'computer' };
                        $durasiColor = match(true) {
                            $item->durasi_jam >= 10 => 'bg-rose-100 text-rose-700',
                            $item->durasi_jam >= 5  => 'bg-amber-100 text-amber-700',
                            default                  => 'bg-emerald-100 text-emerald-700',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 text-[9px] font-bold uppercase px-1.5 py-0.5 rounded border {{ $badgeAntr }}">
                                    <x-icon name="{{ $iconAntr }}" class="w-2.5 h-2.5" />
                                    {{ $tipeAntr }}
                                </span>
                                <span class="font-bold text-slate-900 uppercase tracking-tight">{{ $item->nomor_pc }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-5">{{ $item->nama_user }}</td>
                        <td class="py-4 px-5">
                            <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-bold {{ $durasiColor }}">
                                {{ $item->durasi_jam }} Jam
                            </span>
                        </td>
                        <td class="py-4 px-5 text-indigo-600 font-bold">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td class="py-4 px-5 text-slate-400 font-medium text-[11px]">
                            @if($menit < 1) Baru saja
                            @elseif($menit < 60) {{ $menit }} mnt lalu
                            @else {{ floor($menit/60) }} jam lalu
                            @endif
                        </td>
                        <td class="py-4 px-5 text-center">
                            <button type="button"
                                onclick="showConfirm({
                                    title: 'Konfirmasi Pembayaran',
                                    desc: 'Pastikan &quot;{{ $item->nama_user }}&quot; sudah membayar Rp {{ number_format($item->total_harga, 0, ',', '.') }} tunai. Aksi ini tidak dapat dibatalkan.',
                                    iconBg: 'bg-emerald-500',
                                    action: '{{ route('operator.validasi', ['id' => $item->id]) }}',
                                    method: 'POST',
                                    btnText: 'Terima Pembayaran',
                                    btnClass: 'bg-emerald-600 hover:bg-emerald-700'
                                })"
                                class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] uppercase tracking-wider px-4 py-2 rounded-xl transition shadow-sm">
                                <x-icon name="check" class="w-3 h-3" />
                                Validasi
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <div class="flex flex-col items-center gap-2 text-slate-400">
                                <x-icon name="inbox" class="w-8 h-8 text-slate-300" />
                                <p class="font-medium text-slate-500 text-xs">Belum ada antrean yang menunggu validasi.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== LIVE MONITOR PC ===== --}}
    <div>
        <div class="flex items-center gap-2 mb-4">
            <x-icon name="signal" class="w-4 h-4 text-slate-400" />
            <h2 class="text-xs font-bold uppercase tracking-widest text-slate-500">Live Monitor Workstation</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($pcs as $pc)
            @php
                $nomMon  = strtoupper($pc->nomor_pc);
                $tipeMon = str_contains($nomMon,'VVIP') ? 'VVIP' : (str_contains($nomMon,'VIP') ? 'VIP' : 'REG');
                $isAktif = $pc->status_ketersediaan === 'Sedang Dipakai';
                $sesi    = $sesiAktif[$pc->id] ?? null;

                $endTimestamp = null;
                if ($sesi) {
                    $waktuSelesai = \Carbon\Carbon::parse($sesi->updated_at)->addHours($sesi->durasi_jam);
                    $endTimestamp = $waktuSelesai->timestamp * 1000;
                }

                $badgeMon = match($tipeMon) {
                    'VVIP' => 'bg-amber-50 border-amber-200 text-amber-700',
                    'VIP'  => 'bg-indigo-50 border-indigo-200 text-indigo-700',
                    default => 'bg-slate-100 border-slate-200 text-slate-600',
                };
                $iconMon = match($tipeMon) { 'VVIP' => 'sparkles', 'VIP' => 'star', default => 'computer' };
            @endphp

            <div class="bg-white border {{ $isAktif ? 'border-rose-200' : 'border-slate-200' }} rounded-2xl p-5 shadow-sm flex flex-col justify-between">
                {{-- Header --}}
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span class="inline-flex items-center gap-1 text-[9px] font-bold uppercase px-2 py-0.5 rounded-lg border {{ $badgeMon }} mb-2">
                            <x-icon name="{{ $iconMon }}" class="w-2.5 h-2.5" />
                            {{ $tipeMon }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900 uppercase tracking-tight">{{ $pc->nomor_pc }}</h3>
                        <p class="text-[10px] text-slate-400 font-mono mt-0.5">{{ $pc->spesifikasi }}</p>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        @if($isAktif)
                            <span class="w-2 h-2 bg-rose-500 rounded-full animate-pulse inline-block"></span>
                            <span class="text-[10px] font-bold text-rose-600 uppercase">Aktif</span>
                        @else
                            <span class="w-2 h-2 bg-emerald-500 rounded-full inline-block"></span>
                            <span class="text-[10px] font-bold text-emerald-600 uppercase">Tersedia</span>
                        @endif
                    </div>
                </div>

                {{-- Session info --}}
                @if($isAktif && $sesi)
                <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 mb-4 space-y-1.5 text-[11px]">
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Pelanggan</span>
                        <span class="font-semibold text-slate-700">{{ $sesi->nama_user }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Durasi sewa</span>
                        <span class="font-semibold text-slate-700">{{ $sesi->durasi_jam }} Jam</span>
                    </div>
                    <div class="flex justify-between items-center border-t border-slate-100 pt-1.5 mt-1.5">
                        <span class="text-slate-400 font-medium flex items-center gap-1">
                            <x-icon name="clock" class="w-3 h-3" />
                            Sisa waktu
                        </span>
                        @if($endTimestamp)
                            <span class="font-bold text-rose-600 font-mono countdown-timer" data-end="{{ $endTimestamp }}">--:--:--</span>
                        @else
                            <span class="text-slate-400">–</span>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Tarif --}}
                <div class="flex justify-between text-xs font-semibold text-slate-500 pt-3 border-t border-slate-100 mb-4">
                    <span>Tarif per jam</span>
                    <span class="text-indigo-600 font-bold">Rp {{ number_format($pc->harga_per_jam, 0, ',', '.') }}</span>
                </div>

                {{-- Action --}}
                @if($isAktif)
                    <button type="button"
                        onclick="showConfirm({
                            title: 'Hentikan Sesi {{ addslashes($pc->nomor_pc) }}?',
                            desc: 'Sesi aktif akan diakhiri dan PC akan kembali tersedia. Pastikan pelanggan sudah selesai.',
                            iconBg: 'bg-rose-500',
                            action: '{{ route('operator.hentikan', ['id_pc' => $pc->id]) }}',
                            method: 'POST',
                            btnText: 'Hentikan Sesi',
                            btnClass: 'bg-rose-600 hover:bg-rose-700'
                        })"
                        class="w-full flex items-center justify-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-[10px] uppercase tracking-wider py-2.5 rounded-xl transition">
                        <x-icon name="stop" class="w-3.5 h-3.5" />
                        Hentikan Sesi
                    </button>
                @else
                    <div class="w-full flex items-center justify-center gap-2 bg-slate-50 border border-slate-200 text-slate-400 font-semibold text-[10px] uppercase tracking-wider py-2.5 rounded-xl">
                        <x-icon name="pause" class="w-3.5 h-3.5" />
                        Standby
                    </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.countdown-timer').forEach(el => {
    const endTime = parseInt(el.dataset.end);
    if (!endTime) return;

    function tick() {
        const remaining = endTime - Date.now();
        if (remaining <= 0) {
            el.textContent = 'HABIS';
            el.classList.add('animate-pulse', 'text-slate-400');
            el.classList.remove('text-rose-600');
            return;
        }
        const h = Math.floor(remaining / 3_600_000);
        const m = Math.floor((remaining % 3_600_000) / 60_000);
        const s = Math.floor((remaining % 60_000) / 1_000);
        el.textContent = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;

        // Color transitions
        el.className = el.className.replace(/text-\w+-\d+/g, '');
        if (remaining < 300_000) {
            el.classList.add('text-rose-700', 'animate-pulse');
        } else if (remaining < 900_000) {
            el.classList.add('text-amber-600');
        } else {
            el.classList.add('text-rose-600');
        }
    }

    tick();
    setInterval(tick, 1000);
});
</script>
@endpush