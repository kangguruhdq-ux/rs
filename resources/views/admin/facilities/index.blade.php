@extends('layouts.portal')

@section('title', 'Kelola Fasilitas Rumah Sakit')
@section('page-title', 'Fasilitas & Sarana Medis')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Master Fasilitas Rumah Sakit</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola foto, lokasi, dan deskripsi fasilitas rumah sakit yang tampil di website publik.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('facilities.index') }}" target="_blank" class="px-3.5 py-2 border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5 shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat di Web
            </a>
            <a href="{{ route('admin.facilities.create') }}" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-colors shadow-xs inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Fasilitas
            </a>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama fasilitas, lokasi gedung, atau deskripsi..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-xl transition-colors">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.facilities.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-100 text-slate-600 font-semibold text-xs rounded-xl">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Grid List -->
    @if($facilities->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <h3 class="text-sm font-bold text-slate-800">Belum Ada Fasilitas</h3>
            <p class="text-xs text-slate-500 mt-1 mb-4">Tambahkan fasilitas pertama untuk ditampilkan pada portal dan landing page.</p>
            <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-teal-600 text-white text-xs font-semibold rounded-xl">
                Tambah Fasilitas
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($facilities as $facility)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between hover:border-slate-300 transition-colors">
                    <div>
                        <div class="h-44 w-full bg-slate-100 relative group overflow-hidden">
                            <img src="{{ $facility->photo_url }}" alt="{{ $facility->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <span class="absolute top-3 left-3 text-[10px] font-bold px-2 py-0.5 rounded-full {{ $facility->is_active ? 'bg-emerald-500 text-white' : 'bg-slate-700 text-slate-200' }}">
                                {{ $facility->is_active ? 'AKTIF' : 'NON-AKTIF' }}
                            </span>
                            <span class="absolute top-3 right-3 text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-slate-900/80 text-white backdrop-blur-xs">
                                Urutan: {{ $facility->sort_order }}
                            </span>
                        </div>
                        <div class="p-5">
                            <div class="text-[11px] font-semibold text-teal-700 mb-1 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $facility->location ?? 'Gedung Rumah Sakit' }}
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug">{{ $facility->name }}</h3>
                            <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                {{ $facility->description ?? 'Tidak ada deskripsi.' }}
                            </p>
                        </div>
                    </div>
                    <div class="p-4 pt-3 border-t border-slate-100 flex items-center justify-end gap-2 bg-slate-50/50">
                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold text-xs transition-colors">
                            Edit & Foto
                        </a>
                        <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas {{ $facility->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $facilities->links() }}
        </div>
    @endif
</div>
@endsection
