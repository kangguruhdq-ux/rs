@extends('layouts.portal')

@section('title', 'Pasien Rawat Inap (DPJP)')
@section('page-title', 'Daftar Pasien Rawat Inap & Visite Dokter')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Pasien Rawat Inap (DPJP)</h2>
            <p class="text-xs text-slate-500 mt-1">Daftar pasien rawat inap yang berada di bawah penanganan dokter penanggung jawab pelayanan (DPJP).</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('doctor.inpatient.index', ['scope' => request('scope') === 'all' ? 'my' : 'all']) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition {{ request('scope') === 'all' ? 'bg-teal-50 border-teal-200 text-teal-700' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                {{ request('scope') === 'all' ? 'Tampilkan Pasien Saya Saja' : 'Tampilkan Seluruh Bangsal RS' }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <!-- Operational Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Pasien Aktif Saya (DPJP)</span>
            <div class="text-2xl font-black font-mono text-teal-600">{{ $stats['my_active'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Rawat Inap RS</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ $stats['all_active'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Pasien Dipulangkan (Bulan Ini)</span>
            <div class="text-2xl font-black font-mono text-slate-600">{{ $stats['my_discharged'] }}</div>
        </div>
    </div>

    <!-- Admissions Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                        <th class="py-3.5 px-4">No. Admisi / Tanggal</th>
                        <th class="py-3.5 px-4">Nama Pasien</th>
                        <th class="py-3.5 px-4">Ruang & Tempat Tidur</th>
                        <th class="py-3.5 px-4">Diagnosis Awal</th>
                        <th class="py-3.5 px-3">DPJP</th>
                        <th class="py-3.5 px-3 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($admissions as $adm)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-slate-900 block">{{ $adm->admission_number }}</span>
                                <span class="text-[10px] text-slate-400">{{ $adm->admission_date->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800 block">{{ $adm->patient->full_name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $adm->patient->patient_number }} &bull; {{ $adm->patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-teal-700 block">{{ $adm->bed->room->ward->name ?? '-' }}</span>
                                <span class="text-[10px] text-slate-500">Kamar {{ $adm->bed->room->room_number ?? '-' }} &bull; Bed {{ $adm->bed->bed_number ?? '-' }} ({{ $adm->bed->room->room_class ?? '-' }})</span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 max-w-xs truncate">
                                {{ $adm->diagnosis_initial }}
                            </td>
                            <td class="py-3.5 px-3 text-slate-700">
                                {{ $adm->doctor->user->name ?? 'DPJP' }}
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                    {{ $adm->status === 'ACTIVE' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $adm->status === 'ACTIVE' ? 'Dirawat' : 'Pulang' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('doctor.inpatient.show', $adm) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-semibold shadow-xs transition">
                                    Rekam Medis & Visite &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada pasien rawat inap yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($admissions->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $admissions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
