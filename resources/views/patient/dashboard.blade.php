@extends('layouts.portal')

@section('title', 'Dashboard Pasien')
@section('page-title', 'Dashboard Pasien')

@section('content')
<div class="space-y-6">

    <!-- Welcome Header & Patient Summary -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-teal-50 border border-teal-100 text-teal-700 flex items-center justify-center font-bold text-xl shrink-0">
                {{ mb_substr($patient->full_name, 0, 2) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $patient->full_name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Pasien Aktif
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 mt-1">
                    <span>No. Rekam Medis (RM): <strong class="font-mono text-slate-800">{{ $patient->medical_record_number }}</strong></span>
                    <span>&bull;</span>
                    <span>Gol. Darah: <strong class="text-slate-800">{{ $patient->blood_type ?? '-' }}</strong></span>
                    <span>&bull;</span>
                    <span>NIK: <strong class="font-mono text-slate-800">{{ substr($patient->nik, 0, 6) . '******' . substr($patient->nik, -4) }}</strong></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 w-full md:w-auto">
            <a href="{{ route('patient.appointments.create') }}" class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Daftar Janji Temu
            </a>
            <a href="{{ route('patient.timeline.index') }}" class="w-full md:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                Garis Waktu Perawatan
            </a>
        </div>
    </div>

    <!-- Active Inpatient Stay Banner (If Patient is currently hospitalized) -->
    @if($activeAdmission)
        <div class="bg-gradient-to-r from-teal-800 to-slate-900 rounded-2xl p-6 text-white shadow-md border border-teal-700 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase bg-white/20 text-white backdrop-blur-xs mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Perawatan Rawat Inap Aktif
                </span>
                <h3 class="text-xl font-black">{{ $activeAdmission->bed->room->ward->name }} - Kamar {{ $activeAdmission->bed->room->room_number }} (Bed {{ $activeAdmission->bed->bed_number }})</h3>
                <p class="text-xs text-teal-200 mt-1">
                    Kelas: <span class="font-bold text-white">{{ $activeAdmission->bed->room->room_class }}</span> &bull; 
                    DPJP: <span class="font-bold text-white">{{ $activeAdmission->doctor->user->name ?? 'Dokter Spesialis' }}</span> &bull; 
                    Masuk sejak: {{ $activeAdmission->admission_date->format('d M Y - H:i') }}
                </p>
            </div>
            <a href="{{ route('patient.inpatient.show', $activeAdmission) }}" class="px-5 py-2.5 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-xs rounded-xl shadow-xs transition shrink-0">
                Buka Detail Rawat Inap &rarr;
            </a>
        </div>
    @endif

    <!-- Active Surgery Journey Banner (If patient has active/scheduled surgery) -->
    @if($activeSurgery)
        <div class="bg-gradient-to-r from-purple-900 to-indigo-950 rounded-2xl p-6 text-white shadow-md border border-purple-700 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase bg-white/20 text-white backdrop-blur-xs mb-2">
                    <span class="w-2 h-2 rounded-full bg-purple-400 animate-pulse"></span>
                    Tindakan Bedah: {{ $activeSurgery->status }}
                </span>
                <h3 class="text-xl font-black">{{ $activeSurgery->procedure_name }}</h3>
                <p class="text-xs text-purple-200 mt-1">
                    Dokter Operator: <span class="font-bold text-white">{{ $activeSurgery->doctor->user->name ?? 'Spesialis Bedah' }}</span> &bull; 
                    Jadwal: {{ $activeSurgery->proposed_date->format('d M Y') }} 
                    @if($activeSurgery->operatingRoom) ({{ $activeSurgery->operatingRoom->code }}) @endif
                </p>
            </div>
            <a href="{{ route('patient.surgeries.show', $activeSurgery) }}" class="px-5 py-2.5 bg-purple-500 hover:bg-purple-400 text-white font-bold text-xs rounded-xl shadow-xs transition shrink-0">
                Pantau Perjalanan Operasi &rarr;
            </a>
        </div>
    @endif

    <!-- Active Queue Alert (If Patient has appointment today) -->
    @if($activeQueue)
        <div class="bg-linear-to-r from-teal-900 to-slate-900 rounded-2xl p-6 text-white shadow-md relative overflow-hidden border border-teal-800">
            <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-teal-500/20 text-teal-300 border border-teal-500/40 mb-3">
                        <span class="w-2 h-2 rounded-full bg-teal-400 animate-ping"></span>
                        JADWAL KUNJUNGAN HARI INI
                    </div>
                    <h3 class="text-2xl font-bold">{{ $activeQueue->clinic->name }} &bull; {{ $activeQueue->doctor->full_name }}</h3>
                    <p class="text-sm text-slate-300 mt-1">
                        Jam Praktik: <strong class="text-white">{{ substr($activeQueue->appointment_time, 0, 5) }} WIB</strong> | Kode Booking: <strong class="font-mono text-teal-200">{{ $activeQueue->booking_code }}</strong>
                    </p>
                </div>

                <div class="flex items-center gap-6 bg-white/10 backdrop-blur-xs p-4 rounded-xl border border-white/10 shrink-0">
                    <div class="text-center">
                        <span class="text-[11px] uppercase tracking-wider text-slate-300 block font-medium">Nomor Antrean</span>
                        <span class="text-3xl font-black text-teal-300 font-mono">{{ $activeQueue->queue_number }}</span>
                    </div>

                    <div class="border-l border-white/20 pl-6 text-center">
                        <span class="text-[11px] uppercase tracking-wider text-slate-300 block font-medium">Status</span>
                        <span class="text-sm font-bold text-white uppercase block mt-1">
                            {{ $activeQueue->status_label }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Unpaid Invoices Alert -->
    @if($unpaidInvoices->isNotEmpty())
        <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-sm">Anda memiliki {{ $unpaidInvoices->count() }} tagihan yang belum dibayar</h4>
                    <p class="text-xs text-amber-700 mt-0.5">Total Tagihan Tertunda: <strong class="font-mono font-bold">Rp {{ number_format($unpaidInvoices->sum('total_amount'), 0, ',', '.') }}</strong></p>
                </div>
            </div>
            <a href="{{ route('patient.invoices.index') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs rounded-lg transition-colors shrink-0">
                Lihat Tagihan
            </a>
        </div>
    @endif

    <!-- Care Timeline Preview Widget -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Aktivitas Pelayanan Terakhir (Care Timeline)
                </h3>
                <p class="text-xs text-slate-500">Rekap riwayat klinis terintegrasi: rawat inap, operasi, dokter, resep, dan laboratorium.</p>
            </div>
            <a href="{{ route('patient.timeline.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">
                Lihat Garis Waktu Lengkap &rarr;
            </a>
        </div>

        <div class="space-y-3 text-xs">
            @forelse($timelinePreview as $item)
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-{{ $item['badge_color'] }}-100 text-{{ $item['badge_color'] }}-800">
                                {{ $item['category'] }}
                            </span>
                            <span class="font-bold text-slate-900">{{ $item['title'] }}</span>
                        </div>
                        <p class="text-slate-600 text-xs mt-1">{{ $item['description'] }}</p>
                    </div>
                    <span class="font-mono text-[11px] text-slate-400 shrink-0">
                        {{ $item['timestamp']->format('d M H:i') }}
                    </span>
                </div>
            @empty
                <div class="text-center py-6 text-xs text-slate-400">Belum ada riwayat aktivitas klinis tercatat.</div>
            @endforelse
        </div>
    </div>

    <!-- 2 Column Section: Upcoming Appointments & Recent Records -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Upcoming Appointments -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Jadwal Janji Temu Mendatang
                    </h3>
                    <a href="{{ route('patient.appointments.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Lihat Semua &rarr;</a>
                </div>

                @if($upcomingAppointments->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($upcomingAppointments as $app)
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-mono text-xs font-bold text-teal-700 bg-teal-50 px-2 py-0.5 rounded border border-teal-200">
                                            No. {{ $app->queue_number }}
                                        </span>
                                        <span class="text-xs font-semibold text-slate-800">{{ $app->clinic->name }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 font-medium">{{ $app->doctor->full_name }}</p>
                                    <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-2">
                                        <span>{{ \Carbon\Carbon::parse($app->appointment_date)->format('d M Y') }}</span>
                                        <span>&bull;</span>
                                        <span>{{ substr($app->appointment_time, 0, 5) }} WIB</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <a href="{{ route('patient.appointments.show', $app) }}" class="inline-block px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-white text-slate-700 text-xs font-semibold">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10 bg-slate-50 rounded-xl border border-slate-100">
                        <p class="text-xs text-slate-500">Tidak ada jadwal janji temu mendatang.</p>
                        <a href="{{ route('patient.appointments.create') }}" class="mt-3 inline-block text-xs font-bold text-teal-600 hover:underline">
                            Buat Janji Sekarang &rarr;
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Medical Records -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Riwayat Rekam Medis Terakhir
                    </h3>
                    <a href="{{ route('patient.medical-records.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Lihat Semua &rarr;</a>
                </div>

                @if($recentRecords->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($recentRecords as $rec)
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-4">
                                <div>
                                    <div class="text-xs font-bold text-slate-900 mb-0.5">{{ $rec->diagnosis ?? 'Pemeriksaan Rutin' }}</div>
                                    <p class="text-[11px] text-slate-500">Dokter: {{ $rec->doctor->full_name }}</p>
                                    <div class="text-[11px] text-slate-400 mt-1">
                                        Tanggal Kunjungan: {{ \Carbon\Carbon::parse($rec->visit_date)->format('d M Y') }}
                                    </div>
                                </div>
                                <a href="{{ route('patient.medical-records.show', $rec) }}" class="inline-block px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-white text-slate-700 text-xs font-semibold">
                                    Lihat Resume
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10 bg-slate-50 rounded-xl border border-slate-100">
                        <p class="text-xs text-slate-500">Belum ada riwayat rekam medis tercatat.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
