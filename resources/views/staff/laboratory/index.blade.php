@extends('layouts.portal')

@section('title', 'Instalasi Laboratorium')
@section('page-title', 'Laboratorium & Patologi Klinik')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Antrean Pemeriksaan Laboratorium</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola pengambilan sampel spesimen darah/urin dan penginputan hasil analisis klinis.</p>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
        <a href="{{ route('staff.laboratory.index', ['status' => 'ORDERED']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors flex items-center gap-1.5 {{ $status === 'ORDERED' ? 'bg-teal-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            <span>Menunggu Sampel</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono {{ $status === 'ORDERED' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-800' }}">
                {{ $counts['ordered'] }}
            </span>
        </a>

        <a href="{{ route('staff.laboratory.index', ['status' => 'SAMPLE_COLLECTED']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors flex items-center gap-1.5 {{ $status === 'SAMPLE_COLLECTED' ? 'bg-teal-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            <span>Sampel Diambil (Proses Analisis)</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono {{ $status === 'SAMPLE_COLLECTED' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                {{ $counts['sample_collected'] }}
            </span>
        </a>

        <a href="{{ route('staff.laboratory.index', ['status' => 'VERIFIED']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-colors flex items-center gap-1.5 {{ $status === 'VERIFIED' ? 'bg-teal-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            <span>Hasil Terverifikasi</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono {{ $status === 'VERIFIED' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                {{ $counts['verified'] }}
            </span>
        </a>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($orders->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada order laboratorium dengan status {{ $status }} saat ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">No. Order Lab</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Dokter Perujuk</th>
                            <th class="px-6 py-4">Item Uji</th>
                            <th class="px-6 py-4">Waktu Order</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($orders as $o)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-xs text-slate-900">
                                    {{ $o->order_number }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $o->patient->full_name }}</div>
                                    <div class="text-xs font-mono text-slate-400">RM: {{ $o->patient->medical_record_number }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    {{ $o->doctor->full_name }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="space-y-0.5">
                                        @foreach($o->items as $it)
                                            <div>&bull; {{ $it->test_name }}</div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    <div>{{ $o->created_at->format('d/m/Y') }}</div>
                                    <div class="text-slate-400 font-mono">{{ $o->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <a href="{{ route('staff.laboratory.show', $o) }}" class="inline-block px-3.5 py-1.5 rounded-lg {{ $o->status === 'ORDERED' ? 'bg-teal-600 hover:bg-teal-700 text-white font-bold' : ($o->status === 'SAMPLE_COLLECTED' ? 'bg-amber-500 hover:bg-amber-600 text-white font-bold' : 'border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold') }} transition-colors">
                                        {{ $o->status === 'ORDERED' ? 'Ambil Sampel' : ($o->status === 'SAMPLE_COLLECTED' ? 'Input Hasil Uji' : 'Lihat Hasil') }}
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
