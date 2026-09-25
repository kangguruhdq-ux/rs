@extends('layouts.portal')

@section('title', 'Master Paket Medical Check Up (MCU)')
@section('page-title', 'Kelola Paket MCU')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Katalog Paket Medical Check Up (MCU)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola paket pemeriksaan kesehatan preventif, rincian item laboratorium, tarif dan penawaran unggulan.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('public.mcu') }}" target="_blank" class="px-3.5 py-2 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors inline-flex items-center gap-1.5 shadow-2xs">
                <span>Lihat di Website</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
            <a href="{{ route('admin.mcu-packages.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Paket MCU
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.mcu-packages.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-56">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama paket, kategori, atau deskripsi..." class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <div class="w-full sm:w-44">
                <select name="category" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl transition-colors">
                Filter
            </button>

            @if(request('search') || request('category'))
                <a href="{{ route('admin.mcu-packages.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-xl transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Grid Cards -->
    @if($packages->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400 text-xs">
            Belum ada paket Medical Check Up yang didaftarkan.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($packages as $pkg)
                <div class="bg-white rounded-2xl border {{ $pkg->is_popular ? 'border-teal-500 ring-2 ring-teal-500/20' : 'border-slate-200' }} p-6 shadow-xs flex flex-col justify-between relative">
                    @if($pkg->is_popular)
                        <div class="absolute -top-3 right-4 px-3 py-0.5 bg-teal-600 text-white font-bold text-[10px] rounded-full uppercase tracking-wider shadow-2xs">
                            Paling Populer
                        </div>
                    @endif

                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-mono font-bold uppercase bg-slate-100 text-slate-700">
                                {{ $pkg->category }}
                            </span>
                            @if($pkg->is_active)
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-400">
                                    <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-base font-bold text-slate-900">{{ $pkg->name }}</h3>
                            @if($pkg->target_audience)
                                <p class="text-[11px] text-teal-700 font-medium mt-0.5">Sasaran: {{ $pkg->target_audience }}</p>
                            @endif
                        </div>

                        <div class="pt-1">
                            <span class="text-xs text-slate-400 block font-medium">Tarif Paket</span>
                            <span class="text-xl font-extrabold text-slate-900 font-mono">
                                {{ $pkg->formatted_price }}
                            </span>
                        </div>

                        @if($pkg->description)
                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                {{ $pkg->description }}
                            </p>
                        @endif

                        @if(!empty($pkg->features) && count($pkg->features) > 0)
                            <div class="pt-2 border-t border-slate-100">
                                <span class="text-[11px] font-bold text-slate-700 block mb-1.5">Item Pemeriksaan ({{ count($pkg->features) }}):</span>
                                <ul class="space-y-1">
                                    @foreach(array_slice($pkg->features, 0, 4) as $item)
                                        <li class="text-[11px] text-slate-600 flex items-start gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-teal-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            <span class="truncate">{{ $item }}</span>
                                        </li>
                                    @endforeach
                                    @if(count($pkg->features) > 4)
                                        <li class="text-[10px] text-slate-400 italic">
                                            + {{ count($pkg->features) - 4 }} pemeriksaan lainnya...
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-400">Urutan: #{{ $pkg->sort_order }}</span>
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('admin.mcu-packages.edit', $pkg) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.mcu-packages.destroy', $pkg) }}" onsubmit="return confirm('Hapus paket MCU {{ $pkg->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs transition-colors">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $packages->links() }}
        </div>
    @endif
</div>
@endsection
