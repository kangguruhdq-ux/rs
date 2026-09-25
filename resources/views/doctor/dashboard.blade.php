@extends('layouts.portal')

@section('title', 'Dashboard Dokter')
@section('page-title', 'Workstation Dokter')

@section('content')
<div class="space-y-6">
    <!-- Doctor Schedule Banner -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-teal-50 border border-teal-100 text-teal-700 flex items-center justify-center font-bold text-xl shrink-0">
                {{ mb_substr($doctor->full_name, 0, 2) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-black text-slate-900">{{ $doctor->full_name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-teal-50 text-teal-700 border border-teal-200">
                        {{ $doctor->specialization }}
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 mt-1">
                    <span>Poliklinik: <strong class="text-slate-800">{{ $doctor->clinic->name ?? 'Poliklinik' }}</strong></span>
                    <span>&bull;</span>
                    <span>SIP: <strong class="font-mono text-slate-800">{{ $doctor->license_number ?? '-' }}</strong></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 bg-slate-50 p-3.5 rounded-xl border border-slate-100 shrink-0">
            @if($todaySchedule)
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Jadwal Praktik Hari Ini</span>
                    <span class="text-sm font-bold font-mono text-slate-900">
                        {{ substr($todaySchedule->start_time, 0, 5) }} - {{ substr($todaySchedule->end_time, 0, 5) }} WIB
                    </span>
                </div>
                <div class="border-l border-slate-200 pl-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Kapasitas Kuota</span>
                    <span class="text-sm font-bold font-mono text-teal-700">{{ $todaySchedule->quota }} Pasien</span>
                </div>
            @else
                <div class="text-xs text-slate-500">
                    <span class="font-semibold block text-slate-700">Tidak ada jadwal praktik poliklinik hari ini.</span>
                    Jadwal akan aktif sesuai hari operasional Anda.
                </div>
            @endif
        </div>
    </div>

    <!-- Active Serving Patient Banner -->
    @if($currentServing)
        <div class="bg-teal-900 text-white rounded-2xl p-6 shadow-md border border-teal-800 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-teal-800/80 border border-teal-600 flex flex-col items-center justify-center shrink-0">
                    <span class="text-[10px] uppercase font-bold text-teal-300">Antrean</span>
                    <span class="text-2xl font-black font-mono text-white">{{ $currentServing->sequence }}</span>
                </div>
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-500/20 text-teal-300 border border-teal-500/40 mb-1">
                        <span class="w-2 h-2 rounded-full bg-teal-400 animate-ping"></span>
                        SEDANG DIPERIKSA (IN CONSULTATION)
                    </div>
                    <h3 class="text-xl font-bold">{{ $currentServing->appointment->patient->full_name }}</h3>
                    <p class="text-xs text-teal-200 font-mono">
                        No. RM: {{ $currentServing->appointment->patient->medical_record_number }} &bull; Keluhan: {{ Str::limit($currentServing->appointment->chief_complaint, 60) }}
                    </p>
                </div>
            </div>

            <a href="{{ route('doctor.appointments.consult', $currentServing->appointment) }}" class="px-6 py-3 rounded-xl bg-white text-teal-900 font-bold text-xs shadow-md hover:bg-teal-50 transition-colors shrink-0">
                Buka Lembar Pemeriksaan (Workstation) &rarr;
            </a>
        </div>
    @endif

    <!-- 3 Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Pendaftaran Hari Ini</span>
            <div class="text-3xl font-black font-mono text-slate-900">{{ $todayAppointments->count() }}</div>
            <p class="text-xs text-slate-500 mt-1">Pasien terjadwal di poliklinik</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Antrean Menunggu</span>
            <div class="text-3xl font-black font-mono text-amber-600">{{ $waitingQueues->count() }}</div>
            <p class="text-xs text-slate-500 mt-1">Pasien telah hadir di ruang tunggu</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Selesai Diperiksa</span>
            <div class="text-3xl font-black font-mono text-emerald-600">{{ $completedTodayCount }}</div>
            <p class="text-xs text-slate-500 mt-1">Konsultasi medis & resep tersimpan</p>
        </div>
    </div>

    <!-- 2 Column Section: Waiting Queues & Today Appointments -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Waiting Queues -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Antrean Pasien Menunggu
                    </h3>
                    <span class="text-xs font-bold font-mono px-2 py-0.5 rounded bg-slate-100 text-slate-700">
                        {{ $waitingQueues->count() }} Menunggu
                    </span>
                </div>

                @if($waitingQueues->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($waitingQueues as $q)
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-800 font-bold font-mono text-sm flex items-center justify-center shrink-0">
                                        #{{ $q->sequence }}
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">{{ $q->appointment->patient->full_name }}</div>
                                        <div class="text-[11px] text-slate-500 font-mono">RM: {{ $q->appointment->patient->medical_record_number }} &bull; Jam: {{ substr($q->appointment->appointment_time, 0, 5) }}</div>
                                    </div>
                                </div>
                                <div>
                                    <a href="{{ route('doctor.appointments.consult', $q->appointment) }}" class="px-3.5 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors">
                                        Periksa Pasien
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10 bg-slate-50 rounded-xl border border-slate-100 text-xs text-slate-500">
                        Tidak ada antrean pasien yang sedang menunggu saat ini.
                    </div>
                @endif
            </div>
        </div>

        <!-- Today Appointments List -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Daftar Pendaftaran Hari Ini
                    </h3>
                    <a href="{{ route('doctor.appointments.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Semua Janji &rarr;</a>
                </div>

                @if($todayAppointments->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($todayAppointments as $app)
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                                <div>
                                    <div class="font-bold text-slate-900">{{ $app->patient->full_name }}</div>
                                    <div class="text-[11px] text-slate-500 font-mono">
                                        Sesi: {{ substr($app->appointment_time, 0, 5) }} WIB &bull; Antrean: #{{ $app->queue_number }}
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-200 text-slate-700">
                                        {{ $app->status_label }}
                                    </span>
                                    <a href="{{ route('doctor.appointments.show', $app) }}" class="p-1 rounded border border-slate-300 hover:bg-white text-slate-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10 bg-slate-50 rounded-xl border border-slate-100 text-xs text-slate-500">
                        Belum ada reservasi pasien untuk hari ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
