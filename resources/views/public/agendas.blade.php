@extends('layouts.public')

@section('title', 'Agenda & Kegiatan Rumah Sakit')

@section('content')
<div class="space-y-12 pb-20">
    <!-- Hero Header -->
    <section class="bg-gradient-to-b from-teal-900 via-teal-800 to-slate-900 text-white pt-20 pb-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs font-bold uppercase tracking-widest border border-teal-500/30">
                Kalender Kegiatan Medis & Sosial
            </span>
            <h1 class="text-3xl md:text-5xl font-black tracking-tight max-w-3xl mx-auto leading-tight">
                Agenda & Kegiatan Rumah Sakit
            </h1>
            <p class="text-slate-300 text-sm md:text-base max-w-2xl mx-auto font-light leading-relaxed">
                Jadwal kegiatan donor darah PMI, pelatihan kegawatdaruratan medis (BTCLS), seminar kesehatan dokter spesialis, dan senam jantung sehat.
            </p>
        </div>
    </section>

    <!-- Filters & List -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 -mt-10 relative z-20">
        <!-- Category Filter Pills -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center gap-2">
            <a href="{{ route('public.agendas') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ empty(request('category')) ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Semua Agenda
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.agendas', ['category' => $cat]) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('category') === $cat ? 'bg-teal-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <!-- Agendas Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($agendas as $a)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="relative h-48 overflow-hidden bg-slate-100">
                            <img src="{{ $a->image_url }}" alt="{{ $a->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/95 text-teal-800 shadow-sm backdrop-blur-xs">
                                    {{ $a->category }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2 text-xs font-bold text-teal-700 font-mono">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>{{ $a->formatted_date }}</span>
                            </div>

                            <h3 class="text-base font-bold text-slate-900 group-hover:text-teal-700 transition-colors line-clamp-2">
                                <a href="{{ route('public.agendas.show', $a->slug) }}">{{ $a->title }}</a>
                            </h3>

                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                {{ $a->description }}
                            </p>

                            <div class="pt-2 space-y-1.5 text-xs text-slate-600 border-t border-slate-100">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="truncate">{{ $a->location }}</span>
                                </div>
                                @if($a->speaker)
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                                        </svg>
                                        <span class="truncate">{{ $a->speaker }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-0 border-t border-slate-50 flex items-center justify-between mt-4">
                        <span class="text-[11px] font-mono text-slate-500">
                            Kuota: <strong class="text-slate-900">{{ $a->quota }}</strong> peserta
                        </span>
                        <a href="{{ $a->registration_url ?? route('public.agendas.show', $a->slug) }}" target="_blank" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs transition-colors shadow-xs">
                            Daftar Sekarang &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-slate-400 text-xs bg-white rounded-3xl border border-slate-200">
                    Tidak ada agenda kegiatan yang sesuai dengan kategori terpilih.
                </div>
            @endforelse
        </div>

        <div class="pt-4">
            {{ $agendas->links() }}
        </div>
    </section>
</div>
@endsection
