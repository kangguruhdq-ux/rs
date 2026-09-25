@extends('layouts.public')

@section('title', 'Layanan Medis & Tarif Transparan - ' . \App\Models\Setting::get('hospital_name', 'SKAGATA HOSPITAL'))

@section('content')
<!-- Header -->
<div class="bg-slate-900 text-white py-14 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-400 bg-teal-950/60 border border-teal-500/30 px-3 py-1 rounded-full">
                Standar Pelayanan Terpadu
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white mt-4 mb-3">
                Layanan Medis & Diagnostik
            </h1>
            <p class="text-slate-300 text-base leading-relaxed">
                Pelayanan kesehatan komprehensif mulai dari pemeriksaan rawat jalan, tindakan gawat darurat, perawatan intensif hingga laboratorium modern dengan transparansi tarif.
            </p>
        </div>
    </div>
</div>

<!-- Services Grid -->
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($services as $service)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:border-teal-500/50 hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 text-slate-700">
                                {{ $service->code }}
                            </span>
                            @if($service->is_emergency)
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-red-600 bg-red-50 border border-red-200 px-2 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                                    24 JAM IGD
                                </span>
                            @else
                                <span class="text-xs text-slate-500 font-medium">
                                    {{ $service->category ?? 'Layanan Klinis' }}
                                </span>
                            @endif
                        </div>

                        <h2 class="text-lg font-bold text-slate-900 mb-2">
                            {{ $service->name }}
                        </h2>

                        <p class="text-sm text-slate-600 leading-relaxed mb-6">
                            {{ $service->description ?? 'Layanan medis terstandarisasi dengan tenaga kesehatan bersertifikat dan peralatan terkalibrasi.' }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block font-medium">Biaya Dasar</span>
                            <span class="text-base font-extrabold text-slate-900 font-mono">
                                Rp {{ number_format($service->base_price, 0, ',', '.') }}
                            </span>
                        </div>
                        <a href="{{ route('public.contact') }}" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                            Informasi Layanan
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-16 bg-white rounded-2xl border border-slate-200">
                    <p class="text-slate-500">Belum ada layanan yang terdaftar saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
