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
                <div class="border-l border-slate-200 pl-4" x-data="{ openQuotaModal: false }">
                    <button type="button" @click="openQuotaModal = true" class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Kuota</span>
                    </button>

                    <!-- Modal Tambah Kuota Dokter -->
                    <div x-show="openQuotaModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
                        <div @click.away="openQuotaModal = false" class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-slate-200 text-left">
                            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                                <h3 class="text-sm font-bold text-slate-900">ACC Tambah Kuota Poliklinik</h3>
                                <button type="button" @click="openQuotaModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            <p class="text-xs text-slate-500 mb-4">Tambahkan kapasitas kuota pasien untuk sesi praktik hari ini. Kuota saat ini: <strong class="text-slate-800">{{ $todaySchedule->quota }} pasien</strong>.</p>
                            <form method="POST" action="{{ route('doctor.schedules.increase-quota', $todaySchedule) }}" class="space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jumlah Tambahan Pasien</label>
                                    <div class="grid grid-cols-4 gap-2 mb-2">
                                        <button type="button" @click="$refs.addQuotaInput.value = 1" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-teal-500 hover:bg-teal-50 text-xs font-bold text-slate-700 text-center cursor-pointer">+1</button>
                                        <button type="button" @click="$refs.addQuotaInput.value = 2" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-teal-500 hover:bg-teal-50 text-xs font-bold text-slate-700 text-center cursor-pointer">+2</button>
                                        <button type="button" @click="$refs.addQuotaInput.value = 5" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-teal-500 hover:bg-teal-50 text-xs font-bold text-slate-700 text-center cursor-pointer">+5</button>
                                        <button type="button" @click="$refs.addQuotaInput.value = 10" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-teal-500 hover:bg-teal-50 text-xs font-bold text-slate-700 text-center cursor-pointer">+10</button>
                                    </div>
                                    <input type="number" x-ref="addQuotaInput" name="additional_quota" min="1" max="50" value="1" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-bold focus:ring-2 focus:ring-teal-500 outline-hidden">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Persetujuan (Opsional)</label>
                                    <input type="text" name="notes" placeholder="Contoh: ACC penambahan pasien cito/walkin" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                                </div>
                                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                                    <button type="button" @click="openQuotaModal = false" class="px-3.5 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 cursor-pointer">Batal</button>
                                    <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs cursor-pointer">Simpan & Tambah Kuota</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-xs text-slate-500">
                    <span class="font-semibold block text-slate-700">Tidak ada jadwal praktik poliklinik hari ini.</span>
                    Jadwal akan aktif sesuai hari operasional Anda.
                </div>
            @endif
        </div>
    </div>

    <!-- Pending Quota Requests Banner (ACC Permohonan Loket) -->
    @if(isset($pendingQuotaRequests) && $pendingQuotaRequests->isNotEmpty())
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                    </span>
                    <h3 class="text-sm font-bold text-amber-900">Permohonan Penambahan Kuota Poliklinik (Menunggu ACC Dokter)</h3>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                    {{ $pendingQuotaRequests->count() }} Permohonan
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($pendingQuotaRequests as $pReq)
                    <div class="bg-white rounded-xl p-4 border border-amber-200 shadow-2xs space-y-3" x-data="{ showReject: false }">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-xs font-bold text-slate-900">
                                    {{ $pReq->clinic->name ?? 'Poliklinik' }} &bull; Tambahan <span class="text-teal-700 font-black">+{{ $pReq->additional_quota }} Pasien</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    Pemohon: <strong class="text-slate-700">{{ $pReq->requester->name ?? 'Staf Loket' }}</strong> &bull; {{ $pReq->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                            <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700">
                                Kuota: {{ $pReq->old_quota }} &rarr; {{ $pReq->new_quota }}
                            </span>
                        </div>

                        <div class="p-2.5 bg-slate-50 rounded-lg text-xs text-slate-700 border border-slate-100">
                            <span class="font-semibold text-slate-500 block text-[10px] uppercase">Alasan Kebutuhan:</span>
                            {{ $pReq->reason }}
                        </div>

                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                            <!-- Approve Form -->
                            <form method="POST" action="{{ route('doctor.quota-requests.approve', $pReq) }}" class="inline">
                                @csrf
                                <button type="submit" onclick="return confirm('Apakah Anda yakin menyetujui (ACC) penambahan kuota +{{ $pReq->additional_quota }} pasien ini?')" class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    ACC Setujui Kuota
                                </button>
                            </form>

                            <!-- Reject Toggle -->
                            <button type="button" @click="showReject = !showReject" class="px-3 py-1.5 rounded-lg border border-red-200 text-red-700 hover:bg-red-50 font-semibold text-xs transition-colors cursor-pointer">
                                Tolak...
                            </button>
                        </div>

                        <!-- Reject Reason Form -->
                        <div x-show="showReject" style="display: none;" class="pt-2 border-t border-red-100">
                            <form method="POST" action="{{ route('doctor.quota-requests.reject', $pReq) }}" class="space-y-2">
                                @csrf
                                <input type="text" name="rejection_reason" placeholder="Alasan penolakan (misal: waktu praktik terbatas)..." required class="w-full px-2.5 py-1.5 rounded-lg border border-red-200 text-xs focus:ring-1 focus:ring-red-400 outline-hidden">
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="showReject = false" class="px-2 py-1 text-slate-500 text-xs">Batal</button>
                                    <button type="submit" class="px-3 py-1 rounded bg-red-600 hover:bg-red-700 text-white text-xs font-bold shadow-2xs">Kirim Penolakan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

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
