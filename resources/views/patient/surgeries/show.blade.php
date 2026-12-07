@extends('layouts.portal')

@section('title', 'Perjalanan Operasi ' . $surgery->surgery_number)
@section('page-title', 'Detail Perjalanan Operasi')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('patient.surgeries.index') }}" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">&larr; Kembali</a>
                <span class="text-slate-300">|</span>
                <span class="font-mono font-bold text-slate-800 text-xs">{{ $surgery->surgery_number }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                    @if($surgery->status === 'COMPLETED') bg-emerald-100 text-emerald-800
                    @elseif($surgery->status === 'IN_PROGRESS') bg-rose-100 text-rose-800 animate-pulse
                    @elseif($surgery->status === 'RECOVERY') bg-amber-100 text-amber-800
                    @elseif($surgery->status === 'READY') bg-teal-100 text-teal-800
                    @elseif($surgery->status === 'SCHEDULED') bg-purple-100 text-purple-800
                    @elseif($surgery->status === 'CANCELLED') bg-slate-100 text-slate-700
                    @else bg-blue-100 text-blue-800 @endif">
                    {{ $surgery->status }}
                </span>
            </div>
            <h2 class="text-xl font-black text-slate-900 mt-2">{{ $surgery->procedure_name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Dokter Operator: <span class="font-bold text-slate-700">{{ $surgery->doctor->user->name ?? '-' }}</span> &bull; Rencana: {{ $surgery->proposed_date->format('d F Y') }}</p>
        </div>
    </div>

    <!-- Surgery Journey Tracker -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-3">
        <h3 class="text-sm font-bold text-slate-900">Status Perjalanan Tindakan (Surgery Journey)</h3>
        
        <div class="grid grid-cols-2 md:grid-cols-6 gap-2 text-center text-xs">
            <div class="p-2.5 rounded-xl {{ in_array($surgery->status, ['REQUESTED', 'PRE_OP', 'SCHEDULED', 'READY', 'IN_PROGRESS', 'RECOVERY', 'COMPLETED']) ? 'bg-teal-50 text-teal-800 font-bold border border-teal-200' : 'bg-slate-50 text-slate-400' }}">
                1. Rencana Usulan
            </div>
            <div class="p-2.5 rounded-xl {{ in_array($surgery->status, ['PRE_OP', 'SCHEDULED', 'READY', 'IN_PROGRESS', 'RECOVERY', 'COMPLETED']) ? 'bg-teal-50 text-teal-800 font-bold border border-teal-200' : 'bg-slate-50 text-slate-400' }}">
                2. Persiapan Pra-Bedah
            </div>
            <div class="p-2.5 rounded-xl {{ in_array($surgery->status, ['SCHEDULED', 'READY', 'IN_PROGRESS', 'RECOVERY', 'COMPLETED']) ? 'bg-teal-50 text-teal-800 font-bold border border-teal-200' : 'bg-slate-50 text-slate-400' }}">
                3. Terjadwal di OK
            </div>
            <div class="p-2.5 rounded-xl {{ in_array($surgery->status, ['IN_PROGRESS', 'RECOVERY', 'COMPLETED']) ? 'bg-rose-50 text-rose-800 font-bold border border-rose-200' : 'bg-slate-50 text-slate-400' }}">
                4. Masuk Kamar Operasi
            </div>
            <div class="p-2.5 rounded-xl {{ in_array($surgery->status, ['RECOVERY', 'COMPLETED']) ? 'bg-amber-50 text-amber-800 font-bold border border-amber-200' : 'bg-slate-50 text-slate-400' }}">
                5. Ruang Pemulihan (PACU)
            </div>
            <div class="p-2.5 rounded-xl {{ $surgery->status === 'COMPLETED' ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200' : 'bg-slate-50 text-slate-400' }}">
                6. Selesai
            </div>
        </div>
    </div>

    <!-- Pre-Operative Preparation Checklist for Patient -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4 text-xs">
        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3">Petunjuk & Persiapan Pasien Pra-Bedah</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                <div class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">1</div>
                <div>
                    <span class="font-bold text-slate-900 block">Puasa Sebelum Operasi</span>
                    <p class="text-slate-500 text-[11px] mt-0.5">Puasa makan & minum minimal 6 - 8 jam sebelum tindakan bedah sesuai instruksi anestesi.</p>
                </div>
            </div>

            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                <div class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">2</div>
                <div>
                    <span class="font-bold text-slate-900 block">Surat Persetujuan (Informed Consent)</span>
                    <p class="text-slate-500 text-[11px] mt-0.5">
                        Status: <b class="{{ $surgery->consent?->consent_status === 'ACCEPTED' ? 'text-emerald-600' : 'text-amber-600' }}">{{ $surgery->consent?->consent_status ?? 'Menunggu Tanda Tangan' }}</b>.
                    </p>
                </div>
            </div>

            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                <div class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">3</div>
                <div>
                    <span class="font-bold text-slate-900 block">Kamar Bedah & Lokasi</span>
                    <p class="text-slate-500 text-[11px] mt-0.5">
                        {{ $surgery->operatingRoom ? $surgery->operatingRoom->name . ' (' . ($surgery->operatingRoom->location ?? 'Gedung Bedah') . ')' : 'Ruangan akan dikonfirmasi tim bedah.' }}
                    </p>
                </div>
            </div>

            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                <div class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">4</div>
                <div>
                    <span class="font-bold text-slate-900 block">Barang Bawaan & Perhiasan</span>
                    <p class="text-slate-500 text-[11px] mt-0.5">Harap lepas semua perhiasan, kacamata, lensa kontak, dan gigi palsu sebelum masuk kamar operasi.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Post-Operative Instructions if available -->
    @if($surgery->record?->post_op_instructions)
        <div class="bg-purple-50/70 border border-purple-200 rounded-2xl p-6 text-xs space-y-2">
            <h3 class="text-sm font-bold text-purple-900">Instruksi Dokter Pasca-Bedah</h3>
            <p class="text-purple-900 whitespace-pre-line leading-relaxed font-medium">{{ $surgery->record->post_op_instructions }}</p>
        </div>
    @endif

</div>
@endsection
