@extends('layouts.portal')

@section('title', 'Resume Medis #' . $record->record_number)
@section('page-title', 'Detail Resume Rekam Medis')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('doctor.medical-records.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Arsip Rekam Medis
        </a>
        <a href="{{ route('doctor.medical-records.edit', $record) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Ajukan Amendemen Medis
        </a>
    </div>

    <!-- Patient & Record Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
            <div>
                <span class="text-xs font-mono font-bold text-teal-700 bg-teal-50 border border-teal-200 px-2.5 py-1 rounded inline-block mb-2">
                    {{ $record->record_number }}
                </span>
                <h2 class="text-2xl font-bold text-slate-900">{{ $record->patient->full_name }}</h2>
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mt-1">
                    <span>No. RM: <strong class="font-mono text-slate-800">{{ $record->patient->medical_record_number }}</strong></span>
                    <span>&bull;</span>
                    <span>Usia: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($record->patient->date_of_birth)->age }} Tahun</strong></span>
                    <span>&bull;</span>
                    <span>Gol. Darah: <strong class="text-slate-800">{{ $record->patient->blood_type ?? '-' }}</strong></span>
                </div>
            </div>

            <div class="sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Tanggal Kunjungan</span>
                <p class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($record->visit_date)->isoFormat('dddd, D MMMM Y') }}</p>
                <p class="text-xs text-slate-500 font-mono">{{ $record->created_at->format('H:i') }} WIB</p>
            </div>
        </div>

        <div class="pt-6 grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs">
            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Diagnosis Kerja</span>
                <p class="text-base font-bold text-slate-900">{{ $record->diagnosis }}</p>
            </div>
            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Kode Klasifikasi ICD-10</span>
                <p class="text-base font-mono font-bold text-slate-900">{{ $record->icd10_code ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Tanda-Tanda Vital -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Tanda-Tanda Vital (Vital Signs)</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-center text-xs">
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                <span class="text-[10px] text-slate-400 uppercase block">TD</span>
                <span class="text-sm font-bold font-mono text-slate-900">{{ $record->systolic_bp && $record->diastolic_bp ? "{$record->systolic_bp}/{$record->diastolic_bp}" : '-' }}</span>
                <span class="text-[10px] text-slate-400 block">mmHg</span>
            </div>
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                <span class="text-[10px] text-slate-400 uppercase block">HR</span>
                <span class="text-sm font-bold font-mono text-slate-900">{{ $record->heart_rate ?? '-' }}</span>
                <span class="text-[10px] text-slate-400 block">bpm</span>
            </div>
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                <span class="text-[10px] text-slate-400 uppercase block">RR</span>
                <span class="text-sm font-bold font-mono text-slate-900">{{ $record->respiratory_rate ?? '-' }}</span>
                <span class="text-[10px] text-slate-400 block">x/mnt</span>
            </div>
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                <span class="text-[10px] text-slate-400 uppercase block">Suhu</span>
                <span class="text-sm font-bold font-mono text-slate-900">{{ $record->temperature ?? '-' }}</span>
                <span class="text-[10px] text-slate-400 block">&deg;C</span>
            </div>
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                <span class="text-[10px] text-slate-400 uppercase block">BB</span>
                <span class="text-sm font-bold font-mono text-slate-900">{{ $record->weight ?? '-' }}</span>
                <span class="text-[10px] text-slate-400 block">kg</span>
            </div>
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                <span class="text-[10px] text-slate-400 uppercase block">TB</span>
                <span class="text-sm font-bold font-mono text-slate-900">{{ $record->height ?? '-' }}</span>
                <span class="text-[10px] text-slate-400 block">cm</span>
            </div>
        </div>
    </div>

    <!-- Catatan SOAP -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Uraian Klinis SOAP</h3>
        <div class="space-y-3 text-xs">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <strong class="text-teal-800 uppercase block mb-1 font-bold">Subjektif (S):</strong>
                <p class="text-slate-700 leading-relaxed">{{ $record->subjective ?? '-' }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <strong class="text-teal-800 uppercase block mb-1 font-bold">Objektif (O):</strong>
                <p class="text-slate-700 leading-relaxed">{{ $record->objective ?? '-' }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <strong class="text-teal-800 uppercase block mb-1 font-bold">Asesmen (A):</strong>
                <p class="text-slate-700 leading-relaxed">{{ $record->assessment ?? ($record->diagnosis ?? '-') }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <strong class="text-teal-800 uppercase block mb-1 font-bold">Plan (P):</strong>
                <p class="text-slate-700 leading-relaxed">{{ $record->plan ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Riwayat Amendemen Versi (Audit Trail) -->
    @if($record->versions->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Jejak Audit Amendemen Rekam Medis (Audit Trail)
            </h3>
            <div class="space-y-3">
                @foreach($record->versions as $v)
                    <div class="p-4 rounded-xl bg-amber-50/50 border border-amber-200 text-xs">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-amber-900 font-mono">Versi {{ $v->version_number }} &bull; {{ $v->created_at->format('d/m/Y H:i') }}</span>
                            <span class="text-slate-500">Oleh: {{ $v->amendedBy->name ?? 'Dokter' }}</span>
                        </div>
                        <p class="text-slate-700"><strong>Alasan Amendemen:</strong> {{ $v->amendment_reason }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
