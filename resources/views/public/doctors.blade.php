@extends('layouts.public')

@section('title', 'Dokter Spesialis & Jadwal Praktik - ' . \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL'))

@section('content')
<!-- Header -->
<div class="bg-slate-900 text-white py-14 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-400 bg-teal-950/60 border border-teal-500/30 px-3 py-1 rounded-full">
                Tim Medis Profesional
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white mt-4 mb-3">
                Dokter Spesialis & Jadwal Praktik
            </h1>
            <p class="text-slate-300 text-base leading-relaxed">
                Pilih dokter spesialis sesuai kebutuhan medis Anda. Cek ketersediaan hari praktik dan buat janji temu konsultasi secara online dengan kuota terintegrasi.
            </p>
        </div>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="bg-white border-b border-slate-200 py-6 sticky top-16 z-20 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('doctors.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama dokter atau spesialisasi (cth: Jantung, Anak)..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
            </div>

            <div class="w-full sm:w-64">
                <select name="clinic_id" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden bg-white">
                    <option value="">Semua Poliklinik</option>
                    @foreach($clinics as $c)
                        <option value="{{ $c->id }}" {{ request('clinic_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm transition-colors shrink-0">
                    Filter
                </button>
                @if(request('search') || request('clinic_id'))
                    <a href="{{ route('doctors.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-600 text-sm font-medium transition-colors shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Doctor List -->
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($doctors->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center max-w-lg mx-auto">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1">Dokter Tidak Ditemukan</h3>
                <p class="text-sm text-slate-500 mb-6">Tidak ada dokter yang cocok dengan kriteria pencarian Anda.</p>
                <a href="{{ route('doctors.index') }}" class="inline-block px-4 py-2 bg-slate-100 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-200">
                    Tampilkan Semua Dokter
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($doctors as $doctor)
                    <div class="interactive-card bg-white rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between overflow-hidden">
                        <div class="p-6">
                            <!-- Avatar / Header -->
                            <div class="flex items-start gap-4 mb-4">
                                <div class="w-16 h-16 rounded-2xl overflow-hidden bg-slate-200 border border-slate-300 shadow-2xs shrink-0">
                                    <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->full_name }}" class="w-full h-full object-cover object-top">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700 mb-1">
                                        {{ $doctor->clinic->name ?? 'Poliklinik' }}
                                    </span>
                                    <h3 class="text-base font-bold text-slate-900 leading-snug truncate" title="{{ $doctor->full_name }}">
                                        {{ $doctor->full_name }}
                                    </h3>
                                    <p class="text-xs text-teal-600 font-semibold truncate">{{ $doctor->specialization }}</p>
                                </div>
                            </div>

                            <div class="text-[11px] text-slate-500 font-mono mb-4">
                                SIP: {{ $doctor->license_number ?? '-' }}
                            </div>

                            @if($doctor->motto)
                                <div class="mb-3 px-2.5 py-1.5 rounded-lg bg-amber-50/70 border-l-2 border-amber-500 text-[11px] italic text-amber-900 truncate" title="{{ $doctor->motto }}">
                                    &ldquo;{{ $doctor->motto }}&rdquo;
                                </div>
                            @endif

                            <!-- Schedules List -->
                            <div class="border-t border-slate-100 pt-3">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-2">Jadwal Praktik</span>
                                @php
                                    $activeSchedules = $doctor->schedules->where('status', 'ACTIVE');
                                @endphp
                                @if($activeSchedules->isNotEmpty())
                                    <div class="space-y-1.5">
                                        @foreach($activeSchedules as $sch)
                                            <div class="flex items-center justify-between text-xs py-1 px-2 rounded bg-slate-50 border border-slate-100">
                                                <span class="font-medium text-slate-700">{{ $sch->day_name }}</span>
                                                <span class="font-mono text-slate-600 text-[11px]">
                                                    {{ substr($sch->start_time, 0, 5) }} - {{ substr($sch->end_time, 0, 5) }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-xs text-slate-400 italic py-1">
                                        Jadwal belum tersedia
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="p-6 pt-0 border-t border-slate-100">
                            <div class="pt-4 grid grid-cols-2 gap-2">
                                <a href="{{ route('doctors.show', $doctor) }}" class="flex items-center justify-center gap-1 px-3 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-bold transition-colors">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Detail
                                </a>
                                <a href="{{ route('patient.appointments.create', ['doctor_id' => $doctor->id, 'clinic_id' => $doctor->clinic_id]) }}" class="flex items-center justify-center gap-1 px-3 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition-colors shadow-2xs">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Daftar Antrean
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $doctors->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
