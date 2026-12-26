@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    {{-- Header Section --}}
    <div class="bg-indigo-600 rounded-3xl p-8 md:p-12 text-white relative overflow-hidden shadow-xl">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-indigo-900/40 rounded-full blur-2xl translate-y-1/3 -translate-x-1/3"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 bg-indigo-900/50 backdrop-blur-sm border border-indigo-400/30 text-indigo-100 text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded-full mb-4">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                    Terminal Client v4.0
                </div>
                <h1 class="text-3xl md:text-4xl font-black tracking-tight mb-2">Mulai Sesi Gaming</h1>
                <p class="text-indigo-200 font-medium text-sm md:text-base max-w-lg leading-relaxed">
                    Pilih terminal PC yang tersedia, tentukan durasi billing, dan dapatkan performa maksimal untuk game kompetitif maupun AAA favoritmu.
                </p>
            </div>
            <div class="shrink-0 w-24 h-24 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 flex items-center justify-center hidden md:flex shadow-inner">
                <svg class="w-12 h-12 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.25 9.75L16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0020.25 18V6A2.25 2.25 0 0018 3.75H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25z" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Main Form / Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- LEFT COLUMN: Unit Selection --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">Ketersediaan Unit</h2>
                    <p class="text-[11px] font-medium text-slate-500 uppercase tracking-widest mt-0.5">Pilih workstation untuk mulai</p>
                </div>
                
                {{-- Filter Section --}}
                <div class="flex items-center gap-2">
                    <select id="filterTipe" onchange="filterPC()" class="border border-slate-200 rounded-xl bg-white text-xs font-semibold py-2 px-3 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                        <option value="ALL">Semua Tipe</option>
                        <option value="VVIP">VVIP</option>
                        <option value="VIP">VIP</option>
                        <option value="REG">REG</option>
                    </select>
                    <select id="filterStatus" onchange="filterPC()" class="border border-slate-200 rounded-xl bg-white text-xs font-semibold py-2 px-3 focus:border-indigo-500 focus:outline-none transition shadow-sm">
                        <option value="ALL">Semua Status</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Dipakai">Penuh / Dipakai</option>
                    </select>
                </div>
            </div>

            <div id="pc-grid" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($pcs as $pc)
                    @php
                        $isTersedia = $pc->status_ketersediaan === 'Tersedia';
                        $nomUpper   = strtoupper($pc->nomor_pc);
                        $tipe       = str_contains($nomUpper,'VVIP') ? 'VVIP' : (str_contains($nomUpper,'VIP') ? 'VIP' : 'REG');

                        $borderClass = $isTersedia ? 'border-emerald-200 hover:border-emerald-500 hover:shadow-md' : 'border-rose-200 opacity-60';
                        $bgClass     = $isTersedia ? 'bg-white cursor-pointer' : 'bg-rose-50 cursor-not-allowed';

                        $badge = match($tipe) {
                            'VVIP' => 'bg-amber-100 text-amber-700 border-amber-200',
                            'VIP'  => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                        $iconName = match($tipe) { 'VVIP' => 'sparkles', 'VIP' => 'star', default => 'computer' };
                    @endphp

                    <div class="pc-card relative transition-all duration-200 {{ $borderClass }} {{ $bgClass }} border-2 rounded-2xl p-5"
                         data-tipe="{{ $tipe }}" data-status="{{ $isTersedia ? 'Tersedia' : 'Dipakai' }}"
                         @if($isTersedia) onclick="pilihPc({{ $pc->id }}, '{{ $pc->nomor_pc }}', {{ $pc->harga_per_jam }}, this)" @endif>

                        {{-- Selection Indicator --}}
                        <div id="check-{{ $pc->id }}" class="hidden absolute top-4 right-4 bg-emerald-500 text-white p-1 rounded-full shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>

                        <div class="flex flex-col h-full justify-between gap-4">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-base font-bold text-slate-900 uppercase tracking-tight">{{ $pc->nomor_pc }}</h3>
                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold uppercase mt-1 px-1.5 py-0.5 rounded border {{ $badge }}">
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            @if($iconName === 'sparkles')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                                            @elseif($iconName === 'star')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0H3" />
                                            @endif
                                        </svg>
                                        {{ $tipe }}
                                    </span>
                                </div>
                                @if(!$isTersedia)
                                    <span class="text-[10px] font-bold text-rose-500 bg-rose-100 border border-rose-200 px-2 py-0.5 rounded uppercase">Dipakai</span>
                                @else
                                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-100 border border-emerald-200 px-2 py-0.5 rounded uppercase">Tersedia</span>
                                @endif
                            </div>

                            <div>
                                <p class="text-[11px] font-mono text-slate-500 leading-snug">{{ $pc->spesifikasi }}</p>
                                <div class="mt-3 pt-3 border-t {{ $isTersedia ? 'border-slate-100' : 'border-rose-100' }} flex justify-between items-end">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Tarif Sewa</span>
                                    <span class="font-black text-indigo-600 text-sm">Rp {{ number_format($pc->harga_per_jam, 0, ',', '.') }}<span class="text-[10px] font-medium text-slate-400">/jam</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-10 text-center">
                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        <h3 class="text-sm font-bold text-slate-700">Tidak ada PC tersedia</h3>
                        <p class="text-xs text-slate-500 mt-1">Semua unit sedang digunakan. Silakan tunggu beberapa saat.</p>
                    </div>
                @endforelse
            </div>
            
            {{-- Empty State for Filter --}}
            <div id="empty-state" class="hidden col-span-full bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-10 text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                <h3 class="text-sm font-bold text-slate-700">Tidak ada PC yang sesuai filter</h3>
                <p class="text-xs text-slate-500 mt-1">Ubah filter tipe atau status untuk melihat unit lain.</p>
            </div>
        </div>

        {{-- RIGHT COLUMN: Booking Form --}}
        <div class="lg:col-span-4">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-6 sticky top-24">
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-8 h-8 bg-indigo-50 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Detail Billing</h2>
                </div>

                <form action="{{ route('booking.store') }}" method="POST" id="bookingForm" class="space-y-5">
                    @csrf
                    <input type="hidden" name="pc_id" id="pc_id" required>
                    <input type="hidden" id="harga_per_jam_input">

                    {{-- PC Terpilih (Display & Undo Action) --}}
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">Unit Terpilih</label>
                        <div id="pc_display_container" class="w-full border-2 border-dashed border-slate-200 rounded-xl bg-slate-50 flex items-center justify-center p-1 transition-all">
                            <div id="pc_display" class="text-slate-400 font-medium py-2 px-3 text-xs text-center w-full">
                                Belum ada unit yang dipilih
                            </div>
                            <button type="button" id="btn_undo" onclick="batalPilihPc()" class="hidden shrink-0 bg-slate-200 hover:bg-rose-100 text-slate-500 hover:text-rose-600 rounded-lg p-1.5 mr-1 transition" title="Batalkan pilihan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    {{-- Nama --}}
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nama_user" required maxlength="50" placeholder="Masukkan nama..."
                               class="w-full border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-3 px-4 focus:bg-white focus:border-indigo-500 focus:outline-none transition">
                    </div>

                    {{-- Durasi --}}
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">
                            Durasi Sewa <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="durasi_jam" id="durasi_jam" required onchange="hitungTotal()"
                                    class="w-full border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-3 pl-4 pr-10 appearance-none focus:bg-white focus:border-indigo-500 focus:outline-none transition">
                                <option value="" disabled selected>Pilih durasi...</option>
                                @for($i=1; $i<=12; $i++)
                                    <option value="{{ $i }}">{{ $i }} Jam</option>
                                @endfor
                            </select>
                            <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    {{-- Total --}}
                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex items-end justify-between mb-4">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pembayaran</span>
                            <div class="text-right">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Rp</span>
                                <span id="total_harga_display" class="text-2xl font-black text-indigo-600">0</span>
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-400 font-medium mb-4 flex items-start gap-1.5 leading-snug">
                            <svg class="w-3.5 h-3.5 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Pembayaran dilakukan secara tunai di kasir setelah klik proses.
                        </p>
                        <button type="button" onclick="submitBooking()"
                                class="w-full flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs uppercase tracking-widest py-3.5 rounded-xl transition shadow-lg shadow-indigo-200">
                            Proses Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let selectedCard = null;

    function pilihPc(id, nomor_pc, harga_per_jam, element) {
        // Reset old selection
        if(selectedCard) {
            selectedCard.classList.remove('border-emerald-500', 'shadow-md', 'ring-4', 'ring-emerald-500/20');
            selectedCard.classList.add('border-emerald-200');
            const oldCheck = selectedCard.querySelector('div[id^="check-"]');
            if(oldCheck) oldCheck.classList.add('hidden');
        }

        // Apply new selection
        selectedCard = element;
        selectedCard.classList.remove('border-emerald-200');
        selectedCard.classList.add('border-emerald-500', 'shadow-md', 'ring-4', 'ring-emerald-500/20');
        const newCheck = selectedCard.querySelector('div[id^="check-"]');
        if(newCheck) newCheck.classList.remove('hidden');

        // Update form inputs
        document.getElementById('pc_id').value = id;
        document.getElementById('harga_per_jam_input').value = harga_per_jam;

        // Update display
        const displayContainer = document.getElementById('pc_display_container');
        const display = document.getElementById('pc_display');
        const btnUndo = document.getElementById('btn_undo');
        
        displayContainer.classList.remove('border-dashed');
        displayContainer.classList.add('border-solid', 'border-indigo-200', 'bg-indigo-50');
        display.classList.remove('text-slate-400');
        display.classList.add('text-indigo-700', 'font-bold');
        
        display.textContent = nomor_pc;
        btnUndo.classList.remove('hidden');

        hitungTotal();
    }
    
    function batalPilihPc() {
        if(selectedCard) {
            selectedCard.classList.remove('border-emerald-500', 'shadow-md', 'ring-4', 'ring-emerald-500/20');
            selectedCard.classList.add('border-emerald-200');
            const oldCheck = selectedCard.querySelector('div[id^="check-"]');
            if(oldCheck) oldCheck.classList.add('hidden');
            selectedCard = null;
        }

        // Reset form inputs
        document.getElementById('pc_id').value = '';
        document.getElementById('harga_per_jam_input').value = '';

        // Reset display
        const displayContainer = document.getElementById('pc_display_container');
        const display = document.getElementById('pc_display');
        const btnUndo = document.getElementById('btn_undo');
        
        displayContainer.classList.add('border-dashed');
        displayContainer.classList.remove('border-solid', 'border-indigo-200', 'bg-indigo-50');
        display.classList.add('text-slate-400');
        display.classList.remove('text-indigo-700', 'font-bold');
        
        display.textContent = 'Belum ada unit yang dipilih';
        btnUndo.classList.add('hidden');

        hitungTotal();
    }

    function hitungTotal() {
        const harga = document.getElementById('harga_per_jam_input').value;
        const durasi = document.getElementById('durasi_jam').value;
        const display = document.getElementById('total_harga_display');

        if(harga && durasi) {
            const total = parseInt(harga) * parseInt(durasi);
            display.textContent = total.toLocaleString('id-ID');
            display.classList.add('animate-pulse');
            setTimeout(() => display.classList.remove('animate-pulse'), 300);
        } else {
            display.textContent = '0';
        }
    }
    
    function filterPC() {
        const tipe = document.getElementById('filterTipe').value;
        const status = document.getElementById('filterStatus').value;
        const cards = document.querySelectorAll('.pc-card');
        let visibleCount = 0;
        
        cards.forEach(card => {
            const cardTipe = card.getAttribute('data-tipe');
            const cardStatus = card.getAttribute('data-status');
            
            const matchTipe = tipe === 'ALL' || cardTipe === tipe;
            const matchStatus = status === 'ALL' || cardStatus === status;
            
            if (matchTipe && matchStatus) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        const emptyState = document.getElementById('empty-state');
        if (visibleCount === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }

    function submitBooking() {
        const form = document.getElementById('bookingForm');
        const pcId = document.getElementById('pc_id').value;
        const durasi = document.getElementById('durasi_jam').value;
        const nama = form.querySelector('input[name="nama_user"]').value.trim();

        if(!pcId) {
            showToast('Silakan pilih Terminal PC terlebih dahulu dari daftar di sebelah kiri.', 'warning');
            return;
        }
        if(!nama) {
            showToast('Nama pelanggan wajib diisi.', 'warning');
            return;
        }
        if(!durasi) {
            showToast('Durasi sewa wajib dipilih.', 'warning');
            return;
        }

        form.submit();
    }
</script>
@endpush
@endsection