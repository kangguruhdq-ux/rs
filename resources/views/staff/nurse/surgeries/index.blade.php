@extends('layouts.portal')

@section('title', 'Monitoring Bedah & Pemulihan (PACU)')
@section('page-title', 'Kamar Operasi & Ruang Pemulihan (PACU)')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Monitoring Kamar Bedah & PACU</h2>
            <p class="text-xs text-slate-500 mt-1">Pantau kesiapan pra-bedah, pasien intra-operasi, dan ruang pemulihan pasca anestesi (PACU).</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('staff.nurse.index') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                &larr; Bangsal Rawat Inap
            </a>
        </div>
    </div>

    <!-- Surgeries Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                        <th class="py-3.5 px-4">No. Operasi</th>
                        <th class="py-3.5 px-4">Pasien</th>
                        <th class="py-3.5 px-4">Tindakan Bedah</th>
                        <th class="py-3.5 px-3">Kamar & Operator</th>
                        <th class="py-3.5 px-3 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($surgeries as $surg)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-slate-900 block">{{ $surg->surgery_number }}</span>
                                <span class="text-[10px] text-slate-400">{{ $surg->proposed_date->format('d/m/Y') }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800 block">{{ $surg->patient->full_name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $surg->patient->patient_number }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-900 block">{{ $surg->procedure_name }}</span>
                                <span class="text-[10px] text-slate-500">{{ $surg->procedure_category }} &bull; {{ $surg->anesthesia_type }}</span>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="font-semibold text-purple-700 block font-mono">{{ $surg->operatingRoom->code ?? 'OK' }}</span>
                                <span class="text-[10px] text-slate-500">{{ $surg->doctor->user->name ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                    @if($surg->status === 'COMPLETED') bg-emerald-100 text-emerald-800
                                    @elseif($surg->status === 'IN_PROGRESS') bg-rose-100 text-rose-800 animate-pulse
                                    @elseif($surg->status === 'RECOVERY') bg-amber-100 text-amber-800
                                    @elseif($surg->status === 'READY') bg-teal-100 text-teal-800
                                    @elseif($surg->status === 'SCHEDULED') bg-purple-100 text-purple-800
                                    @elseif($surg->status === 'CANCELLED') bg-slate-100 text-slate-700
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ $surg->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('staff.nurse.surgeries.show', $surg) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-teal-50 hover:bg-teal-100 text-teal-700 rounded-lg text-xs font-semibold transition">
                                    Monitoring & PACU &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Tidak ada tindakan bedah tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($surgeries->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $surgeries->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
