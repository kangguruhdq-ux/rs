@extends('layouts.portal')

@section('title', 'Manajemen Rawat Inap & Tempat Tidur')
@section('page-title', 'Rawat Inap & Bed Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Tempat Tidur & Pasien Rawat Inap</h2>
            <p class="text-xs text-slate-500 mt-0.5">Monitoring kapasitas bangsal, BOR rumah sakit, dan status pemeliharaan fasilitas kamar.</p>
        </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Tempat Tidur</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ $stats['total_beds'] }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">Seluruh bangsal perawatan</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Terisi (Occupied)</span>
            <div class="text-2xl font-black font-mono text-amber-600">{{ $stats['occupied_beds'] }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">
                BOR: {{ $stats['total_beds'] > 0 ? round(($stats['occupied_beds'] / $stats['total_beds']) * 100, 1) : 0 }}%
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Tersedia (Available)</span>
            <div class="text-2xl font-black font-mono text-emerald-600">{{ $stats['available_beds'] }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">Siap untuk pasien baru</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Pemeliharaan / Perbaikan</span>
            <div class="text-2xl font-black font-mono text-slate-500">{{ $stats['maintenance_beds'] }}</div>
            <span class="text-[11px] text-slate-400 block mt-1">Sterilisasi & perbaikan fasilitas</span>
        </div>
    </div>

    <!-- Ward Bed Visualization -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">Denah Bangsal & Kontrol Status Bed</h3>

        <div class="space-y-6">
            @foreach($wards as $w)
                <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/60">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="font-bold text-slate-900 text-base">{{ $w->name }} ({{ $w->code }})</h4>
                            <span class="text-xs text-slate-500">Kelas: {{ $w->class ?? 'Standar' }} &bull; Lokasi: {{ $w->floor_location ?? 'Lantai 2' }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($w->rooms as $r)
                            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                                <div class="flex items-center justify-between mb-3 border-b border-slate-100 pb-2">
                                    <span class="text-xs font-bold text-slate-800">Kamar {{ $r->room_number }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $r->beds->count() }} Bed</span>
                                </div>

                                <div class="space-y-2">
                                    @foreach($r->beds as $b)
                                        <div class="p-2.5 rounded-lg border flex items-center justify-between text-xs {{ $b->status === 'AVAILABLE' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : ($b->status === 'OCCUPIED' ? 'bg-red-50 border-red-200 text-red-900' : 'bg-slate-100 border-slate-200 text-slate-700') }}">
                                            <div>
                                                <span class="font-bold block font-mono">Bed {{ $b->bed_number }}</span>
                                                <span class="text-[10px] text-slate-500 font-mono">Rp {{ number_format($b->daily_rate, 0, ',', '.') }}/hari</span>
                                                @if($b->status === 'OCCUPIED' && $b->admissions->isNotEmpty())
                                                    <span class="text-[10px] text-red-800 font-semibold block mt-0.5">
                                                        Pasien: {{ $b->admissions->first()->patient->full_name }}
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="text-right">
                                                @if($b->status !== 'OCCUPIED')
                                                    <form method="POST" action="{{ route('admin.inpatient.beds.status', $b) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <select name="status" onchange="this.form.submit()" class="text-[11px] font-semibold p-1 rounded border border-slate-300 bg-white">
                                                            <option value="AVAILABLE" {{ $b->status === 'AVAILABLE' ? 'selected' : '' }}>Available</option>
                                                            <option value="MAINTENANCE" {{ $b->status === 'MAINTENANCE' ? 'selected' : '' }}>Maintenance</option>
                                                            <option value="RESERVED" {{ $b->status === 'RESERVED' ? 'selected' : '' }}>Reserved</option>
                                                        </select>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.inpatient.beds.destroy', $b) }}" onsubmit="return confirm('Hapus tempat tidur Bed {{ $b->bed_number }}?')" class="mt-1">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-[10px] text-red-500 hover:text-red-700 font-semibold" title="Hapus Bed">
                                                            Hapus Bed
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase bg-red-600 text-white">
                                                        TERISI
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
