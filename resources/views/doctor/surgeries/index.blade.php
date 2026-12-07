@extends('layouts.portal')

@section('title', 'Jadwal & Laporan Operasi')
@section('page-title', 'Kamar Operasi & Tindakan Bedah')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Jadwal Tindakan & Laporan Operasi</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola permohonan bedah, verifikasi pra-operasi, mulai operasi, dan pengisian laporan operasi digital.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('doctor.surgeries.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                + Rencana Operasi Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <!-- Operational Statistics -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Tindakan</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600 block mb-1">Pra-Bedah / Persiapan</span>
            <div class="text-2xl font-black font-mono text-blue-600">{{ $stats['requested'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-purple-600 block mb-1">Terjadwal & Siap</span>
            <div class="text-2xl font-black font-mono text-purple-600">{{ $stats['scheduled'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-rose-600 block mb-1">Sedang Operasi</span>
            <div class="text-2xl font-black font-mono text-rose-600 animate-pulse">{{ $stats['in_progress'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600 block mb-1">Ruang PACU / Pulih</span>
            <div class="text-2xl font-black font-mono text-amber-600">{{ $stats['recovery'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 block mb-1">Selesai Lengkap</span>
            <div class="text-2xl font-black font-mono text-emerald-600">{{ $stats['completed'] }}</div>
        </div>
    </div>

    <!-- Table of Surgeries -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                        <th class="py-3.5 px-4">No. Operasi / Tanggal</th>
                        <th class="py-3.5 px-4">Pasien</th>
                        <th class="py-3.5 px-4">Nama Tindakan</th>
                        <th class="py-3.5 px-3">Kamar & Waktu</th>
                        <th class="py-3.5 px-3 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi Klinis</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($surgeries as $surgery)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-slate-900 block">{{ $surgery->surgery_number }}</span>
                                <span class="text-[10px] text-slate-400">Usulan: {{ $surgery->proposed_date->format('d/m/Y') }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800 block">{{ $surgery->patient->full_name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $surgery->patient->patient_number }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-900 block">{{ $surgery->procedure_name }}</span>
                                <span class="text-[10px] text-slate-500">Kat: {{ $surgery->procedure_category }} | {{ $surgery->priority }}</span>
                            </td>
                            <td class="py-3.5 px-3">
                                @if($surgery->operatingRoom)
                                    <span class="font-semibold text-purple-700 block font-mono">{{ $surgery->operatingRoom->code }}</span>
                                    <span class="text-[10px] text-slate-500">{{ $surgery->scheduled_start_time ? $surgery->scheduled_start_time->format('H:i') : '-' }} WIB</span>
                                @else
                                    <span class="text-amber-600 font-semibold text-[11px]">Menunggu Jadwal OK</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                    @if($surgery->status === 'COMPLETED') bg-emerald-100 text-emerald-800
                                    @elseif($surgery->status === 'IN_PROGRESS') bg-rose-100 text-rose-800 animate-pulse
                                    @elseif($surgery->status === 'RECOVERY') bg-amber-100 text-amber-800
                                    @elseif($surgery->status === 'READY') bg-teal-100 text-teal-800
                                    @elseif($surgery->status === 'SCHEDULED') bg-purple-100 text-purple-800
                                    @elseif($surgery->status === 'CANCELLED') bg-slate-100 text-slate-700
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ $surgery->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('doctor.surgeries.show', $surgery) }}" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium">
                                        Detail
                                    </a>

                                    @if(in_array($surgery->status, ['REQUESTED', 'PRE_OP', 'SCHEDULED']))
                                        <a href="{{ route('doctor.surgeries.preop', $surgery) }}" class="px-2.5 py-1 bg-teal-50 hover:bg-teal-100 text-teal-700 rounded-lg text-xs font-semibold">
                                            Pre-Op
                                        </a>
                                    @endif

                                    @if(in_array($surgery->status, ['SCHEDULED', 'READY']))
                                        <form action="{{ route('doctor.surgeries.start', $surgery) }}" method="POST" onsubmit="return confirm('Mulai tindakan operasi sekarang?');" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-semibold shadow-xs">
                                                Mulai OK
                                            </button>
                                        </form>
                                    @endif

                                    @if($surgery->status === 'IN_PROGRESS')
                                        <a href="{{ route('doctor.surgeries.record', $surgery) }}" class="px-2.5 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-semibold shadow-xs animate-pulse">
                                            Isi Laporan
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada data tindakan operasi.</td>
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
