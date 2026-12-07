@extends('layouts.public')

@section('title', 'Rekanan Asuransi & BPJS Kesehatan')

@section('content')
<div class="space-y-12 pb-20">
    <!-- Hero Header -->
    <section class="bg-gradient-to-b from-teal-900 via-teal-800 to-slate-900 text-white pt-20 pb-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs font-bold uppercase tracking-widest border border-teal-500/30">
                Jaringan Penjamin Kesehatan
            </span>
            <h1 class="text-3xl md:text-5xl font-black tracking-tight max-w-3xl mx-auto leading-tight">
                Rekanan Asuransi & Korporasi
            </h1>
            <p class="text-slate-300 text-sm md:text-base max-w-2xl mx-auto font-light leading-relaxed">
                NEOS HOSPITAL bekerjasama dengan BPJS Kesehatan, BPJS Ketenagakerjaan, dan puluhan perusahaan asuransi swasta terkemuka dengan sistem klaim cashless.
            </p>
        </div>
    </section>

    <!-- Partners Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20 space-y-8">
        <!-- Filter Tabs -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center gap-2">
            <a href="{{ route('public.partners') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ empty(request('type')) ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Semua Mitra
            </a>
            <a href="{{ route('public.partners', ['type' => 'BPJS']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('type') === 'BPJS' ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                BPJS (Kesehatan & Ketenagakerjaan)
            </a>
            <a href="{{ route('public.partners', ['type' => 'ASURANSI']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('type') === 'ASURANSI' ? 'bg-teal-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Asuransi Swasta & TPA
            </a>
            <a href="{{ route('public.partners', ['type' => 'KORPORASI']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('type') === 'KORPORASI' ? 'bg-blue-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Korporasi & Perusahaan
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($partners as $p)
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs hover:shadow-lg transition-all flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $p->type === 'BPJS' ? 'bg-emerald-50 text-emerald-700' : 'bg-teal-50 text-teal-700' }}">
                                {{ $p->type }}
                            </span>
                            <span class="text-xs font-mono text-slate-400">
                                {{ $p->claim_system }}
                            </span>
                        </div>

                        <h3 class="text-base font-black text-slate-900">{{ $p->name }}</h3>

                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                            {{ $p->description ?? 'Layanan penjaminan biaya medis rawat jalan dan rawat inap sesuai polis peserta.' }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <div class="font-mono text-slate-500">
                            Hotline: <strong class="text-slate-900">{{ $p->contact_number ?? '-' }}</strong>
                        </div>
                        @if($p->website)
                            <a href="{{ $p->website }}" target="_blank" class="text-teal-700 hover:underline font-bold">
                                Web Resmi &rarr;
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-slate-400 text-xs bg-white rounded-3xl border border-slate-200">
                    Belum ada data mitra asuransi untuk kategori ini.
                </div>
            @endforelse
        </div>

        <div class="pt-4">
            {{ $partners->links() }}
        </div>
    </section>
</div>
@endsection
