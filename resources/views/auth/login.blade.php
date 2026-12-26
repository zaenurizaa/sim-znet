<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Gate - SIM-ZNET</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md p-8 rounded-3xl border border-slate-200/80 shadow-xl">
        <div class="text-center mb-8">
            <span class="inline-block bg-indigo-50 text-indigo-600 text-[10px] font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-3">Operator Gate</span>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">MASUK DASHBOARD KASIR</h1>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold rounded-xl">
                Autentikasi gagal. Periksa kembali email dan sandi Anda.
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Username / Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-3.5 px-4 focus:bg-white focus:border-indigo-600 focus:ring-0 text-slate-800">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Sandi Autentikasi</label>
                <input type="password" name="password" required class="w-full border border-slate-200 rounded-xl bg-slate-50 text-xs font-medium py-3.5 px-4 focus:bg-white focus:border-indigo-600 focus:ring-0 text-slate-800 mb-2">
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs uppercase tracking-widest py-4 rounded-xl transition shadow-md flex items-center justify-center gap-2">
                Masuk Dashboard Kasir ➜
            </button>
        </form>
    </div>

</body>
</html>