@extends('layouts.portal')

@section('title', 'Resep Obat Elektronik (e-Prescription)')
@section('page-title', 'Resep Obat & Terapi Farmasi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Riwayat e-Prescription Dokter</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar resep obat yang diterbitkan langsung ke Instalasi Farmasi rumah sakit.</p>
        </div>
        <a href="{{ route('doctor.prescriptions.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            + Buat Resep Obat Baru
        </a>
    </div>

    <!-- Prescriptions Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($prescriptions->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                <p class="text-sm font-semibold text-slate-700">Belum ada resep obat yang diterbitkan.</p>
                <p class="text-xs text-slate-400 mt-1">Klik tombol "+ Buat Resep Obat Baru" di atas untuk mengirim resep langsung ke farmasi.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Kode Resep</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Daftar Obat</th>
                            <th class="px-6 py-4">Status Farmasi</th>
                            <th class="px-6 py-4">Waktu Dibuat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($prescriptions as $p)
                            <tr class="hover:bg-slate-50/60 transition-colors text-xs">
                                <td class="px-6 py-4 font-mono font-bold text-teal-800">
                                    {{ $p->prescription_number }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $p->patient->full_name }}</div>
                                    <div class="text-slate-400 font-mono text-[11px]">RM: {{ $p->patient->medical_record_number }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="space-y-1">
                                        @foreach($p->items as $item)
                                            <div>&bull; {{ $item->medicine->name }} ({{ $item->quantity }} {{ $item->medicine->unit }}) - <span class="italic text-slate-500">{{ $item->dosage }}, {{ $item->frequency }}</span></div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $badgeClass = match($p->status) {
                                            'DISPENSED' => 'bg-emerald-100 text-emerald-800',
                                            'PENDING' => 'bg-amber-100 text-amber-800',
                                            'PROCESSING' => 'bg-blue-100 text-blue-800',
                                            'READY' => 'bg-purple-100 text-purple-800',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $badgeClass }}">
                                        {{ $p->status }}
                                    </span>
                                    @if($p->status === 'DISPENSED' && $p->dispensedBy)
                                        <div class="text-[10px] text-slate-400 mt-0.5">Diserahkan oleh: {{ $p->dispensedBy->name }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-500">
                                    <div>{{ $p->created_at->format('d/m/Y') }}</div>
                                    <div class="text-[10px] font-mono text-slate-400">{{ $p->created_at->format('H:i') }} WIB</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $prescriptions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
