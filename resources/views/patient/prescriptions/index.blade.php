@extends('layouts.portal')

@section('title', 'Resep Obat Elektronik')
@section('page-title', 'Resep Obat Saya')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Daftar Resep Obat Elektronik (e-Prescription)</h2>
        <p class="text-xs text-slate-500 mt-0.5">Daftar obat-obatan yang diresepkan oleh dokter pemeriksa serta status penyiapan di instalasi farmasi.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($prescriptions->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1">Belum Ada Resep Obat</h3>
                <p class="text-xs text-slate-500">Resep obat elektronik akan muncul di sini setelah dokter meresepkan terapi obat.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Kode Resep</th>
                            <th class="px-6 py-4">Tanggal Resep</th>
                            <th class="px-6 py-4">Dokter Pereseo</th>
                            <th class="px-6 py-4 text-center">Jumlah Item</th>
                            <th class="px-6 py-4 text-center">Status Farmasi</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($prescriptions as $p)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs text-teal-700 bg-teal-50 px-2.5 py-1 rounded-md border border-teal-200">
                                        {{ $p->prescription_number ?? $p->prescription_code }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-800">{{ $p->created_at->isoFormat('D MMMM Y') }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">{{ $p->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $p->doctor->full_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $p->doctor->specialization }}</div>
                                </td>
                                <td class="px-6 py-4 text-center font-bold font-mono">
                                    {{ $p->items->count() }} Obat
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @php
                                        $pStatusColor = match($p->status) {
                                            'DISPENSED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'PREPARING' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'PENDING' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'CANCELLED' => 'bg-red-50 text-red-700 border-red-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $pStatusColor }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <a href="{{ route('patient.prescriptions.show', $p) }}" class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                        Lihat Resep
                                    </a>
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
