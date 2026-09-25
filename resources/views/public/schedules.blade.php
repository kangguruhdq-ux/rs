@extends('layouts.public')

@section('title', 'Jadwal Dokter Praktik - ' . \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL'))

@section('content')
<div class="space-y-16 py-10">
    {{-- Header Banner --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-slate-900 via-teal-950 to-slate-900 rounded-3xl p-8 md:p-12 text-white relative overflow-hidden shadow-xl reveal-on-scroll">
            <div class="relative z-10 max-w-3xl space-y-4">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-teal-500/20 text-teal-300 border border-teal-500/30">
                    Jadwal Praktik Dokter Terpadu
                </span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight leading-tight">
                    Jadwal Dokter Spesialis & Poliklinik
                </h1>
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                    Cari jadwal konsultasi dokter spesialis kami berdasarkan hari praktik atau poliklinik pilihan Anda. Reservasikan nomor antrean Anda secara online sebelum berkunjung ke rumah sakit.
                </p>
                <div class="pt-2">
                    <a href="{{ route('patient.appointments.create') }}" class="px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-500 text-white font-bold text-xs uppercase tracking-wider transition-colors inline-flex items-center gap-2 shadow-md">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Daftar Janji Temu Sekarang</span>
                    </a>
                </div>
            </div>
            <div class="absolute -right-16 -bottom-16 w-80 h-80 rounded-full bg-teal-500/10 blur-3xl pointer-events-none"></div>
        </div>
    </section>

    {{-- Filter Days & Clinic --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4 reveal-on-scroll">
            {{-- Day Pills --}}
            <div class="space-y-2">
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Pilih Hari Praktik:</span>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('public.schedules', array_merge(request()->except('day'))) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ empty(request('day')) ? 'bg-teal-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Semua Hari
                    </a>
                    @foreach($dayNames as $dNum => $dName)
                        <a href="{{ route('public.schedules', array_merge(request()->except('day'), ['day' => $dNum])) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('day') == $dNum ? 'bg-teal-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            {{ $dName }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Clinic Dropdown Filter --}}
            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-3">
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Poliklinik:</span>
                <div class="flex-1 max-w-xs">
                    <form method="GET" action="{{ route('public.schedules') }}">
                        @if(request('day'))
                            <input type="hidden" name="day" value="{{ request('day') }}">
                        @endif
                        <select name="clinic_id" onchange="this.form.submit()" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs bg-white focus:ring-2 focus:ring-teal-500 outline-hidden">
                            <option value="">Semua Poliklinik</option>
                            @foreach($clinics as $c)
                                <option value="{{ $c->id }}" {{ request('clinic_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @if(request('day') || request('clinic_id'))
                    <a href="{{ route('public.schedules') }}" class="px-3.5 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 rounded-xl text-xs font-semibold transition-colors">
                        Reset Filter
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Schedules Table / Grid --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($schedules->isEmpty())
            <div class="p-12 text-center text-slate-400 text-sm bg-white rounded-2xl border border-slate-200">
                Tidak ada jadwal dokter praktik pada filter yang dipilih. Silakan pilih hari atau poliklinik lain.
            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs reveal-on-scroll">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Dokter & Spesialisasi</th>
                                <th class="px-6 py-4">Poliklinik</th>
                                <th class="px-6 py-4 text-center">Hari Praktik</th>
                                <th class="px-6 py-4 text-center">Jam Praktik (WIB)</th>
                                <th class="px-6 py-4 text-center">Kuota Harian</th>
                                <th class="px-6 py-4 text-right">Pendaftaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($schedules as $sched)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($sched->doctor->photo_url)
                                                <img src="{{ $sched->doctor->photo_url }}" alt="{{ $sched->doctor->full_name }}" class="w-11 h-11 rounded-full object-cover shrink-0 border border-slate-200">
                                            @else
                                                <div class="w-11 h-11 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-sm shrink-0 border border-teal-200">
                                                    {{ strtoupper(substr($sched->doctor->full_name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-bold text-slate-900 leading-tight">{{ $sched->doctor->full_name }}</div>
                                                <div class="text-xs text-teal-700 font-medium mt-0.5">{{ $sched->doctor->specialization }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-block px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ $sched->clinic->name ?? $sched->doctor->clinic->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-800 border border-teal-200">
                                            {{ $dayNames[$sched->day_of_week] ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap font-mono text-xs font-bold text-slate-800">
                                        {{ substr($sched->start_time, 0, 5) }} - {{ substr($sched->end_time, 0, 5) }}
                                    </td>
                                    <td class="px-6 py-4 text-center whitespace-nowrap font-mono text-xs text-slate-600">
                                        Maks. {{ $sched->quota }} pasien
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="{{ route('patient.appointments.create', ['doctor_id' => $sched->doctor_id, 'clinic_id' => $sched->clinic_id]) }}" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs transition-colors inline-flex items-center gap-1.5 shadow-2xs">
                                            <span>Janji Temu</span>
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
</div>
@endsection
