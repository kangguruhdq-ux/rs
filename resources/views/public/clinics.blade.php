@extends('layouts.public')

@section('title', 'Poliklinik & Spesialisasi - ' . \App\Models\Setting::get('hospital_name', 'SKAGATA HOSPITAL'))

@section('content')
<!-- Header -->
<div class="bg-slate-900 text-white py-14 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-400 bg-teal-950/60 border border-teal-500/30 px-3 py-1 rounded-full">
                Layanan Rawat Jalan
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white mt-4 mb-3">
                Poliklinik & Spesialisasi Medis
            </h1>
            <p class="text-slate-300 text-base leading-relaxed">
                Temukan layanan poli spesialis terpadu dengan dokter ahli berpengalaman, teknologi diagnostik modern, dan sistem penjadwalan antrean yang transparan.
            </p>
        </div>
    </div>
</div>

<!-- Clinics Grid -->
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($clinics as $clinic)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:border-teal-500/60 hover:shadow-md transition-all flex flex-col justify-between">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="font-mono text-xs font-bold px-2.5 py-1 rounded bg-slate-100 text-slate-700">
                                {{ $clinic->code }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $clinic->floor_location ?? 'Gedung Utama' }}
                            </span>
                        </div>

                        <h2 class="text-xl font-bold text-slate-900 mb-2">
                            {{ $clinic->name }}
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed mb-6">
                            {{ $clinic->description ?? 'Layanan konsultasi, diagnosis, dan terapi spesialis komprehensif.' }}
                        </p>

                        <!-- Active Doctors in Clinic -->
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 flex items-center justify-between">
                                <span>Dokter Praktik</span>
                                <span>{{ $clinic->doctors->count() }} Dokter</span>
                            </div>
                            @if($clinic->doctors->isNotEmpty())
                                <div class="space-y-2.5">
                                    @foreach($clinic->doctors->take(3) as $doc)
                                        <div class="flex items-center gap-3 p-2 rounded-lg bg-slate-50 border border-slate-100">
                                            <div class="w-8 h-8 rounded-full bg-teal-100 text-teal-800 flex items-center justify-center font-bold text-xs shrink-0">
                                                {{ mb_substr($doc->full_name, 0, 2) }}
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="text-xs font-semibold text-slate-900 truncate">{{ $doc->full_name }}</div>
                                                <div class="text-[11px] text-slate-500 truncate">{{ $doc->specialization }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if($clinic->doctors->count() > 3)
                                        <div class="text-[11px] text-slate-500 text-center pt-1 font-medium">
                                            + {{ $clinic->doctors->count() - 3 }} dokter lainnya
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="text-xs text-slate-400 italic bg-slate-50 p-3 rounded-lg border border-slate-100">
                                    Jadwal dokter sedang diperbarui
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 pt-0 mt-4 border-t border-slate-100">
                        <div class="flex items-center gap-3 pt-4">
                            <a href="{{ route('public.doctors', ['clinic_id' => $clinic->id]) }}" class="flex-1 text-center px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition-colors">
                                Lihat Dokter
                            </a>
                            <a href="{{ route('patient.appointments.create', ['clinic_id' => $clinic->id]) }}" class="flex-1 text-center px-4 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold transition-colors">
                                Buat Janji
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-16 bg-white rounded-2xl border border-slate-200">
                    <p class="text-slate-500">Belum ada poliklinik yang aktif saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
