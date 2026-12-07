@extends('layouts.portal')

@section('title', 'Resume Medis #' . $record->record_number)
@section('page-title', 'Detail Resume Medis')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back Button -->
    <div>
        <a href="{{ route('patient.medical-records.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Rekam Medis
        </a>
    </div>

    <!-- Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Nomor Registrasi Resume</span>
                <h2 class="text-2xl font-black font-mono text-slate-900">{{ $record->record_number }}</h2>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Tanggal Kunjungan</span>
                <p class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($record->visit_date)->isoFormat('dddd, D MMMM Y') }}</p>
                <p class="text-xs text-slate-500 font-mono">{{ $record->created_at->format('H:i') }} WIB</p>
            </div>
        </div>

        <div class="pt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Dokter Penanggung Jawab</span>
                <p class="text-base font-bold text-slate-900">{{ $record->doctor->full_name }}</p>
                <p class="text-xs text-teal-600 font-medium">{{ $record->doctor->specialization }} &bull; SIP: {{ $record->doctor->license_number ?? '-' }}</p>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Diagnosis Utama (ICD-10)</span>
                <p class="text-base font-bold text-slate-900">{{ $record->diagnosis ?? 'Pemeriksaan Kesehatan Rutin' }}</p>
                @if($record->icd10_code)
                    <p class="text-xs font-mono text-slate-500">Kode ICD-10: {{ $record->icd10_code }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Tanda-Tanda Vital (Vitals) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            Tanda Vital Fisik (Vital Signs)
        </h3>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 text-center">
                <span class="text-[11px] text-slate-400 block font-medium">Tekanan Darah</span>
                <span class="text-sm font-bold text-slate-900 font-mono">{{ $record->systolic_bp && $record->diastolic_bp ? "{$record->systolic_bp}/{$record->diastolic_bp}" : '-' }}</span>
                <span class="text-[10px] text-slate-400 block">mmHg</span>
            </div>

            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 text-center">
                <span class="text-[11px] text-slate-400 block font-medium">Detak Jantung</span>
                <span class="text-sm font-bold text-slate-900 font-mono">{{ $record->heart_rate ?? '-' }}</span>
                <span class="text-[10px] text-slate-400 block">bpm</span>
            </div>

            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 text-center">
                <span class="text-[11px] text-slate-400 block font-medium">Laju Napas</span>
                <span class="text-sm font-bold text-slate-900 font-mono">{{ $record->respiratory_rate ?? '-' }}</span>
                <span class="text-[10px] text-slate-400 block">x/menit</span>
            </div>

            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 text-center">
                <span class="text-[11px] text-slate-400 block font-medium">Suhu Tubuh</span>
                <span class="text-sm font-bold text-slate-900 font-mono">{{ $record->temperature ?? '-' }}</span>
                <span class="text-[10px] text-slate-400 block">&deg;C</span>
            </div>

            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 text-center">
                <span class="text-[11px] text-slate-400 block font-medium">Berat Badan</span>
                <span class="text-sm font-bold text-slate-900 font-mono">{{ $record->weight ?? '-' }}</span>
                <span class="text-[10px] text-slate-400 block">kg</span>
            </div>

            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 text-center">
                <span class="text-[11px] text-slate-400 block font-medium">Tinggi Badan</span>
                <span class="text-sm font-bold text-slate-900 font-mono">{{ $record->height ?? '-' }}</span>
                <span class="text-[10px] text-slate-400 block">cm</span>
            </div>
        </div>
    </div>

    <!-- Catatan Medis Klinis (SOAP Format) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 flex items-center gap-2">
            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
            Catatan Perkembangan Medis Klinis (SOAP)
        </h3>

        <div class="space-y-4">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs font-bold text-teal-800 uppercase tracking-wider block mb-1">S - Subjektif (Anamnesis Pasien)</span>
                <p class="text-sm text-slate-700 leading-relaxed">{{ $record->subjective ?? 'Tidak ada catatan subjektif khusus.' }}</p>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs font-bold text-teal-800 uppercase tracking-wider block mb-1">O - Objektif (Pemeriksaan Fisik Dokter)</span>
                <p class="text-sm text-slate-700 leading-relaxed">{{ $record->objective ?? 'Pemeriksaan fisik dalam batas normal.' }}</p>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs font-bold text-teal-800 uppercase tracking-wider block mb-1">A - Asesmen (Analisis & Diagnosis)</span>
                <p class="text-sm text-slate-700 leading-relaxed">{{ $record->assessment ?? ($record->diagnosis ?? 'Pemeriksaan rutin') }}</p>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-xs font-bold text-teal-800 uppercase tracking-wider block mb-1">P - Plan (Rencana Terapi & Tindakan)</span>
                <p class="text-sm text-slate-700 leading-relaxed">{{ $record->plan ?? 'Edukasi dan observasi kondisi berkala.' }}</p>
            </div>
        </div>
    </div>

    <!-- Terapi Resep Obat Terkait -->
    @if($record->prescriptions->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                Resep Obat yang Diresepkan
            </h3>

            @foreach($record->prescriptions as $presc)
                <div class="mb-4 last:mb-0 border border-slate-200 rounded-xl overflow-hidden">
                    <div class="p-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between text-xs">
                        <span class="font-mono font-bold text-slate-800">Kode: {{ $presc->prescription_number ?? $presc->prescription_code }}</span>
                        <span class="font-semibold px-2 py-0.5 rounded {{ $presc->status === 'DISPENSED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $presc->status }}
                        </span>
                    </div>
                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach($presc->items as $item)
                            <div class="p-3 flex items-center justify-between">
                                <div>
                                    <strong class="text-slate-900 text-sm block">{{ $item->medicine->name }}</strong>
                                    <span class="text-slate-500">Dosis: {{ $item->dosage }} &bull; Aturan: {{ $item->frequency }}</span>
                                    @if($item->instructions)
                                        <p class="text-[11px] text-teal-700 italic mt-0.5">{{ $item->instructions }}</p>
                                    @endif
                                </div>
                                <span class="font-mono font-bold text-slate-700 bg-slate-100 px-2 py-1 rounded">
                                    {{ $item->quantity }} {{ $item->medicine->unit }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Audit Lock Notice -->
    <div class="p-4 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 text-xs flex items-center justify-between">
        <span class="flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            Rekam Medis Elektronik Terkunci Permanen (Anti-Tamper Audit Trail)
        </span>
        <span class="font-mono text-[11px]">Versi: {{ $record->versions->count() + 1 }}.0</span>
    </div>
</div>
@endsection
