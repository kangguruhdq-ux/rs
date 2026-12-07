@extends('layouts.portal')

@section('title', 'Admin Dashboard')
@section('page-title', 'Pusat Kendali Operasional Rumah Sakit')

@section('content')
<div class="space-y-6">

    <!-- Header Summary & Quick Action Trigger -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-xl font-black text-slate-900">Dashboard Operasional & Manajemen Sistem</h2>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live Data
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Monitoring menyeluruh alur pasien, keterisian kamar inap, bedah & operasi, serta aktivitas pelayanan medis.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.patients.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                + Pasien Baru
            </a>
            <a href="{{ route('admin.surgeries.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                Jadwal Operasi
            </a>
            <span class="text-xs font-mono text-slate-400 bg-slate-50 border border-slate-200 px-3 py-2 rounded-xl">
                {{ now()->isoFormat('D MMM Y - HH:mm') }} WIB
            </span>
        </div>
    </div>

    <!-- Operational Alert Center (Section I) -->
    @if($alerts->isNotEmpty())
        <div class="space-y-2.5">
            @foreach($alerts as $alert)
                <div class="rounded-xl border p-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-3 shadow-xs
                    {{ $alert['severity'] === 'CRITICAL' ? 'bg-rose-50 border-rose-200 text-rose-900' : ($alert['severity'] === 'WARNING' ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-sky-50 border-sky-200 text-sky-900') }}">
                    <div class="flex items-start gap-3">
                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-md text-white shrink-0 mt-0.5
                            {{ $alert['severity'] === 'CRITICAL' ? 'bg-rose-600' : ($alert['severity'] === 'WARNING' ? 'bg-amber-600' : 'bg-sky-600') }}">
                            {{ $alert['badge'] }}
                        </span>
                        <div>
                            <span class="text-xs font-bold">{{ $alert['source'] }}:</span>
                            <span class="text-xs">{{ $alert['description'] }}</span>
                            <span class="text-[10px] opacity-75 ml-1">({{ $alert['timestamp'] }} WIB)</span>
                        </div>
                    </div>
                    @if(!empty($alert['link']))
                        <a href="{{ $alert['link'] }}" class="text-xs font-semibold underline hover:no-underline shrink-0">
                            {{ $alert['link_text'] }} &rarr;
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <!-- A. EXECUTIVE OVERVIEW METRICS (Real Database Data) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- 1. Pasien Hari Ini -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Pasien Hari Ini</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ number_format($totalPatientsToday) }}</div>
            <div class="text-[11px] text-slate-500 mt-1 flex justify-between">
                <span>Baru: <b>{{ $newRegistrationsToday }}</b></span>
                <span>Poli: <b>{{ $outpatientToday }}</b></span>
            </div>
        </div>

        <!-- 2. Rawat Inap Aktif -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Rawat Inap Aktif</span>
            <div class="text-2xl font-black font-mono text-indigo-600">{{ number_format($activeInpatient) }}</div>
            <a href="{{ route('admin.inpatient.index') }}" class="text-[11px] text-teal-600 hover:underline mt-1 inline-block">
                Bed: {{ $occupiedBeds }}/{{ $totalBeds }} ({{ $occupancyRate }}%)
            </a>
        </div>

        <!-- 3. Bed Tersedia -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Tempat Tidur Kosong</span>
            <div class="text-2xl font-black font-mono text-emerald-600">{{ number_format($availableBeds) }}</div>
            <div class="text-[11px] text-slate-500 mt-1 flex justify-between">
                <span>Rsv: <b>{{ $reservedBeds }}</b></span>
                <span>Maint: <b>{{ $maintenanceBeds }}</b></span>
            </div>
        </div>

        <!-- 4. Operasi Hari Ini -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Operasi Hari Ini</span>
            <div class="text-2xl font-black font-mono text-purple-600">{{ number_format($surgeriesToday) }}</div>
            <div class="text-[11px] text-slate-500 mt-1 flex justify-between">
                <span class="text-amber-600 font-semibold">Aktif: {{ $surgeriesInProgress }}</span>
                <span class="text-emerald-600 font-semibold">Done: {{ $surgeriesCompletedToday }}</span>
            </div>
        </div>

        <!-- 5. Admisi & Discharge -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Admisi / Pulang</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ $admissionsToday }} <span class="text-xs font-normal text-slate-400">/</span> {{ $dischargesToday }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">Hari ini (Rencana: {{ $plannedDischarge }})</span>
        </div>

        <!-- 6. Visite Dokter Hari Ini -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Visite Dokter</span>
            <div class="text-2xl font-black font-mono text-teal-600">{{ number_format($doctorVisitsToday) }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">Catatan SOAP terdata</span>
        </div>
    </div>

    <!-- H. PATIENT FLOW VISUALIZATION -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Alur Pelayanan Pasien Hari Ini (Patient Flow)</h3>
                <p class="text-[11px] text-slate-500">Distribusi pergerakan pasien dari registrasi hingga rawat inap dan pemulangan.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500 font-mono">{{ $today }}</span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-center">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">1. Registrasi</div>
                <div class="text-xl font-black font-mono text-slate-800 mt-1">{{ $patientFlow['registration'] }}</div>
                <div class="text-[10px] text-slate-500 mt-0.5">Pasien Masuk</div>
            </div>

            <div class="p-3 rounded-xl bg-sky-50/60 border border-sky-200 text-center">
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-600">2. Rawat Jalan</div>
                <div class="text-xl font-black font-mono text-sky-800 mt-1">{{ $patientFlow['outpatient'] }}</div>
                <div class="text-[10px] text-sky-600 mt-0.5">Poliklinik</div>
            </div>

            <div class="p-3 rounded-xl bg-rose-50/60 border border-rose-200 text-center">
                <div class="text-[10px] font-bold uppercase tracking-wider text-rose-600">3. Gawat Darurat</div>
                <div class="text-xl font-black font-mono text-rose-800 mt-1">{{ $patientFlow['emergency'] }}</div>
                <div class="text-[10px] text-rose-600 mt-0.5">IGD Triase</div>
            </div>

            <div class="p-3 rounded-xl bg-indigo-50/60 border border-indigo-200 text-center">
                <div class="text-[10px] font-bold uppercase tracking-wider text-indigo-600">4. Admisi Baru</div>
                <div class="text-xl font-black font-mono text-indigo-800 mt-1">{{ $patientFlow['admissions'] }}</div>
                <div class="text-[10px] text-indigo-600 mt-0.5">Masuk Hari Ini</div>
            </div>

            <div class="p-3 rounded-xl bg-purple-50/60 border border-purple-200 text-center">
                <div class="text-[10px] font-bold uppercase tracking-wider text-purple-600">5. Rawat Inap</div>
                <div class="text-xl font-black font-mono text-purple-800 mt-1">{{ $patientFlow['inpatient'] }}</div>
                <div class="text-[10px] text-purple-600 mt-0.5">Pasien di Bangsal</div>
            </div>

            <div class="p-3 rounded-xl bg-emerald-50/60 border border-emerald-200 text-center">
                <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">6. Pasien Pulang</div>
                <div class="text-xl font-black font-mono text-emerald-800 mt-1">{{ $patientFlow['discharge'] }}</div>
                <div class="text-[10px] text-emerald-600 mt-0.5">Discharge Resume</div>
            </div>
        </div>
    </div>

    <!-- MAIN OPERATIONAL GRID: Left Inpatient & Bed, Right Surgery & OR -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- SECTION B & C: INPATIENT & BED MANAGEMENT -->
        <div class="space-y-6">
            <!-- Ward Occupancy Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Monitoring Kapasitas Bangsal (Wards)</h3>
                        <p class="text-xs text-slate-500">Tingkat hunian tempat tidur real-time per instalasi rawat inap.</p>
                    </div>
                    <a href="{{ route('admin.inpatient.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">
                        Kelola Bed & Kamar &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                                <th class="py-3 px-4">Nama Bangsal / Ward</th>
                                <th class="py-3 px-3 text-center">Terisi</th>
                                <th class="py-3 px-3 text-center">Tersedia</th>
                                <th class="py-3 px-3 text-center">Kapasitas</th>
                                <th class="py-3 px-4 text-right">Okupansi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($wards as $w)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3 px-4 font-semibold text-slate-800">
                                        {{ $w['name'] }}
                                        <span class="text-[10px] text-slate-400 block font-normal">Kebijakan: {{ $w['gender_policy'] }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-center font-mono font-bold text-slate-900">{{ $w['occupied'] }}</td>
                                    <td class="py-3 px-3 text-center font-mono font-bold text-emerald-600">{{ $w['available'] }}</td>
                                    <td class="py-3 px-3 text-center font-mono text-slate-500">{{ $w['capacity'] }}</td>
                                    <td class="py-3 px-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <span class="font-mono font-semibold {{ $w['occupancy_rate'] >= 85 ? 'text-rose-600' : 'text-slate-700' }}">{{ $w['occupancy_rate'] }}%</span>
                                            <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                <div class="h-1.5 rounded-full {{ $w['occupancy_rate'] >= 85 ? 'bg-rose-500' : ($w['occupancy_rate'] >= 60 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ min(100, $w['occupancy_rate']) }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-slate-400">Belum ada data bangsal rawat inap terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500">Total Tempat Tidur Rumah Sakit: <b class="font-mono text-slate-800">{{ $totalBeds }}</b></span>
                    <a href="{{ route('admin.inpatient.index') }}" class="font-semibold text-teal-600 hover:underline">
                        Buka Manajemen Rawat Inap &rarr;
                    </a>
                </div>
            </div>

            <!-- G. Doctor Visit Activity Summary -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Aktivitas Visite Dokter Rawat Inap</h3>
                        <p class="text-xs text-slate-500">Log operasional kunjungan dokter tanpa mengekspos rekam medis rahasia.</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 bg-teal-50 text-teal-700 rounded-full border border-teal-200">
                        {{ $doctorVisitsToday }} Visite Hari Ini
                    </span>
                </div>

                <div class="space-y-2.5">
                    @forelse($recentDoctorVisits as $visit)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-[11px] shrink-0">
                                    SOAP
                                </span>
                                <div>
                                    <div class="font-semibold text-slate-800">{{ $visit->doctor->user->name ?? 'Dokter Spesialis' }}</div>
                                    <div class="text-[11px] text-slate-500">
                                        Pasien: <span class="font-medium text-slate-700">{{ $visit->admission->patient->full_name ?? '-' }}</span> (Bed: {{ $visit->admission->bed->bed_number ?? '-' }})
                                    </div>
                                </div>
                            </div>
                            <div class="text-right font-mono text-[11px] text-slate-400">
                                {{ \Carbon\Carbon::parse($visit->visit_datetime)->format('H:i') }} WIB
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-xs text-slate-400">Belum ada kunjungan visite dokter tercatat hari ini.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- SECTION D & E: SURGERY & OPERATING ROOMS -->
        <div class="space-y-6">
            <!-- Operating Room Availability & Warnings -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Status Kamar Operasi (Operating Rooms)</h3>
                        <p class="text-xs text-slate-500">Ketersediaan fasilitas bedah sentral & deteksi anti-bentrok jadwal.</p>
                    </div>
                    <a href="{{ route('admin.operating-rooms.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">
                        Master Kamar Bedah &rarr;
                    </a>
                </div>

                <!-- Overlap Schedule Warnings if any detected -->
                @if(count($orConflicts) > 0)
                    <div class="mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800">
                        <div class="font-bold flex items-center gap-1.5 text-rose-900">
                            <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Peringatan Konflik Jadwal Kamar Operasi!
                        </div>
                        <ul class="list-disc pl-5 mt-1 space-y-0.5 text-[11px]">
                            @foreach($orConflicts as $conflict)
                                <li>{{ $conflict['room_name'] }}: {{ $conflict['surgery_1'] }} tumpang tindih dengan {{ $conflict['surgery_2'] }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @forelse($operatingRooms as $or)
                        <div class="p-3.5 rounded-xl border {{ $or['status'] === 'IN_USE' ? 'bg-amber-50/70 border-amber-200' : ($or['status'] === 'SCHEDULED' ? 'bg-purple-50/70 border-purple-200' : ($or['status'] === 'MAINTENANCE' ? 'bg-slate-100 border-slate-300' : 'bg-emerald-50/60 border-emerald-200')) }}">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold font-mono text-slate-800 text-xs">{{ $or['code'] }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                                    {{ $or['status'] === 'IN_USE' ? 'bg-amber-600 text-white' : ($or['status'] === 'SCHEDULED' ? 'bg-purple-600 text-white' : ($or['status'] === 'MAINTENANCE' ? 'bg-slate-600 text-white' : 'bg-emerald-600 text-white')) }}">
                                    {{ $or['status'] === 'IN_USE' ? 'SEDANG DIGUNAKAN' : ($or['status'] === 'SCHEDULED' ? 'TERJADWAL' : ($or['status'] === 'MAINTENANCE' ? 'MAINTENANCE' : 'TERSEDIA')) }}
                                </span>
                            </div>
                            <div class="text-xs font-semibold text-slate-900 truncate">{{ $or['name'] }}</div>
                            <div class="text-[11px] text-slate-500 mt-1">
                                @if($or['current_surgery'])
                                    <span class="text-amber-700 font-medium">Operasi aktif: {{ $or['current_surgery']->procedure_name }}</span>
                                @elseif($or['scheduled_count'] > 0)
                                    <span class="text-purple-700 font-medium">{{ $or['scheduled_count'] }} operasi terjadwal hari ini</span>
                                @else
                                    <span class="text-emerald-700">Kamar siap digunakan</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 py-4 text-center text-xs text-slate-400">Belum ada kamar operasi terkonfigurasi.</div>
                    @endforelse
                </div>
            </div>

            <!-- Today's Surgery Monitoring (Section D) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Jadwal & Status Operasi Bedah (Today's Surgery)</h3>
                        <p class="text-xs text-slate-500">Monitoring real-time alur tindakan bedah dari persiapan sampai PACU.</p>
                    </div>
                    <a href="{{ route('admin.surgeries.index') }}" class="text-xs font-semibold text-purple-600 hover:text-purple-700">
                        Buka Surgery Management &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                                <th class="py-3 px-4">Waktu</th>
                                <th class="py-3 px-3">Tindakan / Prosedur</th>
                                <th class="py-3 px-3">Kamar</th>
                                <th class="py-3 px-3">Operator</th>
                                <th class="py-3 px-4 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($todaysSurgeries as $surg)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3 px-4 font-mono font-medium text-slate-700">
                                        {{ $surg->scheduled_start_time ? $surg->scheduled_start_time->format('H:i') : '-' }}
                                    </td>
                                    <td class="py-3 px-3">
                                        <a href="{{ route('admin.surgeries.show', $surg) }}" class="font-bold text-slate-800 hover:text-purple-600 block">
                                            {{ $surg->procedure_name }}
                                        </a>
                                        <span class="text-[10px] text-slate-400">{{ $surg->surgery_number }} &bull; {{ $surg->patient->full_name ?? '-' }}</span>
                                    </td>
                                    <td class="py-3 px-3 font-medium text-slate-600">
                                        {{ $surg->operatingRoom->code ?? '-' }}
                                    </td>
                                    <td class="py-3 px-3 text-slate-700">
                                        {{ $surg->doctor->user->name ?? 'Spesialis Bedah' }}
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                            @if($surg->status === 'COMPLETED') bg-emerald-100 text-emerald-800
                                            @elseif($surg->status === 'IN_PROGRESS') bg-rose-100 text-rose-800 animate-pulse
                                            @elseif($surg->status === 'RECOVERY') bg-amber-100 text-amber-800
                                            @elseif($surg->status === 'READY') bg-teal-100 text-teal-800
                                            @elseif($surg->status === 'SCHEDULED') bg-purple-100 text-purple-800
                                            @elseif($surg->status === 'CANCELLED') bg-slate-100 text-slate-700
                                            @else bg-blue-100 text-blue-800 @endif">
                                            {{ $surg->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-5 text-center text-slate-400">Tidak ada jadwal operasi tercatat hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500">Total Operasi Selesai Hari Ini: <b class="font-mono text-emerald-700">{{ $surgeriesCompletedToday }}</b></span>
                    <a href="{{ route('admin.surgeries.index') }}" class="font-semibold text-purple-600 hover:underline">
                        Jadwalkan Operasi Baru &rarr;
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- J. RECENT SYSTEM AUDIT TRAIL FEED -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Aktivitas Sistem & Jejak Audit Operasional (Live Audit Feed)</h3>
                <p class="text-xs text-slate-500">Pencatatan real-time perubahan data, admisi, perpindahan tempat tidur, operasi, dan pelayanan.</p>
            </div>
            <a href="{{ route('admin.audit.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">
                Lihat Seluruh Audit Trail &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @forelse($recentAuditLogs as $log)
                <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                    <span class="w-8 h-8 rounded-lg bg-slate-200 text-slate-700 flex items-center justify-center font-mono font-bold text-[10px] shrink-0 mt-0.5">
                        {{ substr($log->action, 0, 3) }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-900 truncate">{{ $log->action }}</span>
                            <span class="text-[10px] text-slate-400 font-mono shrink-0">{{ $log->created_at->format('H:i') }} WIB</span>
                        </div>
                        <p class="text-[11px] text-slate-600 truncate mt-0.5">
                            Oleh: <span class="font-medium text-slate-800">{{ $log->user->name ?? 'System' }}</span>
                            @if($log->auditable_type)
                                &bull; <span class="text-slate-400">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</span>
                            @endif
                        </p>
                    </div>
                </div>
            @empty
                <div class="col-span-2 py-4 text-center text-xs text-slate-400">Belum ada catatan aktivitas audit.</div>
            @endforelse
        </div>
    </div>

    <!-- K. QUICK ACTIONS SECTION (Strictly Functional Working Shortcuts) -->
    <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl p-6 text-white shadow-xs">
        <h3 class="text-sm font-bold uppercase tracking-wider text-teal-300 mb-1">Aksi Cepat Manajemen Operasional (Quick Actions)</h3>
        <p class="text-xs text-slate-300 mb-4">Akses cepat menuju modul administratif, manajemen fasilitas, penjadwalan, dan pelaporan sistem.</p>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 text-xs">
            <a href="{{ route('admin.patients.create') }}" class="p-3 bg-slate-800/80 hover:bg-slate-700 rounded-xl border border-slate-700 transition text-center block">
                <div class="font-semibold text-white">Daftar Pasien Baru</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Registrasi & RM</div>
            </a>

            <a href="{{ route('admin.inpatient.index') }}" class="p-3 bg-slate-800/80 hover:bg-slate-700 rounded-xl border border-slate-700 transition text-center block">
                <div class="font-semibold text-white">Kelola Rawat Inap</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Bed, Kamar & Bangsal</div>
            </a>

            <a href="{{ route('admin.surgeries.index') }}" class="p-3 bg-slate-800/80 hover:bg-slate-700 rounded-xl border border-slate-700 transition text-center block">
                <div class="font-semibold text-white">Jadwal Operasi</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Operative Management</div>
            </a>

            <a href="{{ route('admin.operating-rooms.index') }}" class="p-3 bg-slate-800/80 hover:bg-slate-700 rounded-xl border border-slate-700 transition text-center block">
                <div class="font-semibold text-white">Kamar Operasi (OK)</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Master Suites & Alat</div>
            </a>

            <a href="{{ route('admin.appointments.index') }}" class="p-3 bg-slate-800/80 hover:bg-slate-700 rounded-xl border border-slate-700 transition text-center block">
                <div class="font-semibold text-white">Janji Temu Poli</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Antrean & Konsultasi</div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="p-3 bg-slate-800/80 hover:bg-slate-700 rounded-xl border border-slate-700 transition text-center block">
                <div class="font-semibold text-white">Akun Pengguna</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Hak Akses & Role</div>
            </a>

            <a href="{{ route('admin.doctors.index') }}" class="p-3 bg-slate-800/80 hover:bg-slate-700 rounded-xl border border-slate-700 transition text-center block">
                <div class="font-semibold text-white">Dokter Spesialis</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Master Tenaga Medis</div>
            </a>

            <a href="{{ route('admin.clinics.index') }}" class="p-3 bg-slate-800/80 hover:bg-slate-700 rounded-xl border border-slate-700 transition text-center block">
                <div class="font-semibold text-white">Poliklinik</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Departemen Rawat Jalan</div>
            </a>

            <a href="{{ route('admin.reports.index') }}" class="p-3 bg-slate-800/80 hover:bg-slate-700 rounded-xl border border-slate-700 transition text-center block">
                <div class="font-semibold text-white">Laporan & Ekspor</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Statistik RS & Excel</div>
            </a>

            <a href="{{ route('admin.audit.index') }}" class="p-3 bg-slate-800/80 hover:bg-slate-700 rounded-xl border border-slate-700 transition text-center block">
                <div class="font-semibold text-white">Audit Trail</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Log Keamanan Sistem</div>
            </a>
        </div>
    </div>

</div>
@endsection
