@extends('layouts.public')

@section('title', 'Pelayanan Informasi Obat & Informasi Harga Obat')

@section('content')
<div class="space-y-12 pb-20">
    <!-- Hero Header -->
    <section class="bg-gradient-to-b from-teal-900 via-teal-800 to-slate-900 text-white pt-20 pb-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs font-bold uppercase tracking-widest border border-teal-500/30">
                Instalasi Farmasi 24 Jam
            </span>
            <h1 class="text-3xl md:text-5xl font-black tracking-tight max-w-3xl mx-auto leading-tight">
                Pelayanan Informasi Obat & Tarif Farmasi
            </h1>
            <p class="text-slate-300 text-sm md:text-base max-w-2xl mx-auto font-light leading-relaxed">
                Keterbukaan informasi obat, aturan pakai, panduan bijak antibiotik, dan perkiraan harga obat resmi di apotek rumah sakit.
            </p>
        </div>
    </section>

    <!-- Edukasi PIO (Pelayanan Informasi Obat - Inspirasi RS Bethesda) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-md space-y-3">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Bijak Gunakan Antibiotik</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Antibiotik hanya efektif melawan infeksi bakteri dan wajib dihabiskan sesuai anjuran dokter untuk mencegah bahaya resistensi kuman.
                </p>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-md space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Konsultasi Apoteker 24 Jam</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Layanan konseling obat gratis bagi pasien rawat jalan dan keluarga pasien rawat inap untuk menjamin kepatuhan dosis dan minim efek samping.
                </p>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-md space-y-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Obat Asli & Terstandar BPOM</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Seluruh perbekalan farmasi dipasok langsung dari distributor resmi bersertifikasi CDOB (Cara Distribusi Obat yang Baik) dengan rantai dingin terjaga.
                </p>
            </div>
        </div>
    </section>

    <!-- Search & Filter Katalog Obat -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('public.medicines') }}" class="flex flex-wrap items-center gap-3 flex-1">
                <div class="relative min-w-[260px] flex-1 max-w-md">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama obat, kandungan aktif, atau indikasi..." class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <select name="category" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-600 outline-hidden focus:ring-2 focus:ring-teal-500">
                    <option value="">Semua Kategori Sediaan</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">Cari Obat</button>
                @if(request('search') || request('category'))
                    <a href="{{ route('public.medicines') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">Reset</a>
                @endif
            </form>
        </div>

        <!-- Medicine Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($medicines as $m)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md bg-teal-50 text-teal-700 font-mono">
                                {{ $m->category ?? 'Tablet' }}
                            </span>
                            <span class="text-[10px] font-mono text-slate-400">
                                {{ $m->sku }}
                            </span>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm line-clamp-1">{{ $m->name }}</h4>
                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                            {{ $m->description ?? 'Sediaan farmasi resmi untuk penanganan terapi klinis sesuai resep dokter.' }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 block font-medium">Harga Resmi Eceran</span>
                            <span class="text-sm font-black text-slate-900 font-mono">
                                Rp {{ number_format($m->price, 0, ',', '.') }}
                            </span>
                            <span class="text-[10px] text-slate-400">/ {{ $m->unit ?? 'Satuan' }}</span>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Tersedia
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-slate-400 text-xs bg-white rounded-3xl border border-slate-200">
                    Tidak ditemukan data obat yang sesuai dengan pencarian Anda. Silakan hubungi petugas farmasi kami di nomor telepon sentral.
                </div>
            @endforelse
        </div>

        <div class="pt-4">
            {{ $medicines->links() }}
        </div>
    </section>
</div>
@endsection
