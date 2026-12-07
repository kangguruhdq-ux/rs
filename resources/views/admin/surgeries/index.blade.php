@extends('layouts.portal')

@section('title', 'Manajemen Jadwal Operasi')
@section('page-title', 'Jadwal & Antrean Bedah Sentral')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Manajemen Antrean & Jadwal Operasi</h2>
            <p class="text-xs text-slate-500 mt-1">Penjadwalan kamar bedah, alokasi tim operasi, dan monitoring status pasien pra & pasca operasi.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.operating-rooms.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                Master Kamar Operasi (OK) &rarr;
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800 space-y-1">
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form action="{{ route('admin.surgeries.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 text-xs">
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Cari Operasi / Pasien</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor SUR, nama pasien..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Status Operasi</label>
                <select name="status" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                    <option value="">-- Semua Status --</option>
                    <option value="REQUESTED" {{ request('status') === 'REQUESTED' ? 'selected' : '' }}>REQUESTED (Permintaan Baru)</option>
                    <option value="PRE_OP" {{ request('status') === 'PRE_OP' ? 'selected' : '' }}>PRE_OP (Persiapan)</option>
                    <option value="SCHEDULED" {{ request('status') === 'SCHEDULED' ? 'selected' : '' }}>SCHEDULED (Terjadwal)</option>
                    <option value="READY" {{ request('status') === 'READY' ? 'selected' : '' }}>READY (Siap Operasi)</option>
                    <option value="IN_PROGRESS" {{ request('status') === 'IN_PROGRESS' ? 'selected' : '' }}>IN_PROGRESS (Sedang Berlangsung)</option>
                    <option value="RECOVERY" {{ request('status') === 'RECOVERY' ? 'selected' : '' }}>RECOVERY (PACU)</option>
                    <option value="COMPLETED" {{ request('status') === 'COMPLETED' ? 'selected' : '' }}>COMPLETED (Selesai)</option>
                    <option value="CANCELLED" {{ request('status') === 'CANCELLED' ? 'selected' : '' }}>CANCELLED (Batal)</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kamar Operasi (OK)</label>
                <select name="room_id" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                    <option value="">-- Semua Kamar --</option>
                    @foreach($operatingRooms as $room)
                        <option value="{{ $room->id }}" {{ request('room_id') == $room->id ? 'selected' : '' }}>{{ $room->code }} - {{ $room->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-xl text-xs transition">Filter</button>
                <a href="{{ route('admin.surgeries.index') }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs text-center font-medium">Reset</a>
            </div>
        </form>
    </div>

    <!-- Surgeries Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                        <th class="py-3.5 px-4">No. Operasi / Tanggal</th>
                        <th class="py-3.5 px-4">Pasien</th>
                        <th class="py-3.5 px-4">Tindakan / Indikasi</th>
                        <th class="py-3.5 px-3">Kamar & Waktu</th>
                        <th class="py-3.5 px-3">Dokter Operator</th>
                        <th class="py-3.5 px-3 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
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
                                <span class="font-semibold text-slate-800 block">{{ $surgery->patient->full_name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $surgery->patient->patient_number }} &bull; {{ $surgery->patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-900 block">{{ $surgery->procedure_name }}</span>
                                <span class="text-[10px] text-slate-500">Kategori: {{ $surgery->procedure_category }} | Prioritas: {{ $surgery->priority }}</span>
                            </td>
                            <td class="py-3.5 px-3">
                                @if($surgery->operatingRoom)
                                    <span class="font-semibold font-mono text-purple-700 block">{{ $surgery->operatingRoom->code }}</span>
                                    <span class="text-[10px] text-slate-500">
                                        {{ $surgery->scheduled_start_time ? $surgery->scheduled_start_time->format('d/m H:i') : '-' }} s/d {{ $surgery->scheduled_end_time ? $surgery->scheduled_end_time->format('H:i') : '-' }}
                                    </span>
                                @else
                                    <span class="text-amber-600 font-semibold text-[11px]">Belum Dijadwalkan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-slate-700">
                                {{ $surgery->doctor->user->name ?? 'Spesialis Bedah' }}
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
                                <a href="{{ route('admin.surgeries.show', $surgery) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-purple-50 hover:bg-purple-100 text-purple-700 rounded-lg text-xs font-semibold transition">
                                    Kelola & Jadwalkan &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada jadwal operasi yang cocok dengan filter.</td>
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
