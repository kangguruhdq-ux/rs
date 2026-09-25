<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Gangguan Server Internal | SKAGATA HOSPITAL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 text-slate-800 flex items-center justify-center p-6 antialiased font-sans">
    <div class="max-w-md w-full text-center space-y-6 bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-sm">
        <div class="w-16 h-16 rounded-2xl bg-red-50 text-red-600 border border-red-200 mx-auto flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        
        <div>
            <span class="inline-block px-3 py-1 text-xs font-mono font-bold uppercase tracking-wider bg-slate-100 text-slate-600 rounded-full mb-3">
                Error 500 • Internal Error
            </span>
            <h1 class="text-2xl font-bold text-slate-900">Kendala Teknis Sistem</h1>
            <p class="text-sm text-slate-500 mt-2">
                Terjadi gangguan saat memproses transaksi atau permintaan Anda. Kejadian ini telah dicatat ke dalam audit log untuk ditindaklanjuti tim teknis.
            </p>
        </div>

        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row gap-3 justify-center">
            <button onclick="window.history.back()" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-xs font-bold hover:bg-slate-50 transition-colors">
                Kembali
            </button>
            <a href="{{ url('/') }}" class="px-5 py-2.5 rounded-xl bg-teal-600 text-white text-xs font-bold hover:bg-teal-700 transition-colors shadow-xs">
                Ke Beranda Utama
            </a>
        </div>

        <div class="text-[11px] text-slate-400">
            Sistem Informasi Rumah Sakit SKAGATA HOSPITAL &copy; {{ date('Y') }}
        </div>
    </div>
</body>
</html>
