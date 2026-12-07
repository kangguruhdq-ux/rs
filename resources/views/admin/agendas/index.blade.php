@extends('layouts.portal')

@section('title', 'Kelola Agenda & Kegiatan RS')
@section('page-title', 'Agenda & Kegiatan RS')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Agenda & Kegiatan Rumah Sakit</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola jadwal donor darah, pelatihan medis, seminar kesehatan, dan bakti sosial.</p>
        </div>
        <a href="{{ route('admin.agendas.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Agenda Baru
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.agendas.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative min-w-[240px] flex-1 max-w-md">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul agenda, narasumber, atau lokasi..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="category" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-600 outline-hidden focus:ring-2 focus:ring-teal-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">Filter</button>
            @if(request('search') || request('category'))
                <a href="{{ route('admin.agendas.index') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">Reset</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Tanggal & Waktu</th>
                        <th class="px-6 py-4">Nama Agenda / Kegiatan</th>
                        <th class="px-6 py-4">Kategori & Lokasi</th>
                        <th class="px-6 py-4">Narasumber / PIC</th>
                        <th class="px-6 py-4 text-center">Kuota</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($agendas as $a)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-xs">
                                <div class="font-bold text-slate-900 font-mono">{{ $a->formatted_date }}</div>
                                <div class="text-slate-400 font-mono text-[11px]">
                                    {{ $a->time_start ? substr($a->time_start, 0, 5) : '-' }} - {{ $a->time_end ? substr($a->time_end, 0, 5) : 'Selesai' }} WIB
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900 text-xs line-clamp-2 max-w-sm">{{ $a->title }}</div>
                                <div class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">{{ Str::limit($a->description, 80) }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs whitespace-nowrap">
                                <span class="inline-block px-2.5 py-0.5 rounded-md bg-teal-50 text-teal-700 font-bold text-[11px] mb-1">
                                    {{ $a->category }}
                                </span>
                                <div class="text-slate-500 text-[11px]">{{ $a->location }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <div class="font-medium text-slate-800">{{ $a->speaker ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-center font-mono text-xs font-bold text-slate-700">
                                {{ $a->quota }} Peserta
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $a->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $a->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.agendas.edit', $a) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.agendas.destroy', $a) }}" onsubmit="return confirm('Hapus agenda {{ $a->title }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 text-xs">
                                Belum ada agenda kegiatan yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $agendas->links() }}
        </div>
    </div>
</div>
@endsection
