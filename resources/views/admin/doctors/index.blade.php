@extends('layouts.portal')

@section('title', 'Master Data Dokter')
@section('page-title', 'Master Data Dokter Spesialis')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Dokter Spesialis</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akun, nomor izin praktik (SIP), poliklinik penempatan, dan status aktif dokter.</p>
        </div>
        <a href="{{ route('admin.doctors.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Dokter Baru
        </a>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.doctors.index') }}" class="flex items-center gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama dokter atau spesialisasi..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>
            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.doctors.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Doctors Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($doctors->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada data dokter yang ditemukan.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Dokter & Spesialisasi</th>
                            <th class="px-6 py-4">Poliklinik</th>
                            <th class="px-6 py-4">SIP / Lisensi</th>
                            <th class="px-6 py-4">Kontak Akun</th>
                            <th class="px-6 py-4 text-center">Jadwal Aktif</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($doctors as $doc)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                            <img src="{{ $doc->photo_url }}" alt="{{ $doc->full_name }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900">{{ $doc->full_name }}</div>
                                            <div class="text-xs text-teal-600 font-medium">{{ $doc->specialization }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs font-semibold text-slate-800">
                                    {{ $doc->clinic->name ?? 'Poliklinik' }}
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-slate-500">
                                    {{ $doc->license_number ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div>{{ $doc->user->email ?? '-' }}</div>
                                    <div class="text-slate-400 font-mono">{{ $doc->user->phone ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-center font-mono font-bold text-xs">
                                    {{ $doc->schedules->where('status', 'ACTIVE')->count() }} Sesi
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $dColor = match($doc->status) {
                                            'ACTIVE' => 'bg-emerald-50 text-emerald-700',
                                            'ON_LEAVE' => 'bg-amber-50 text-amber-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $dColor }}">
                                        {{ $doc->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('doctors.show', $doc) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg border border-teal-200 bg-teal-50 hover:bg-teal-100 text-teal-700 font-semibold transition-colors flex items-center gap-1" title="Lihat Profil & Jadwal Publik">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Detail
                                        </a>
                                        <a href="{{ route('admin.doctors.edit', $doc) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.doctors.destroy', $doc) }}" onsubmit="return confirm('Hapus / nonaktifkan data dokter {{ $doc->full_name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold transition-colors">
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
                {{ $doctors->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
