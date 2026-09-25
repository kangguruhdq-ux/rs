@extends('layouts.portal')

@section('title', 'Riwayat Rekam Medis Pasien')
@section('page-title', 'Rekam Medis Saya')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Riwayat Pemeriksaan & Rekam Medis</h2>
        <p class="text-xs text-slate-500 mt-0.5">Catatan riwayat kunjungan dokter, hasil diagnosis SOAP, dan terapi klinis Anda yang tersimpan secara terenkripsi dan aman.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($records->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1">Belum Ada Rekam Medis</h3>
                <p class="text-xs text-slate-500">Rekam medis akan otomatis tercatat setiap kali Anda menyelesaikan konsultasi dengan dokter.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">No. Rekam Kunjungan</th>
                            <th class="px-6 py-4">Tanggal Kunjungan</th>
                            <th class="px-6 py-4">Dokter Pemeriksa</th>
                            <th class="px-6 py-4">Diagnosis Utama</th>
                            <th class="px-6 py-4">Resep Obat</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($records as $rec)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs text-teal-700 bg-teal-50 px-2.5 py-1 rounded-md border border-teal-200">
                                        {{ $rec->record_number }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-900">{{ \Carbon\Carbon::parse($rec->visit_date)->isoFormat('D MMMM Y') }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">{{ $rec->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $rec->doctor->full_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $rec->doctor->specialization }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800">{{ $rec->diagnosis ?? 'Pemeriksaan Rutin' }}</div>
                                    @if($rec->icd10_code)
                                        <div class="text-[11px] font-mono text-slate-400">ICD-10: {{ $rec->icd10_code }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($rec->prescriptions->isNotEmpty())
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                            {{ $rec->prescriptions->count() }} Resep
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <a href="{{ route('patient.medical-records.show', $rec) }}" class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                        Buka Resume
                                    </a>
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
