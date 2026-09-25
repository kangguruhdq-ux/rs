@extends('layouts.public')

@section('title', 'Fasilitas & Penunjang Medis - ' . \App\Models\Setting::get('hospital_name', 'SKAGATA HOSPITAL'))

@section('content')
<!-- Header -->
<div class="bg-slate-900 text-white py-14 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-400 bg-teal-950/60 border border-teal-500/30 px-3 py-1 rounded-full">
                Sarana & Infrastruktur Modern
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white mt-4 mb-3">
                Fasilitas Medis & Ruang Perawatan
            </h1>
            <p class="text-slate-300 text-base leading-relaxed">
                Menyediakan lingkungan pemulihan yang higienis, tenang, serta didukung oleh fasilitas penunjang berstandar pengendalian infeksi rumah sakit (PPI).
            </p>
        </div>
    </div>
</div>

<!-- Facilities Grid -->
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($facilities as $facility)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 text-slate-700">
                                {{ $facility->code }}
                            </span>
                            <span class="text-xs font-medium text-slate-500 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                {{ $facility->floor_location ?? 'Gedung Medis' }}
                            </span>
                        </div>

                        <div class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-teal-50 text-teal-700 border border-teal-200/60 mb-2">
                            {{ $facility->category ?? 'Fasilitas' }}
                        </div>

                        <h2 class="text-xl font-bold text-slate-900 mb-2">
                            {{ $facility->name }}
                        </h2>

                        <p class="text-sm text-slate-600 leading-relaxed mb-6">
                            {{ $facility->description }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        @if($facility->capacity)
                            <span>Kapasitas: <strong class="text-slate-800">{{ $facility->capacity }} Unit/Bed</strong></span>
                        @else
                            <span>Kapasitas: <strong class="text-slate-800">Tersedia</strong></span>
                        @endif
                        <span class="inline-flex items-center gap-1 text-emerald-600 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Siap Layanan
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-16 bg-white rounded-2xl border border-slate-200">
                    <p class="text-slate-500">Belum ada data fasilitas yang ditambahkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
