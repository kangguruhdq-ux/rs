@extends('layouts.portal')

@section('title', 'Loket Registrasi & Antrean')
@section('page-title', 'Pusat Registrasi & Antrean Rawat Jalan')

@section('content')
<div class="space-y-6" x-data="{ walkinModal: false }">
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
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs {{ $qColor }}">
                                        {{ $q->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2">
                                        @if(in_array($q->status, ['WAITING', 'CALLED']))
                                            <form method="POST" action="{{ route('staff.registration.call', $q) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg transition-colors flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                                    Panggil Pasien
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('staff.registration.skip', $q) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 border border-slate-300 hover:bg-slate-100 text-slate-600 font-semibold rounded-lg transition-colors">
                                                    Lewati
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('staff.registration.queues.destroy', $q) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan dan menghapus antrean #{{ $q->queue_number }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition-colors" title="Batalkan Antrean">
                                                    Batal
                                                </button>
                                            </form>
                                        @endif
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
</div>
@endsection
