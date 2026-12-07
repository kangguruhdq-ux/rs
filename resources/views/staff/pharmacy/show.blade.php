@extends('layouts.portal')

@section('title', 'Verifikasi Resep #' . ($prescription->prescription_number ?? $prescription->prescription_code))
@section('page-title', 'Dispensing & Penyerahan Obat')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('staff.pharmacy.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Antrean Farmasi
        </a>
    </div>

    <!-- Patient Context Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
            <div>
                <span class="text-xs font-mono font-bold text-teal-700 bg-teal-50 border border-teal-200 px-2.5 py-1 rounded inline-block mb-2">
                    {{ $prescription->prescription_number ?? $prescription->prescription_code }}
                </span>
                <h2 class="text-2xl font-bold text-slate-900">{{ $prescription->patient->full_name }}</h2>
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mt-1">
                    <span>No. RM: <strong class="font-mono text-slate-800">{{ $prescription->patient->medical_record_number }}</strong></span>
                    <span>&bull;</span>
                    <span>Usia: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($prescription->patient->date_of_birth)->age }} Tahun</strong></span>
                    <span>&bull;</span>
                    <span>Dokter Peresep: <strong class="text-slate-800">{{ $prescription->doctor->full_name }}</strong></span>
                </div>
            </div>

            <div class="sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Status Resep</span>
                @php
                    $pBadge = match($prescription->status) {
                        'DISPENSED' => 'bg-emerald-100 text-emerald-800',
                        'PENDING' => 'bg-amber-100 text-amber-800',
                        default => 'bg-slate-100 text-slate-800',
                    };
                @endphp
                <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase {{ $pBadge }}">
                    {{ $prescription->status }}
                </span>
            </div>
        </div>

        @if($prescription->patient->allergy_notes)
            <div class="mt-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs flex items-center gap-3">
                <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <strong>PERINGATAN ALERGI PASIEN:</strong> {{ $prescription->patient->allergy_notes }}
                </div>
            </div>
        @endif
    </div>

    <!-- Items Verification Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Pemeriksaan Ketersediaan Stok Fisik & Aturan Minum</h3>
        </div>

        @php
            $hasInsufficientStock = false;
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Nama Obat</th>
                        <th class="px-6 py-4">Dosis & Aturan Minum</th>
                        <th class="px-6 py-4 text-center">Jumlah Diminta</th>
                        <th class="px-6 py-4 text-center">Stok Gudang</th>
                        <th class="px-6 py-4 text-center">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($prescription->items as $item)
                        @php
                            $available = $item->medicine->stock >= $item->quantity;
                            if (!$available) $hasInsufficientStock = true;
                        @endphp
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $item->medicine->name }}</div>
                                <div class="text-xs font-mono text-slate-400">SKU: {{ $item->medicine->sku }} &bull; {{ $item->medicine->form }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <div>Dosis: <strong>{{ $item->dosage }}</strong> &bull; Frekuensi: <strong>{{ $item->frequency }}</strong></div>
                                @if($item->instructions)
                                    <div class="text-teal-700 italic mt-0.5">{{ $item->instructions }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center font-mono font-bold text-slate-900">
                                {{ $item->quantity }} {{ $item->medicine->unit }}
                            </td>
                            <td class="px-6 py-4 text-center font-mono text-xs text-slate-600">
                                {{ $item->medicine->stock }} {{ $item->medicine->unit }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($available)
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Cukup
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-red-700 bg-red-50 px-2.5 py-0.5 rounded-full border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Tidak Cukup
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Dispense Button Area -->
        <div class="p-6 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                @if($prescription->status === 'DISPENSED')
                    <span class="text-xs text-slate-500">
                        Obat telah diserahkan oleh <strong>{{ $prescription->dispensedBy->name ?? 'Apoteker' }}</strong> pada {{ \Carbon\Carbon::parse($prescription->dispensed_at)->format('d/m/Y H:i') }} WIB.
                    </span>
                @else
                    <span class="text-xs text-slate-500">
                        Klik tombol di samping untuk memotong stok obat secara atomik dan menyelesaikan penyerahan obat ke pasien.
                    </span>
                @endif
            </div>

            @if($prescription->status === 'PENDING')
                <form method="POST" action="{{ route('staff.pharmacy.dispense', $prescription) }}">
                    @csrf
                    <button type="submit" {{ $hasInsufficientStock ? 'disabled' : '' }} class="px-8 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold text-xs transition-colors shadow-xs">
                        Verifikasi & Serahkan Obat ke Pasien
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
