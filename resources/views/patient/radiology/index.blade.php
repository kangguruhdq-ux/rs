@extends('layouts.portal')

@section('title', 'Hasil Radiologi & Imaging')
@section('page_title', 'Hasil Radiologi & Diagnostik')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Riwayat Pemeriksaan Radiologi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar pemeriksaan foto Rontgen, USG, dan CT-Scan beserta hasil ekspertise dokter spesialis radiologi.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
        @if($orders->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <div class="text-slate-500 font-bold text-sm">Belum Ada Riwayat Pemeriksaan Radiologi</div>
                <div class="text-xs text-slate-400 mt-1">Anda belum memiliki riwayat pemeriksaan foto rontgen atau pemindaian di rumah sakit.</div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3.5">No. Order</th>
                            <th class="px-5 py-3.5">Jenis Pemeriksaan</th>
                            <th class="px-5 py-3.5">Dokter Perujuk</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($orders as $o)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-4 whitespace-nowrap font-mono font-bold text-slate-900">
                                    {{ $o->order_number }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-bold text-slate-900">{{ $o->exam_type }}</div>
                                    <div class="text-[11px] text-slate-500 truncate max-w-xs">{{ $o->clinical_indication }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="text-slate-800 font-medium">{{ $o->doctor?->full_name ?? 'Dokter Pemeriksa' }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if($o->status === 'COMPLETED')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Hasil Selesai & Terverifikasi
                                        </span>
                                    @elseif($o->status === 'CANCELLED')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            Dibatalkan
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            Dalam Proses Pemeriksaan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-slate-500">
                                    {{ $o->created_at->format('d/m/Y H:i') }} WIB
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <a href="{{ route('patient.radiology.show', $o) }}" class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs transition">
                                        Lihat Hasil &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
