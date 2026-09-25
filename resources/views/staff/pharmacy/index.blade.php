@extends('layouts.portal')

@section('title', 'Instalasi Farmasi')
@section('page-title', 'Farmasi & Dispensing Obat')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Dispensing Resep Obat Elektronik</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola penyiapan, peracikan, dan penyerahan obat resep rawat jalan.</p>
        </div>
        <a href="{{ route('staff.pharmacy.inventory') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            Kelola Stok & Inventaris Obat
        </a>
    </div>

    <!-- Status Tabs -->
    <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
        <a href="{{ route('staff.pharmacy.index', ['status' => 'PENDING']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors flex items-center gap-2 {{ $status === 'PENDING' ? 'bg-teal-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            <span>Resep Menunggu Disiapkan</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono {{ $status === 'PENDING' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800 font-bold' }}">
                {{ $counts['pending'] }}
            </span>
        </a>

        <a href="{{ route('staff.pharmacy.index', ['status' => 'DISPENSED']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors flex items-center gap-2 {{ $status === 'DISPENSED' ? 'bg-teal-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            <span>Selesai Diserahkan</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono {{ $status === 'DISPENSED' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800 font-bold' }}">
                {{ $counts['dispensed'] }}
            </span>
        </a>
    </div>

    <!-- Prescriptions Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($prescriptions->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada resep obat dengan status {{ $status }} saat ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Kode Resep</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Dokter Peresep</th>
                            <th class="px-6 py-4">Daftar Obat</th>
                            <th class="px-6 py-4">Waktu Peresepan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($prescriptions as $p)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-xs text-slate-900">
                                    {{ $p->prescription_code }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $p->patient->full_name }}</div>
                                    <div class="text-xs font-mono text-slate-400">RM: {{ $p->patient->medical_record_number }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs font-semibold text-slate-800">
                                    {{ $p->doctor->full_name }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="space-y-1">
                                        @foreach($p->items->take(2) as $item)
                                            <div>&bull; {{ $item->medicine->name }} ({{ $item->quantity }} {{ $item->medicine->unit }})</div>
                                        @endforeach
                                        @if($p->items->count() > 2)
                                            <span class="text-[10px] text-slate-400 font-bold">+{{ $p->items->count() - 2 }} obat lainnya</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    <div>{{ $p->created_at->format('d/m/Y') }}</div>
                                    <div class="text-slate-400 font-mono">{{ $p->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <a href="{{ route('staff.pharmacy.show', $p) }}" class="inline-block px-3.5 py-1.5 rounded-lg {{ $p->status === 'PENDING' ? 'bg-teal-600 hover:bg-teal-700 text-white font-bold' : 'border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold' }} transition-colors">
                                        {{ $p->status === 'PENDING' ? 'Proses Serah Obat' : 'Rincian' }}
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
