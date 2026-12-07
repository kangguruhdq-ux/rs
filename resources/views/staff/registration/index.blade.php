@extends('layouts.portal')

@section('title', 'Loket Registrasi & Antrean')
@section('page-title', 'Pusat Registrasi & Antrean Rawat Jalan')

@section('content')
<div class="space-y-6" x-data="{
    walkinModal: false,
    editQueueModal: false,
    priorityModal: false,
    noShowModal: false,
    requestQuotaModal: false,
    activeQueue: { id: null, queue_number: '', status: 'WAITING', doctor_id: '', clinic_id: '' },
    selectedQueueForPriority: { id: null, queue_number: '' },
    selectedQueueForNoShow: { id: null, queue_number: '' },
    selectedScheduleForRequest: { id: null, doctor: '', clinic: '', quota: 0 }
}">
    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Loket Antrean & Pendaftaran Hari Ini</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola antrean poliklinik, check-in pasien reservasi online, dan daftarkan pasien walk-in langsung di loket.</p>
        </div>
        <button type="button" @click="walkinModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            Daftar Pasien Walk-In (Langsung)
        </button>
    </div>

    <!-- Clinic Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center gap-2">
        <a href="{{ route('staff.registration.index') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ empty($clinicId) ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
            Semua Poliklinik
        </a>
        @foreach($clinics as $c)
            <a href="{{ route('staff.registration.index', ['clinic_id' => $c->id]) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $clinicId == $c->id ? 'bg-teal-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                {{ $c->name }}
            </a>
        @endforeach
    </div>

    <!-- Today's Doctors & Quotas Monitoring Desk -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs" x-data="{ quotaModal: false, selectedSchedule: null }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Monitoring Kuota Poliklinik Hari Ini
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Petugas loket dapat menambah kuota poliklinik langsung atas persetujuan / konfirmasi (ACC) dokter terkait.</p>
            </div>
        </div>

        @if($todaySchedules->isEmpty())
            <p class="text-xs text-slate-400">Tidak ada jadwal dokter praktik aktif pada hari ini.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($todaySchedules as $sched)
                    @php
                        $bookedToday = \App\Models\Appointment::where('doctor_id', $sched->doctor_id)
                            ->whereDate('appointment_date', date('Y-m-d'))
                            ->whereNotIn('status', ['CANCELLED', 'REJECTED'])
                            ->count();
                        $remaining = max(0, $sched->quota - $bookedToday);
                        $isFull = $bookedToday >= $sched->quota;
                    @endphp
                    <div class="p-3.5 rounded-xl border {{ $isFull ? 'border-amber-200 bg-amber-50/40' : 'border-slate-200 bg-slate-50/50' }} flex flex-col justify-between gap-3">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900">{{ $sched->doctor->full_name }}</h4>
                                    <span class="text-[11px] text-teal-700 font-semibold">{{ $sched->clinic->name }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $isFull ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $isFull ? 'KUOTA PENUH' : 'TERSEDIA' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-600 mt-2 pt-2 border-t border-slate-200/60 font-mono">
                                <span>{{ substr($sched->start_time, 0, 5) }} - {{ substr($sched->end_time, 0, 5) }}</span>
                                <span>Terisi: <strong class="text-slate-900">{{ $bookedToday }}</strong> / {{ $sched->quota }} (Sisa: <strong class="{{ $remaining > 0 ? 'text-emerald-700' : 'text-red-600' }}">{{ $remaining }}</strong>)</span>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <button type="button" 
                                    @click="selectedSchedule = { id: {{ $sched->id }}, doctor: '{{ addslashes($sched->doctor->full_name) }}', clinic: '{{ addslashes($sched->clinic->name) }}', quota: {{ $sched->quota }} }; quotaModal = true;"
                                    class="w-full py-1.5 px-3 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition-colors cursor-pointer shadow-2xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>+ Tambah Kuota Langsung (ACC)</span>
                            </button>
                            <button type="button" 
                                    @click="selectedScheduleForRequest = { id: {{ $sched->id }}, doctor: '{{ addslashes($sched->doctor->full_name) }}', clinic: '{{ addslashes($sched->clinic->name) }}', quota: {{ $sched->quota }} }; requestQuotaModal = true;"
                                    class="w-full py-1.5 px-3 rounded-lg border border-teal-600 hover:bg-teal-50 text-teal-700 text-xs font-bold flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Ajukan Permohonan (ACC Dokter)</span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Modal Tambah Kuota Loket -->
            <div x-show="quotaModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
                <div @click.away="quotaModal = false" class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-slate-200 text-left">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                        <h3 class="text-sm font-bold text-slate-900">Tambah Kuota Poliklinik (ACC Dokter)</h3>
                        <button type="button" @click="quotaModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <div class="mb-4 text-xs text-slate-600 space-y-1">
                        <div>Dokter: <strong class="text-slate-900" x-text="selectedSchedule?.doctor"></strong></div>
                        <div>Poliklinik: <strong class="text-slate-900" x-text="selectedSchedule?.clinic"></strong></div>
                        <div>Kuota Saat Ini: <strong class="text-teal-700" x-text="selectedSchedule?.quota + ' Pasien'"></strong></div>
                    </div>
                    <form method="POST" :action="'{{ url('/staff/registration/schedules') }}/' + selectedSchedule?.id + '/increase-quota'" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jumlah Tambahan Kuota</label>
                            <div class="grid grid-cols-4 gap-2 mb-2">
                                <button type="button" @click="$refs.staffAddQuota.value = 1" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-teal-500 hover:bg-teal-50 text-xs font-bold text-slate-700 text-center cursor-pointer">+1</button>
                                <button type="button" @click="$refs.staffAddQuota.value = 2" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-teal-500 hover:bg-teal-50 text-xs font-bold text-slate-700 text-center cursor-pointer">+2</button>
                                <button type="button" @click="$refs.staffAddQuota.value = 5" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-teal-500 hover:bg-teal-50 text-xs font-bold text-slate-700 text-center cursor-pointer">+5</button>
                                <button type="button" @click="$refs.staffAddQuota.value = 10" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-teal-500 hover:bg-teal-50 text-xs font-bold text-slate-700 text-center cursor-pointer">+10</button>
                            </div>
                            <input type="number" x-ref="staffAddQuota" name="additional_quota" min="1" max="50" value="1" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-bold focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Persetujuan Dokter <span class="text-red-500">*</span></label>
                            <input type="text" name="acc_notes" placeholder="Contoh: Disetujui dr. Pudji via telepon" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button" @click="quotaModal = false" class="px-3.5 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 cursor-pointer">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs cursor-pointer">Simpan & Tambah Kuota</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <!-- Active Queues Today -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                Antrean Aktif Hari Ini ({{ $queues->count() }})
            </h3>
        </div>

        @if($queues->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada antrean aktif pada poliklinik ini untuk hari ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">No. Antrean</th>
                            <th class="px-6 py-4">Nama Pasien</th>
                            <th class="px-6 py-4">Poli & Dokter</th>
                            <th class="px-6 py-4 text-center">Status Antrean</th>
                            <th class="px-6 py-4 text-right">Aksi Panggilan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($queues as $q)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono font-black text-base px-3 py-1 rounded-md bg-teal-50 text-teal-800 border border-teal-200">
                                        #{{ $q->queue_number }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $q->appointment->patient->full_name }}</div>
                                    <div class="text-xs font-mono text-slate-400">RM: {{ $q->appointment->patient->medical_record_number }}</div>
                                    @if($q->priority_type)
                                        <div class="mt-1">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300" title="{{ $q->priority_reason }}">
                                                ⭐ {{ $q->priority_label }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $q->clinic->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $q->doctor->full_name }}</div>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @php
                                        $qColor = match($q->status) {
                                            'CALLED' => 'bg-amber-100 text-amber-800 animate-pulse font-bold',
                                            'SERVING' => 'bg-purple-100 text-purple-800 font-bold',
                                            'WAITING' => 'bg-blue-100 text-blue-800',
                                            'COMPLETED' => 'bg-emerald-100 text-emerald-800',
                                            'SKIPPED' => 'bg-red-100 text-red-800',
                                            'NO_SHOW' => 'bg-slate-200 text-slate-700 font-bold',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs {{ $qColor }}">
                                        {{ $q->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if(in_array($q->status, ['WAITING', 'CALLED']))
                                            <form method="POST" action="{{ route('staff.registration.call', $q) }}">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg transition-colors flex items-center gap-1 cursor-pointer" title="Panggil Antrean">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                                    Panggil
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('staff.registration.skip', $q) }}">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1.5 border border-slate-300 hover:bg-slate-100 text-slate-600 font-semibold rounded-lg transition-colors cursor-pointer" title="Lewati / Tidak Hadir">
                                                    Lewati
                                                </button>
                                            </form>
                                        @elseif($q->status === 'SKIPPED')
                                            <form method="POST" action="{{ route('staff.registration.queues.update', $q) }}">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="WAITING">
                                                <button type="submit" class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg transition-colors text-xs cursor-pointer" title="Kembalikan Antrean ke Waiting">
                                                    Panggil Ulang
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Priority Button -->
                                        <button type="button"
                                            @click="selectedQueueForPriority = { id: {{ $q->id }}, queue_number: '{{ $q->queue_number }}' }; priorityModal = true"
                                            class="p-1.5 border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg transition-colors cursor-pointer"
                                            title="Tandai Pasien Prioritas (Lansia/Disabilitas/dll)">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </button>

                                        <!-- Mark No-Show Button -->
                                        @if(in_array($q->status, ['WAITING', 'CALLED', 'SKIPPED']))
                                            <button type="button"
                                                @click="selectedQueueForNoShow = { id: {{ $q->id }}, queue_number: '{{ $q->queue_number }}' }; noShowModal = true"
                                                class="p-1.5 border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 rounded-lg transition-colors cursor-pointer"
                                                title="Tandai Pasien Tidak Hadir (No-Show)">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                            </button>
                                        @endif

                                        <!-- Edit Queue Button -->
                                        <button type="button"
                                            @click="activeQueue = { id: {{ $q->id }}, queue_number: '{{ $q->queue_number }}', status: '{{ $q->status }}', doctor_id: '{{ $q->doctor_id }}', clinic_id: '{{ $q->clinic_id }}' }; editQueueModal = true"
                                            class="p-1.5 border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 rounded-lg transition-colors cursor-pointer"
                                            title="Ubah Data Antrean">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>

                                        <!-- Cancel / Delete Queue Button -->
                                        <form method="POST" action="{{ route('staff.registration.queues.destroy', $q) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan dan menghapus antrean #{{ $q->queue_number }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors cursor-pointer" title="Batalkan Antrean">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Today's Confirmed Online Reservations Waiting for Check-in -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Daftar Reservasi Hari Ini yang Belum Check-In</h3>
        </div>

        @php
            $waitingCheckIn = $todayAppointments->where('status', 'CONFIRMED');
        @endphp

        @if($waitingCheckIn->isEmpty())
            <div class="p-8 text-center text-slate-400 text-xs">
                Semua pasien terjadwal hari ini telah melakukan check-in loket.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3">Kode Booking</th>
                            <th class="px-6 py-3">Pasien</th>
                            <th class="px-6 py-3">Poli & Dokter</th>
                            <th class="px-6 py-3">Jam Sesi</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($waitingCheckIn as $app)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-6 py-3 whitespace-nowrap font-mono font-bold text-xs text-slate-900">
                                    {{ $app->booking_code }}
                                </td>
                                <td class="px-6 py-3">
                                    <strong class="text-slate-900 text-xs block">{{ $app->patient->full_name }}</strong>
                                    <span class="text-[11px] font-mono text-slate-400">RM: {{ $app->patient->medical_record_number }}</span>
                                </td>
                                <td class="px-6 py-3 text-xs">
                                    {{ $app->clinic->name }} &bull; {{ $app->doctor->full_name }}
                                </td>
                                <td class="px-6 py-3 text-xs font-mono">
                                    {{ substr($app->appointment_time, 0, 5) }} WIB
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <form method="POST" action="{{ route('staff.registration.check-in', $app) }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-lg transition-colors">
                                            Check-In Loket
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Walk-in Modal -->
    <div x-show="walkinModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="walkinModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 sm:p-8 shadow-xl border border-slate-200 max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-bold text-slate-900 mb-2">Pendaftaran Pasien Walk-In (Loket Langsung)</h3>
            <p class="text-xs text-slate-500 mb-6">Pendaftaran pasien yang datang langsung tanpa reservasi online sebelumnya.</p>

            <form method="POST" action="{{ route('staff.registration.walkin') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="patient_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Pilih Pasien Terdaftar <span class="text-red-500">*</span>
                    </label>
                    <select id="patient_id" name="patient_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Pasien --</option>
                        @foreach(\App\Models\Patient::orderBy('full_name')->get() as $p)
                            <option value="{{ $p->id }}">{{ $p->full_name }} (RM: {{ $p->medical_record_number }}) - NIK: {{ $p->nik }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="w_clinic_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Pilih Poliklinik Tujuan <span class="text-red-500">*</span>
                    </label>
                    <select id="w_clinic_id" name="clinic_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Poliklinik --</option>
                        @foreach($clinics as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="w_doctor_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Pilih Dokter Praktik <span class="text-red-500">*</span>
                    </label>
                    <select id="w_doctor_id" name="doctor_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Dokter --</option>
                        @foreach($doctors as $d)
                            <option value="{{ $d->id }}">{{ $d->full_name }} ({{ $d->specialization }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="w_complaint" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Keluhan Pasien <span class="text-red-500">*</span>
                    </label>
                    <textarea id="w_complaint" name="complaint" rows="2" required placeholder="Keluhan utama pasien..." class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden"></textarea>
                </div>

                <!-- Opsi ACC Dokter / Overquota -->
                <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200 space-y-2.5" x-data="{ accDoctor: false }">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="acc_doctor" value="1" x-model="accDoctor" class="rounded border-amber-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs font-bold text-amber-900">ACC Dokter / Penambahan Pasien Over-Quota</span>
                    </label>
                    <p class="text-[11px] text-amber-700 leading-relaxed">Centang opsi ini apabila kuota dokter sudah penuh namun dokter telah memberikan persetujuan (ACC) untuk penambahan pasien walk-in/cito.</p>
                    <div x-show="accDoctor" style="display: none;">
                        <label for="w_acc_notes" class="block text-[11px] font-bold uppercase tracking-wider text-amber-900 mb-1">
                            Catatan / Bukti Persetujuan Dokter
                        </label>
                        <input type="text" id="w_acc_notes" name="acc_notes" placeholder="Contoh: Disetujui dr. Pudji via telepon / rujukan cito" class="w-full px-3 py-2 bg-white rounded-lg border border-amber-300 text-xs focus:ring-2 focus:ring-amber-500 outline-hidden">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="walkinModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors">
                        Simpan & Terbitkan Nomor Antrean
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Queue Modal -->
    <div x-show="editQueueModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="editQueueModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Ubah Data Antrean #<span x-text="activeQueue.queue_number"></span></h3>
                <button type="button" @click="editQueueModal = false" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="'{{ url('/staff/registration/queues') }}/' + activeQueue.id" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="eq_status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Status Antrean <span class="text-red-500">*</span></label>
                    <select id="eq_status" name="status" x-model="activeQueue.status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="WAITING">WAITING (Menunggu Panggilan)</option>
                        <option value="CALLED">CALLED (Sedang Dipanggil)</option>
                        <option value="SERVING">SERVING (Sedang Dilayani Dokter)</option>
                        <option value="COMPLETED">COMPLETED (Selesai Pelayanan)</option>
                        <option value="SKIPPED">SKIPPED (Dilewati / Tidak Hadir)</option>
                    </select>
                </div>

                <div>
                    <label for="eq_doctor_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Dokter Praktik</label>
                    <select id="eq_doctor_id" name="doctor_id" x-model="activeQueue.doctor_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Tetap Sesuai Jadwal --</option>
                        @foreach($doctors as $d)
                            <option value="{{ $d->id }}">{{ $d->full_name }} ({{ $d->specialization }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editQueueModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pasien Prioritas (Triage / Geriatri / Disabilitas) -->
    <div x-show="priorityModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="priorityModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 text-left">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center text-sm font-bold">⭐</span>
                    <h3 class="text-sm font-bold text-slate-900">Tetapkan Pasien Prioritas #<span x-text="selectedQueueForPriority?.queue_number"></span></h3>
                </div>
                <button type="button" @click="priorityModal = false" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <p class="text-xs text-slate-500 mb-4">Pasien prioritas akan otomatis didahulukan dalam pemanggilan antrean poliklinik sesuai regulasi rumah sakit.</p>
            <form method="POST" :action="'{{ url('/staff/registration/queues') }}/' + selectedQueueForPriority?.id + '/priority'" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori Prioritas <span class="text-red-500">*</span></label>
                    <select name="priority_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white font-medium">
                        <option value="GERIATRIC">Lansia / Geriatri (Usia &gt; 60 Tahun)</option>
                        <option value="DISABILITY">Penyandang Disabilitas / Kebutuhan Khusus</option>
                        <option value="EMERGENCY_TRIAGE">Triage Darurat / Penurunan Kondisi Akut</option>
                        <option value="PEDIATRIC_ACUTE">Anak-anak Sakit Akut / Kejang / Demam Tinggi</option>
                        <option value="PREGNANT">Ibu Hamil Trimester Akhir / Risiko Tinggi</option>
                        <option value="VIP">Pasien Khusus / VIP</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alasan / Catatan Otorisasi Loket <span class="text-red-500">*</span></label>
                    <input type="text" name="priority_reason" required placeholder="Contoh: Pasien lansia usia 75 th dengan kursi roda" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="priorityModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow-xs">Tetapkan Prioritas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pasien Tidak Hadir (No-Show) -->
    <div x-show="noShowModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="noShowModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 text-left">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Tandai Tidak Hadir (No-Show) #<span x-text="selectedQueueForNoShow?.queue_number"></span></h3>
                <button type="button" @click="noShowModal = false" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <p class="text-xs text-slate-500 mb-4">Nomor antrean dan reservasi pasien ini akan ditandai Tidak Hadir (NO_SHOW) tanpa menghapus riwayat audit data.</p>
            <form method="POST" :action="'{{ url('/staff/registration/queues') }}/' + selectedQueueForNoShow?.id + '/no-show'" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alasan No-Show <span class="text-red-500">*</span></label>
                    <input type="text" name="reason" required placeholder="Contoh: Pasien dipanggil 3x tidak ada di ruang tunggu" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="noShowModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs rounded-xl shadow-xs">Simpan Status No-Show</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ajukan Permohonan Kuota ke Dokter -->
    <div x-show="requestQuotaModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="requestQuotaModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 text-left">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Ajukan Penambahan Kuota (Sistem)</h3>
                <button type="button" @click="requestQuotaModal = false" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="mb-4 text-xs text-slate-600 space-y-1">
                <div>Dokter: <strong class="text-slate-900" x-text="selectedScheduleForRequest?.doctor"></strong></div>
                <div>Poliklinik: <strong class="text-slate-900" x-text="selectedScheduleForRequest?.clinic"></strong></div>
                <div>Kuota Saat Ini: <strong class="text-teal-700" x-text="selectedScheduleForRequest?.quota + ' Pasien'"></strong></div>
            </div>
            <p class="text-xs text-slate-500 mb-4">Permohonan akan berstatus <strong>PENDING</strong> dan muncul di dashboard Dokter/Supervisor untuk disetujui (ACC) atau ditolak.</p>
            <form method="POST" :action="'{{ url('/staff/registration/schedules') }}/' + selectedScheduleForRequest?.id + '/request-quota'" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jumlah Tambahan Pasien <span class="text-red-500">*</span></label>
                    <input type="number" name="additional_quota" min="1" max="50" value="2" required class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm font-bold focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alasan Kebutuhan Kuota <span class="text-red-500">*</span></label>
                    <textarea name="reason" rows="2" required placeholder="Contoh: Pasien rujukan luar kota mendesak / antrean walk-in membludak" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="requestQuotaModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs">Kirim Permohonan ke Dokter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
