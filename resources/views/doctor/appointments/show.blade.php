@extends('layouts.portal')

@section('title', 'Rincian Janji Temu #' . $appointment->booking_code)
@section('page-title', 'Detail Janji Temu Pasien')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('doctor.appointments.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Janji Temu
        </a>
    </div>

    <!-- Patient Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-teal-50 border border-teal-100 text-teal-700 flex items-center justify-center font-bold text-xl shrink-0">
                    {{ mb_substr($appointment->patient->full_name, 0, 2) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $appointment->patient->full_name }}</h2>
                    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mt-1">
                        <span>No. RM: <strong class="font-mono text-slate-800">{{ $appointment->patient->medical_record_number }}</strong></span>
                        <span>&bull;</span>
                        <span>NIK: <strong class="font-mono text-slate-800">{{ $appointment->patient->nik }}</strong></span>
                        <span>&bull;</span>
                        <span>Lahir: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($appointment->patient->date_of_birth)->format('d/m/Y') }} ({{ \Carbon\Carbon::parse($appointment->patient->date_of_birth)->age }} th)</strong></span>
                    </div>
                </div>
            </div>

            <div class="text-left sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Nomor Antrean</span>
                <span class="text-2xl font-black font-mono text-teal-700 bg-teal-50 border border-teal-200 px-3 py-1 rounded-xl inline-block">
                    #{{ $appointment->queue_number }}
                </span>
            </div>
        </div>

        <div class="pt-6 grid grid-cols-1 sm:grid-cols-3 gap-6 text-xs">
            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Tanggal Konsultasi</span>
                <span class="font-bold text-slate-800 text-sm">{{ \Carbon\Carbon::parse($appointment->appointment_date)->isoFormat('D MMMM Y') }}</span>
                <span class="block text-slate-500 font-mono mt-0.5">{{ substr($appointment->appointment_time, 0, 5) }} WIB</span>
            </div>

            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Penjaminan Pasien</span>
                <span class="font-bold text-slate-800 text-sm">{{ $appointment->payment_type }}</span>
                @if($appointment->insurance_card_number)
                    <span class="block text-slate-500 font-mono mt-0.5">No: {{ $appointment->insurance_card_number }}</span>
                @endif
            </div>

            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Status Kunjungan</span>
                <span class="inline-block px-2.5 py-1 rounded-full font-bold bg-slate-100 text-slate-800">
                    {{ $appointment->status_label }}
                </span>
            </div>

            <div class="sm:col-span-3">
                <span class="text-slate-400 uppercase font-bold block mb-1">Keluhan Pasien</span>
                <p class="text-slate-800 bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-sm leading-relaxed">
                    {{ $appointment->chief_complaint }}
                </p>
            </div>

            @if($appointment->patient->allergy_notes)
                <div class="sm:col-span-3 p-3 bg-red-50 border border-red-200 rounded-xl text-red-800">
                    <strong>Peringatan Alergi Pasien:</strong> {{ $appointment->patient->allergy_notes }}
                </div>
            @endif
        </div>

        <div class="mt-6 pt-6 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-400">Kode Booking: <strong class="font-mono text-slate-700">{{ $appointment->booking_code }}</strong></span>
            @if(in_array($appointment->status, ['CHECKED_IN', 'IN_CONSULTATION']))
                <a href="{{ route('doctor.appointments.consult', $appointment) }}" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs">
                    Mulai Pemeriksaan Medis
                </a>
            @endif
        </div>
    </div>

    <!-- Riwayat Rekam Medis Pasien Sebelumnya -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Riwayat Rekam Medis Terdahulu Pasien
        </h3>

        @if($appointment->patient->medicalRecords && $appointment->patient->medicalRecords->isNotEmpty())
            <div class="divide-y divide-slate-100">
                @foreach($appointment->patient->medicalRecords as $hist)
                    <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-mono font-bold text-slate-800">{{ $hist->record_number }}</span> &bull;
                            <span class="text-slate-500">{{ \Carbon\Carbon::parse($hist->visit_date)->format('d M Y') }}</span>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $hist->diagnosis ?? 'Pemeriksaan' }}</div>
                        </div>
                        <a href="{{ route('doctor.medical-records.show', $hist) }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold">
                            Buka Resume
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Belum ada riwayat rekam medis sebelumnya untuk pasien ini.</p>
        @endif
    </div>
</div>
@endsection
