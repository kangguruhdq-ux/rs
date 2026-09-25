@extends('layouts.portal')

@section('title', 'Kelola Layanan Medis')
@section('page-title', 'Layanan & Tarif Medis')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Master Layanan Medis RS</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola paket tindakan, laboratorium, tarif acuan, dan foto layanan yang tampil di website publik.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('services.index') }}" target="_blank" class="px-3.5 py-2 border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5 shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat di Web
            </a>
            <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-colors shadow-xs inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Layanan
            </a>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.services.index') }}" class="flex gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama layanan, kategori medis, atau deskripsi..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-xl transition-colors">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.services.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-100 text-slate-600 font-semibold text-xs rounded-xl">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table List -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($services->isEmpty())
            <div class="p-12 text-center">
                <p class="text-xs text-slate-500">Belum ada layanan medis terdaftar.</p>
                <a href="{{ route('admin.services.create') }}" class="inline-block mt-3 px-4 py-2 bg-teal-600 text-white text-xs font-semibold rounded-xl">
                    Tambah Layanan Pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">Foto & Layanan Medis</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Tarif Acuan</th>
                            <th class="px-6 py-4 text-center">Urutan</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($services as $srv)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                            <img src="{{ $srv->image_url }}" alt="{{ $srv->title }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 block w-fit mb-1">{{ $srv->code }}</span>
                                            <div class="font-bold text-slate-900">{{ $srv->title }}</div>
                                            <div class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">{{ $srv->description }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-700">
                                    <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 font-semibold text-[11px]">
                                        {{ $srv->category }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                    Rp {{ number_format($srv->base_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center font-mono text-slate-500">
                                    {{ $srv->sort_order }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $srv->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $srv->is_active ? 'AKTIF' : 'NON-AKTIF' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.services.edit', $srv) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.services.destroy', $srv) }}" onsubmit="return confirm('Hapus layanan {{ $srv->title }}?')">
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
                {{ $services->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
