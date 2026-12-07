@extends('layouts.portal')

@section('title', 'Jadwal & Riwayat Operasi')
@section('page-title', 'Informasi Tindakan Bedah & Operasi')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Perjalanan Tindakan Bedah (Surgery Journey)</h2>
            <p class="text-xs text-slate-500 mt-1">Pantau jadwal operasi, persiapan pra-bedah, dan instruksi pemulihan pasca tindakan.</p>
        </div>
    </div>

    <!-- Active or Upcoming Surgeries -->
    @if($upcomingSurgeries->isNotEmpty())
        <div class="space-y-4">
            <h3 class="text-sm font-bold text-slate-800">Jadwal Operasi Aktif & Mendatang</h3>

            @foreach($upcomingSurgeries as $surg)
                <div class="bg-gradient-to-br from-purple-900 to-indigo-950 rounded-2xl p-6 text-white shadow-xs">
                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                                    {{ $surg->status }}
                                </span>
                                <span class="font-mono text-xs text-purple-200">{{ $surg->surgery_number }}</span>
                            </div>
                            <h3 class="text-xl font-black">{{ $surg->procedure_name }}</h3>
                            <p class="text-xs text-purple-200 mt-1">
                                Dokter Operator: <span class="font-bold text-white">{{ $surg->doctor->user->name ?? 'Spesialis Bedah' }}</span> &bull; 
                                Tanggal: <span class="font-bold text-white">{{ $surg->proposed_date->format('d F Y') }}</span>
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('patient.surgeries.show', $surg) }}" class="px-5 py-2.5 bg-white hover:bg-purple-50 text-purple-900 font-bold text-xs rounded-xl shadow-xs transition">
                                Pantau Perjalanan Operasi &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5 pt-4 border-t border-white/10 text-xs">
                        <div>
                            <span class="text-purple-300 block text-[10px] uppercase">Kamar Operasi</span>
                            <span class="font-bold font-mono">{{ $surg->operatingRoom ? $surg->operatingRoom->code . ' - ' . $surg->operatingRoom->name : 'Dalam Penjadwalan' }}</span>
                        </div>
                        <div>
                            <span class="text-purple-300 block text-[10px] uppercase">Waktu Pelaksanaan</span>
                            <span class="font-bold font-mono">{{ $surg->scheduled_start_time ? $surg->scheduled_start_time->format('H:i') . ' WIB' : 'Menunggu Konfirmasi' }}</span>
                        </div>
                        <div>
                            <span class="text-purple-300 block text-[10px] uppercase">Rencana Anestesi</span>
                            <span class="font-bold">{{ $surg->anesthesia_type }}</span>
                        </div>
                        <div>
                            <span class="text-purple-300 block text-[10px] uppercase">Status Persiapan</span>
                            <span class="font-bold {{ $surg->preop?->readiness_status === 'CLEARED' ? 'text-emerald-300' : 'text-amber-300' }}">
                                {{ $surg->preop?->readiness_status ?? 'NOT_READY' }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Past Surgeries List -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Riwayat Operasi Sebelumnya</h3>
            <span class="text-xs text-slate-400 font-mono">{{ $pastSurgeries->total() }} Tindakan</span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($pastSurgeries as $past)
                <div class="p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover:bg-slate-50 transition text-xs">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-bold text-slate-900">{{ $past->surgery_number }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $past->status === 'COMPLETED' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $past->status }}
                            </span>
                        </div>
                        <h4 class="font-bold text-slate-800 text-sm mt-1">{{ $past->procedure_name }}</h4>
                        <p class="text-slate-500 text-[11px] mt-0.5">
                            Dokter: {{ $past->doctor->user->name ?? '-' }} &bull; Tanggal: {{ $past->proposed_date->format('d/m/Y') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('patient.surgeries.show', $past) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition">
                            Lihat Detail &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">Belum ada riwayat operasi sebelumnya.</div>
            @endforelse
        </div>

        @if($pastSurgeries->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $pastSurgeries->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
