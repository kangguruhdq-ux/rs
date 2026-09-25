@extends('layouts.portal')

@section('title', 'Hasil Lab #' . $order->order_number)
@section('page-title', 'Detail Hasil Laboratorium')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('patient.laboratory.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Hasil Lab
        </a>
    </div>

    <!-- Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Nomor Order Pemeriksaan</span>
                <h2 class="text-2xl font-black font-mono text-slate-900">{{ $order->order_number }}</h2>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Status Hasil Uji</span>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $order->status === 'COMPLETED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $order->status }}
                </span>
            </div>
        </div>

        <div class="pt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Dokter Pengirim</span>
                <p class="text-base font-bold text-slate-900">{{ $order->doctor->full_name }}</p>
                <p class="text-xs text-teal-600 font-medium">{{ $order->doctor->specialization }}</p>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Waktu Permintaan</span>
                <p class="text-sm font-bold text-slate-900">{{ $order->created_at->isoFormat('dddd, D MMMM Y') }}</p>
                <p class="text-xs text-slate-500 font-mono">{{ $order->created_at->format('H:i') }} WIB</p>
            </div>
        </div>
    </div>

    <!-- Test Results Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Hasil Pemeriksaan Analisis Klinis</h3>
            @if($order->result && $order->result->verifiedBy)
                <span class="text-xs text-emerald-700 font-medium flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Diverifikasi: {{ $order->result->verifiedBy->name }}
                </span>
            @endif
        </div>

        @if($order->result && $order->result->items->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Parameter Pemeriksaan</th>
                            <th class="px-6 py-4 text-right">Hasil Uji</th>
                            <th class="px-6 py-4 text-center">Satuan</th>
                            <th class="px-6 py-4">Nilai Rujukan</th>
                            <th class="px-6 py-4 text-center">Indikator</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($order->result->items as $item)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    {{ $item->test_name }}
                                </td>
                                <td class="px-6 py-4 text-right font-mono font-bold text-base text-slate-900">
                                    {{ $item->result_value }}
                                </td>
                                <td class="px-6 py-4 text-center font-mono text-xs text-slate-500">
                                    {{ $item->unit ?? '-' }}
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-slate-600">
                                    {{ $item->reference_range ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $flagBadge = match($item->flag) {
                                            'NORMAL' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'HIGH' => 'bg-red-50 text-red-700 border-red-200 font-bold',
                                            'LOW' => 'bg-blue-50 text-blue-700 border-blue-200 font-bold',
                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs border {{ $flagBadge }}">
                                        {{ $item->flag ?? 'NORMAL' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($order->result->notes)
                <div class="p-6 bg-slate-50 border-t border-slate-100">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-1">Catatan Kesimpulan / Interpretasi Analis:</span>
                    <p class="text-xs text-slate-700 leading-relaxed">{{ $order->result->notes }}</p>
                </div>
            @endif
        @else
            <div class="p-12 text-center text-slate-500 text-sm">
                Sampel sedang dalam proses pengujian di laboratorium. Hasil akan otomatis diperbarui setelah proses verifikasi oleh dokter spesialis patologi.
            </div>
        @endif
    </div>
</div>
@endsection
