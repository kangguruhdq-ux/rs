@extends('layouts.portal')

@section('title', 'Rawat Inap Saya')
@section('page-title', 'Informasi Perawatan Rawat Inap')

@section('content')
<div class="space-y-6">

    <!-- Active Admission Banner if currently admitted -->
    @if($activeAdmission)
        <div class="bg-gradient-to-r from-teal-700 to-teal-900 rounded-2xl p-6 text-white shadow-xs">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs mb-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Sedang Dirawat Inap
                    </span>
                    <h2 class="text-xl font-black">{{ $activeAdmission->bed->room->ward->name }} - Kamar {{ $activeAdmission->bed->room->room_number }}</h2>
                    <p class="text-xs text-teal-100 mt-1">
                        Tempat Tidur: <span class="font-bold font-mono">Bed {{ $activeAdmission->bed->bed_number }}</span> (Kelas: {{ $activeAdmission->bed->room->room_class }}) &bull; 
                        DPJP: <span class="font-bold">{{ $activeAdmission->doctor->user->name ?? 'Dokter Spesialis' }}</span>
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('patient.inpatient.show', $activeAdmission) }}" class="px-5 py-2.5 bg-white hover:bg-teal-50 text-teal-900 font-bold text-xs rounded-xl shadow-xs transition">
                        Lihat Detail Rawat Inap &rarr;
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5 pt-4 border-t border-white/10 text-xs">
                <div>
                    <span class="text-teal-200 block text-[10px] uppercase">No. Admisi</span>
                    <span class="font-mono font-bold">{{ $activeAdmission->admission_number }}</span>
                </div>
                <div>
                    <span class="text-teal-200 block text-[10px] uppercase">Tanggal Masuk</span>
                    <span class="font-bold">{{ $activeAdmission->admission_date->format('d M Y - H:i') }}</span>
                </div>
                <div>
                    <span class="text-teal-200 block text-[10px] uppercase">Lama Rawat</span>
                    <span class="font-bold">{{ max(1, (int) $activeAdmission->admission_date->diffInDays(now())) }} Hari</span>
                </div>
                <div>
                    <span class="text-teal-200 block text-[10px] uppercase">Diagnosis Awal</span>
                    <span class="font-medium truncate block">{{ $activeAdmission->diagnosis_initial }}</span>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Status Rawat Inap</h3>
                <p class="text-xs text-slate-500 mt-0.5">Saat ini Anda tidak memiliki perawatan rawat inap yang sedang aktif.</p>
            </div>
            <a href="{{ route('patient.appointments.create') }}" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl shadow-xs transition">
                Daftar Poliklinik &rarr;
            </a>
        </div>
    @endif

    <!-- Past Admissions List -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Riwayat Perawatan Rawat Inap Sebelumnya</h3>
            <span class="text-xs text-slate-400 font-mono">{{ $pastAdmissions->total() }} Riwayat</span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($pastAdmissions as $past)
                <div class="p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover:bg-slate-50 transition text-xs">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-bold text-slate-900">{{ $past->admission_number }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700">{{ $past->status }}</span>
                        </div>
                        <h4 class="font-bold text-slate-800 text-sm mt-1">{{ $past->bed->room->ward->name }} &bull; Kamar {{ $past->bed->room->room_number }}</h4>
                        <p class="text-slate-500 text-[11px] mt-0.5">
                            DPJP: {{ $past->doctor->user->name ?? '-' }} &bull; 
                            Masuk: {{ $past->admission_date->format('d/m/Y') }} s/d Pulang: {{ $past->discharge_date ? $past->discharge_date->format('d/m/Y') : '-' }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('patient.inpatient.show', $past) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition">
                            Lihat Resume &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">Belum ada riwayat rawat inap sebelumnya.</div>
            @endforelse
        </div>

        @if($pastAdmissions->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $pastAdmissions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
