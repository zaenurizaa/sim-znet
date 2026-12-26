<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-ZNET — @yield('title', 'Panel Operator')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .pulse-ring { animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse-ring { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }
        #toast-container > * { transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .toast-enter  { transform: translateX(110%); opacity: 0; }
        .toast-visible{ transform: translateX(0);    opacity: 1; }
        .toast-leave  { transform: translateX(110%); opacity: 0; }
        #confirmModalInner { transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s; }
        #confirmModal.modal-open #confirmModalInner { transform: scale(1); opacity: 1; }
        #confirmModal.modal-closed #confirmModalInner { transform: scale(0.92); opacity: 0; }
        .nav-active { background: rgba(255,255,255,0.12); }
        @media print {
            aside, header, .no-print { display: none !important; }
            main { padding: 0 !important; }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 flex min-h-screen">

    {{-- ===== TOAST CONTAINER ===== --}}
    <div id="toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-2 pointer-events-none" aria-live="polite"></div>

    {{-- ===== CONFIRMATION MODAL ===== --}}
    <div id="confirmModal" class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm hidden items-center justify-center z-50 modal-closed">
        <div id="confirmModalInner" class="bg-white rounded-3xl p-8 max-w-sm w-full mx-4 shadow-2xl scale-95 opacity-0">
            <div id="confirmIcon" class="w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-5 text-white text-2xl"></div>
            <h3 id="confirmTitle" class="text-lg font-bold text-slate-900 text-center tracking-tight"></h3>
            <p id="confirmDesc" class="text-slate-500 text-sm font-medium text-center mt-2 leading-relaxed"></p>
            <div class="flex gap-3 mt-7">
                <button type="button" onclick="closeConfirm()"
                    class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-sm py-3 rounded-xl transition">
                    Batal
                </button>
                <form id="confirmForm" method="POST" class="flex-1">
                    @csrf
                    <input id="confirmMethodInput" type="hidden" name="_method" value="">
                    <button type="submit" id="confirmBtn"
                        class="w-full font-semibold text-sm py-3 rounded-xl transition text-white">
                        Lanjutkan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== SIDEBAR ===== --}}
    @php
        $jumlahAntrean = \Illuminate\Support\Facades\DB::table('bookings')
            ->where('status_billing', 'Pending')->count();
    @endphp
    <aside class="w-64 bg-indigo-950 text-indigo-100 flex flex-col p-5 space-y-6 sticky top-0 h-screen shadow-2xl shrink-0">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-2 py-1">
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-indigo-900 font-black text-lg shadow-md shrink-0 tracking-tighter">
                ZN
            </div>
            <div>
                <span class="text-base font-bold text-white tracking-tight block leading-none">ZNET.System</span>
                <span class="text-[10px] font-semibold text-indigo-400 uppercase tracking-wider block">Operator Panel</span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 space-y-1">
            <p class="text-[9px] font-bold uppercase tracking-widest text-indigo-500 mb-3 px-3">Menu Utama</p>

            <a href="{{ route('operator.dashboard') }}"
               class="flex items-center justify-between px-3 py-2.5 {{ request()->routeIs('operator.dashboard') ? 'nav-active text-white' : 'text-indigo-300 hover:bg-white/10 hover:text-white' }} rounded-xl font-semibold transition text-sm">
                <span class="flex items-center gap-2.5">
                    <x-icon name="squares" class="w-4 h-4 shrink-0" />
                    Dashboard Shift
                </span>
                @if($jumlahAntrean > 0)
                    <span class="bg-amber-400 text-amber-900 text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center pulse-ring shrink-0">
                        {{ $jumlahAntrean > 9 ? '9+' : $jumlahAntrean }}
                    </span>
                @endif
            </a>

            <a href="{{ route('operator.pc.index') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('operator.pc.*') ? 'nav-active text-white' : 'text-indigo-300 hover:bg-white/10 hover:text-white' }} rounded-xl font-semibold transition text-sm">
                <x-icon name="cog" class="w-4 h-4 shrink-0" />
                Kelola Terminal PC
            </a>

            <a href="{{ route('operator.laporan') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('operator.laporan') ? 'nav-active text-white' : 'text-indigo-300 hover:bg-white/10 hover:text-white' }} rounded-xl font-semibold transition text-sm">
                <x-icon name="chart-bar" class="w-4 h-4 shrink-0" />
                Laporan Keuangan
            </a>

            <div class="border-t border-indigo-900/60 pt-2 mt-2">
                <p class="text-[9px] font-bold uppercase tracking-widest text-indigo-500 mb-2 px-3">Sistem</p>
                <a href="{{ route('booking.index') }}" target="_blank"
                   class="flex items-center gap-2.5 px-3 py-2.5 text-indigo-300 hover:bg-white/10 hover:text-white rounded-xl font-semibold transition text-sm">
                    <x-icon name="link-out" class="w-4 h-4 shrink-0" />
                    Lihat Halaman Client
                </a>
            </div>
        </nav>

        {{-- User info + Logout --}}
        <div class="border-t border-indigo-900/60 pt-4">
            <div class="flex items-center gap-3 mb-3 px-2">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()?->name ?? 'OP') }}&background=6366f1&color=fff&size=40"
                     class="w-9 h-9 rounded-xl shrink-0" alt="Avatar">
                <div class="min-w-0">
                    <p class="font-semibold text-white text-xs truncate">{{ Auth::user()?->name ?? 'Operator' }}</p>
                    <p class="text-[10px] text-indigo-400 font-medium">Kasir Operator</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2.5 px-3 py-2.5 text-indigo-400 hover:text-rose-300 hover:bg-rose-900/20 rounded-xl font-semibold transition text-sm text-left">
                    <x-icon name="logout" class="w-4 h-4 shrink-0" />
                    Keluar Sesi
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto">
        {{-- Top bar --}}
        <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between shrink-0 no-print">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-medium text-slate-400 mb-0.5">
                    <span>Operator Panel</span>
                    <span>›</span>
                    @hasSection('breadcrumb')
                        @yield('breadcrumb')
                    @else
                        <span class="text-slate-600">@yield('page_title', 'Dashboard')</span>
                    @endif
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">@yield('page_title', 'Dashboard Shift')</h1>
                <p class="text-slate-400 font-medium text-xs mt-0.5">@yield('page_subtitle', '')</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden md:block">
                    <p class="font-semibold text-slate-800 text-sm">{{ Auth::user()?->name ?? 'Operator' }}</p>
                    <p class="text-xs text-slate-400 font-medium">{{ now('Asia/Jakarta')->isoFormat('dddd, D MMM YYYY') }}</p>
                </div>
            </div>
        </header>

        {{-- Content area --}}
        <div class="flex-1 p-8">
            @yield('admin_content')
        </div>
    </main>

    {{-- ===== TOAST SCRIPT ===== --}}
    <script>
    const toastContainer = document.getElementById('toast-container');
    function showToast(message, type = 'success') {
        const cfg = {
            success: { bg: 'bg-emerald-500', icon: `<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`, label: 'Berhasil' },
            error:   { bg: 'bg-rose-500',    icon: `<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`, label: 'Error' },
            warning: { bg: 'bg-amber-500',   icon: `<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>`, label: 'Perhatian' },
            info:    { bg: 'bg-indigo-500',  icon: `<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>`, label: 'Info' },
        };
        const c = cfg[type] || cfg.success;
        const el = document.createElement('div');
        el.setAttribute('role', 'alert');
        el.className = `pointer-events-auto flex items-start gap-3 px-4 py-3.5 rounded-2xl shadow-xl text-sm font-medium max-w-xs w-full toast-enter ${c.bg} text-white`;
        el.innerHTML = `
            <span class="mt-0.5">${c.icon}</span>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-[11px] uppercase tracking-wide opacity-80">${c.label}</p>
                <p class="text-xs leading-snug mt-0.5">${message}</p>
            </div>
            <button onclick="dismissToast(this)" class="shrink-0 opacity-60 hover:opacity-100 transition mt-0.5" aria-label="Tutup">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        `;
        toastContainer.appendChild(el);
        requestAnimationFrame(() => requestAnimationFrame(() => {
            el.classList.remove('toast-enter');
            el.classList.add('toast-visible');
        }));
        el._timer = setTimeout(() => dismissToast(el.querySelector('button')), 5000);
    }
    function dismissToast(btn) {
        const el = btn.closest('[role="alert"]') || btn;
        if (el._timer) clearTimeout(el._timer);
        el.classList.remove('toast-visible');
        el.classList.add('toast-leave');
        setTimeout(() => el.remove(), 380);
    }
    document.addEventListener('DOMContentLoaded', () => {
        @if(session('success')) showToast(@json(session('success')), 'success'); @endif
        @if(session('error'))   showToast(@json(session('error')),   'error');   @endif
        @if(session('warning')) showToast(@json(session('warning')), 'warning'); @endif
        @if(session('info'))    showToast(@json(session('info')),    'info');    @endif
    });

    // --- Confirmation Modal ---
    function showConfirm({ title, desc, iconBg = 'bg-slate-600', action, method = 'POST', btnText = 'Ya, Lanjutkan', btnClass = 'bg-rose-600 hover:bg-rose-700' }) {
        document.getElementById('confirmTitle').textContent  = title;
        document.getElementById('confirmDesc').textContent   = desc;
        document.getElementById('confirmIcon').className     = `w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-5 text-white ${iconBg}`;
        document.getElementById('confirmBtn').textContent    = btnText;
        document.getElementById('confirmBtn').className      = `w-full font-semibold text-sm py-3 rounded-xl transition text-white ${btnClass}`;
        document.getElementById('confirmForm').action        = action;

        const mi = document.getElementById('confirmMethodInput');
        mi.value = (method !== 'POST') ? method : '';
        mi.name  = (method !== 'POST') ? '_method' : '';

        const modal = document.getElementById('confirmModal');
        modal.classList.remove('hidden', 'modal-closed');
        modal.classList.add('flex', 'modal-open');
    }

    function closeConfirm() {
        const modal = document.getElementById('confirmModal');
        modal.classList.remove('modal-open');
        modal.classList.add('modal-closed');
        setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 200);
    }
    document.getElementById('confirmModal').addEventListener('click', function(e) {
        if (e.target === this) closeConfirm();
    });
    </script>

    @stack('scripts')
</body>
</html>