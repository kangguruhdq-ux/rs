@extends('layouts.portal')

@section('title', 'Detail Resep #' . ($prescription->prescription_number ?? $prescription->prescription_code))
@section('page-title', 'Detail Resep Obat')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('patient.prescriptions.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Resep
        </a>
    </div>

    <!-- Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Kode Resep Elektronik</span>
                <h2 class="text-2xl font-black font-mono text-slate-900">{{ $prescription->prescription_number ?? $prescription->prescription_code }}</h2>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Status Penyerahan Obat</span>
                @php
                    $pStatusColor = match($prescription->status) {
                        'DISPENSED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'PREPARING' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'PENDING' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'CANCELLED' => 'bg-red-50 text-red-700 border-red-200',
                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                    };
                @endphp
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold border {{ $pStatusColor }}">
                    {{ $prescription->status }}
                </span>
            </div>
        </div>

        <div class="pt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Dokter Peresep</span>
                <p class="text-base font-bold text-slate-900">{{ $prescription->doctor->full_name }}</p>
                <p class="text-xs text-teal-600 font-medium">{{ $prescription->doctor->specialization }}</p>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Waktu Peresepan</span>
                <p class="text-sm font-bold text-slate-900">{{ $prescription->created_at->isoFormat('dddd, D MMMM Y') }}</p>
                <p class="text-xs text-slate-500 font-mono">{{ $prescription->created_at->format('H:i') }} WIB</p>
            </div>
        </div>

        @if($prescription->dispensed_at)
            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Diserahkan oleh Farmasi: <strong>{{ $prescription->dispensedBy->name ?? 'Apoteker' }}</strong></span>
                <span>Waktu Serah: <strong>{{ \Carbon\Carbon::parse($prescription->dispensed_at)->format('d/m/Y H:i') }} WIB</strong></span>
            </div>
        @endif
    </div>

    <!-- Items List -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Rincian Obat & Aturan Pakai</h3>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($prescription->items as $item)
                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h4 class="text-base font-bold text-slate-900">{{ $item->medicine->name }}</h4>
                            <span class="text-xs font-mono px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $item->medicine->form }}</span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-0.5">
                            <div>Dosis: <strong class="text-slate-800">{{ $item->dosage }}</strong></div>
                            <div>Frekuensi: <strong class="text-slate-800">{{ $item->frequency }}</strong></div>
                            @if($item->instructions)
                                <div class="text-teal-700 italic">Petunjuk: {{ $item->instructions }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="sm:text-right shrink-0">
                        <span class="text-xs text-slate-400 block font-medium">Jumlah</span>
                        <span class="text-lg font-black font-mono text-slate-900">{{ $item->quantity }}</span>
                        <span class="text-xs text-slate-500">{{ $item->medicine->unit }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
