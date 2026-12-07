@extends('layouts.portal')

@section('title', 'Detail Rawat Inap ' . $admission->admission_number)
@section('page-title', 'Detail Perawatan Rawat Inap')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('patient.inpatient.index') }}" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">&larr; Kembali</a>
                <span class="text-slate-300">|</span>
                <span class="font-mono font-bold text-slate-800 text-xs">{{ $admission->admission_number }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $admission->status === 'ACTIVE' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                    {{ $admission->status === 'ACTIVE' ? 'Sedang Dirawat' : 'Selesai Rawat' }}
                </span>
            </div>
            <h2 class="text-xl font-black text-slate-900 mt-2">{{ $admission->bed->room->ward->name }} - Kamar {{ $admission->bed->room->room_number }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Tempat Tidur: Bed {{ $admission->bed->bed_number }} &bull; Kelas: {{ $admission->bed->room->room_class }} &bull; DPJP: {{ $admission->doctor->user->name ?? '-' }}</p>
        </div>
    </div>

    <!-- Resume Pemulangan (Jika Sudah Pulang) -->
    @if($admission->status === 'DISCHARGED')
        <div class="bg-emerald-50/70 border border-emerald-200 rounded-2xl p-6 text-xs space-y-3">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <h3 class="text-sm font-bold text-emerald-900">Resume Medis Pemulangan (Discharge Summary)</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-3 bg-white/80 rounded-xl border border-emerald-100">
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">Tanggal Pulang</span>
                    <span class="font-bold text-slate-800 font-mono">{{ $admission->discharge_date ? $admission->discharge_date->format('d/m/Y H:i') : '-' }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">Keadaan Keluar RS</span>
                    <span class="font-bold text-emerald-700">{{ $admission->discharge_condition ?? 'Membaik' }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">Jadwal Kontrol Ulang</span>
                    <span class="font-bold text-indigo-700 font-mono">{{ $admission->follow_up_date ? $admission->follow_up_date->format('d F Y') : 'Sesuai Kebutuhan' }}</span>
                </div>
            </div>

            @if($admission->diagnosis_discharge)
                <div>
                    <span class="text-[10px] text-emerald-800 uppercase font-bold block">Diagnosis Pemulangan:</span>
                    <p class="text-slate-800 font-medium mt-0.5">{{ $admission->diagnosis_discharge }}</p>
                </div>
            @endif

            @if($admission->home_instructions)
                <div class="p-3 bg-white rounded-xl border border-emerald-100">
                    <span class="text-[10px] text-emerald-800 uppercase font-bold block">Instruksi Dokter untuk di Rumah:</span>
                    <p class="text-slate-700 mt-1 whitespace-pre-line leading-relaxed">{{ $admission->home_instructions }}</p>
                </div>
            @endif
        </div>
    @endif

    <!-- Daily Visite & Progress Log -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3">Kunjungan Dokter & Perkembangan Pasien</h3>

        <div class="space-y-3">
            @forelse($admission->doctorVisits as $visit)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs space-y-2">
                    <div class="flex items-center justify-between border-b border-slate-200/60 pb-2">
                        <span class="font-bold text-slate-800">{{ $visit->doctor->user->name ?? 'Dokter DPJP' }}</span>
                        <span class="font-mono text-slate-400 text-[11px]">{{ $visit->visit_datetime->format('d/m/Y - H:i') }} WIB</span>
                    </div>
                    <div class="text-slate-600">
                        <span class="font-semibold text-slate-700">Analisis Klinis:</span> {{ $visit->assessment }}
                    </div>
                    @if($visit->orders)
                        <div class="text-teal-800 bg-teal-50 p-2.5 rounded-lg border border-teal-200 font-medium">
                            <span class="font-bold text-[10px] uppercase block">Instruksi:</span> {{ $visit->orders }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-6 text-xs text-slate-400">Belum ada catatan visite dokter.</div>
            @endforelse
        </div>
    </div>

    <!-- Inpatient Medications -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3">Obat yang Diberikan Selama Rawat Inap</h3>

        <div class="space-y-2">
            @forelse($admission->inpatientMedications as $med)
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                    <div>
                        <span class="font-bold text-slate-900 block">{{ $med->medicine->name }}</span>
                        <span class="text-[11px] text-slate-500">Dosis: {{ $med->dose_given }} &bull; Rute: {{ $med->route }}</span>
                    </div>
                    <div class="text-right">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $med->status === 'GIVEN' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $med->status }}
                        </span>
                        <span class="text-[10px] text-slate-400 block mt-0.5 font-mono">{{ $med->administered_at->format('d/m H:i') }}</span>
                    </div>
                </div>
            @empty
                <div class="text-center py-6 text-xs text-slate-400">Belum ada riwayat obat yang tercatat.</div>
            @endforelse
        </div>
    </div>

</div>
@endsection
