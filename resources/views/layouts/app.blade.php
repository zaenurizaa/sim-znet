<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-Znet 4 — Gaming Workspace Hub</title>
    <meta name="description" content="Sistem booking PC gaming warnet SIM-Znet 4. Pilih terminal, tentukan durasi, dan nikmati performa terbaik.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .pulse-dot { animation: pulse-dot 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse-dot { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(0.85); } }
        #toast-container > * { transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .toast-enter  { transform: translateX(110%); opacity: 0; }
        .toast-visible{ transform: translateX(0);    opacity: 1; }
        .toast-leave  { transform: translateX(110%); opacity: 0; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <div id="toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-2 pointer-events-none" aria-live="polite"></div>

    {{-- ===== HEADER ===== --}}
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-indigo-600 text-white w-9 h-9 rounded-xl flex items-center justify-center font-bold text-sm tracking-tighter shadow-md">
                    Z4
                </div>
                <div>
                    <span class="text-sm font-bold text-slate-900 tracking-tight block leading-none">SIM-ZNET 4</span>
                    <span class="text-[9px] font-semibold text-slate-400 uppercase tracking-widest block">Client Workspace</span>
                </div>
            </div>

            <nav class="flex items-center gap-4 text-xs font-semibold">
                <a href="{{ route('booking.index') }}"
                   class="flex items-center gap-1.5 text-indigo-600 hover:text-indigo-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0H3"/>
                    </svg>
                    Rental Billing
                </a>
                <span class="text-slate-200">|</span>
                <div class="flex items-center gap-1.5 bg-slate-100 text-slate-500 px-3 py-1.5 rounded-full text-[9px] font-bold uppercase tracking-wide">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full pulse-dot inline-block"></span>
                    Terminal Client Mode
                </div>
            </nav>
        </div>
    </header>

    {{-- ===== MAIN ===== --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-10">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-white border-t border-slate-200 py-5">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-3 text-[11px] font-medium text-slate-400">
            <span>&copy; 2026 SIM-Znet v4.0 — Integrated Warnet Management System</span>
            <div class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                </svg>
                <span><strong class="text-slate-500">Tips:</strong> Booking jam 22:00–06:00 untuk Harga Malam (diskon 20%)</span>
            </div>
        </div>
    </footer>

    <script>
    const toastContainer = document.getElementById('toast-container');
    function showToast(message, type = 'success') {
        const cfg = {
            success: { bg: 'bg-emerald-500', label: 'Berhasil', icon: '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' },
            error:   { bg: 'bg-rose-500',    label: 'Error',    icon: '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' },
            warning: { bg: 'bg-amber-500',   label: 'Perhatian',icon: '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>' },
            info:    { bg: 'bg-indigo-500',  label: 'Info',     icon: '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>' },
        };
        const c = cfg[type] || cfg.success;
        const el = document.createElement('div');
        el.setAttribute('role', 'alert');
        el.className = `pointer-events-auto flex items-start gap-3 px-4 py-3.5 rounded-2xl shadow-xl text-sm font-medium max-w-xs w-full toast-enter ${c.bg} text-white`;
        el.innerHTML = `
            <span class="mt-0.5">${c.icon}</span>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-[10px] uppercase tracking-wide opacity-75">${c.label}</p>
                <p class="text-xs leading-snug mt-0.5">${message}</p>
            </div>
            <button onclick="dismissToast(this)" class="shrink-0 opacity-60 hover:opacity-100 transition mt-0.5" aria-label="Tutup">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>`;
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
    </script>

    @stack('scripts')
</body>
</html>