@extends('layouts.portal')

@section('title', 'Jadwal Praktik Dokter')
@section('page-title', 'Jadwal Praktik Dokter')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Jadwal Praktik Poliklinik</h2>
            <p class="text-xs text-slate-500 mt-0.5">Atur hari, jam buka praktik dokter, alokasi waktu per pasien, dan kuota harian.</p>
        </div>
        <a href="{{ route('admin.schedules.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Jadwal Baru
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.schedules.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="w-full sm:w-56">
                <select name="doctor_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Dokter</option>
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}" {{ request('doctor_id') == $d->id ? 'selected' : '' }}>{{ $d->full_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-full sm:w-56">
                <select name="clinic_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Poliklinik</option>
                    @foreach($clinics as $c)
                        <option value="{{ $c->id }}" {{ request('clinic_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Filter
            </button>

            @if(request('doctor_id') || request('clinic_id'))
                <a href="{{ route('admin.schedules.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Schedules Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($schedules->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada data jadwal praktik yang sesuai dengan filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Hari Praktik</th>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Poliklinik</th>
                            <th class="px-6 py-4">Jam Sesi</th>
                            <th class="px-6 py-4 text-center">Durasi / Pasien</th>
                            <th class="px-6 py-4 text-center">Kuota Harian</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($schedules as $sch)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-bold text-slate-900 text-xs bg-slate-100 px-2.5 py-1 rounded-md">
                                        {{ $sch->day_name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $sch->doctor->full_name }}</div>
                                    <div class="text-xs text-teal-600 font-medium">{{ $sch->doctor->specialization }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs font-semibold text-slate-800">
                                    {{ $sch->clinic->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-xs font-bold text-slate-900">
                                    {{ substr($sch->start_time, 0, 5) }} - {{ substr($sch->end_time, 0, 5) }} WIB
                                </td>
                                <td class="px-6 py-4 text-center font-mono text-xs">
                                    {{ $sch->consultation_duration }} Menit
                                </td>
                                <td class="px-6 py-4 text-center font-mono font-bold text-xs">
                                    {{ $sch->quota }} Pasien
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $sch->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $sch->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.schedules.edit', $sch) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.schedules.destroy', $sch) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal sesi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $schedules->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
