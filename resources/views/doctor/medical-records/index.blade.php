@extends('layouts.portal')

@section('title', 'Rekam Medis Pasien')
@section('page-title', 'Arsip Rekam Medis')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Arsip Rekam Medis Pasien</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar rekam medis pasien yang pernah Anda periksa dan tangani.</p>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('doctor.medical-records.index') }}" class="flex items-center gap-3">
            <div class="flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pasien atau nomor rekam medis (RM)..." class="w-full px-4 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>
            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('doctor.medical-records.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Records Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($records->isEmpty())
            <div class="p-12 text-center text-slate-500 text-xs">
                Tidak ada data rekam medis yang tercatat.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">No. Rekam</th>
                            <th class="px-6 py-4">Tanggal Kunjungan</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Diagnosis</th>
                            <th class="px-6 py-4 text-center">Resep / Lab</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($records as $rec)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs text-teal-700 bg-teal-50 border border-teal-200 px-2 py-0.5 rounded">
                                        {{ $rec->record_number }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-900">{{ \Carbon\Carbon::parse($rec->visit_date)->isoFormat('D MMMM Y') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $rec->patient->full_name }}</div>
                                    <div class="text-xs font-mono text-slate-400">RM: {{ $rec->patient->medical_record_number }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800">{{ $rec->diagnosis }}</div>
                                    @if($rec->icd10_code)
                                        <div class="text-[11px] font-mono text-slate-400">ICD: {{ $rec->icd10_code }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-xs">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 font-mono text-slate-700">
                                        {{ $rec->prescriptions->count() }} Rx &bull; {{ $rec->labOrders->count() }} Lab
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('doctor.medical-records.show', $rec) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                            Buka
                                        </a>
                                        <a href="{{ route('doctor.medical-records.edit', $rec) }}" class="px-3 py-1.5 rounded-lg border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-800 font-semibold transition-colors">
                                            Amendemen
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $records->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
