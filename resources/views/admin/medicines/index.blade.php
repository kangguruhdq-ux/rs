@extends('layouts.portal')

@section('title', 'Master Obat & Farmasi')
@section('page-title', 'Master Inventaris Obat')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Katalog Master Obat RS</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola formularium obat, persediaan stok minimum, harga satuan, dan batch kadaluarsa.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.medicines.create') }}" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-colors shadow-xs inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Obat Baru
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-500 font-medium">Total Jenis Obat</span>
            <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ number_format($stats['total']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-xs text-emerald-600 font-medium">Obat Aktif</span>
            <div class="text-2xl font-bold font-mono text-emerald-700 mt-1">{{ number_format($stats['active']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-xs text-amber-600 font-medium">Menipis (Low Stock)</span>
            <div class="text-2xl font-bold font-mono text-amber-600 mt-1">{{ number_format($stats['low_stock']) }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-xs text-rose-600 font-medium">Stok Kosong</span>
            <div class="text-2xl font-bold font-mono text-rose-600 mt-1">{{ number_format($stats['out_of_stock']) }}</div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('admin.medicines.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama obat, kode SKU, atau kategori farmasi..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <label class="inline-flex items-center gap-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                <span>Hanya Stok Menipis</span>
            </label>

            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-xl transition-colors">
                Filter
            </button>
            @if(request('search') || request('low_stock'))
                <a href="{{ route('admin.medicines.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-100 text-slate-600 font-semibold text-xs rounded-xl">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($medicines->isEmpty())
            <div class="p-12 text-center">
                <p class="text-xs text-slate-500">Tidak ada obat yang cocok dengan kriteria pencarian.</p>
                <a href="{{ route('admin.medicines.create') }}" class="inline-block mt-3 px-4 py-2 bg-teal-600 text-white text-xs font-semibold rounded-xl">
                    Tambah Obat Baru
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">Nama Obat & SKU</th>
                            <th class="px-6 py-4">Kategori & Satuan</th>
                            <th class="px-6 py-4 font-mono">Harga Jual</th>
                            <th class="px-6 py-4 text-center">Stok / Min</th>
                            <th class="px-6 py-4">Kadaluarsa</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($medicines as $med)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $med->name }}</div>
                                    <div class="font-mono text-[10px] text-slate-400 mt-0.5">{{ $med->sku }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold text-[11px]">
                                        {{ $med->category }}
                                    </span>
                                    <span class="text-slate-400 text-[11px] ml-1">({{ $med->unit }})</span>
                                </td>
                                <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                    Rp {{ number_format($med->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center font-mono">
                                    <div class="font-bold {{ $med->stock <= $med->minimum_stock ? 'text-rose-600' : 'text-slate-900' }}">
                                        {{ number_format($med->stock) }} {{ $med->unit }}
                                    </div>
                                    <div class="text-[10px] text-slate-400">Min: {{ $med->minimum_stock }}</div>
                                </td>
                                <td class="px-6 py-4 font-mono text-[11px]">
                                    @if($med->expiry_date)
                                        <span class="{{ $med->expiry_date->isPast() ? 'text-red-600 font-bold' : ($med->expiry_date->diffInDays(now()) < 90 ? 'text-amber-600 font-bold' : 'text-slate-600') }}">
                                            {{ $med->expiry_date->format('d/m/Y') }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $med->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $med->is_active ? 'AKTIF' : 'NON-AKTIF' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2" x-data="{ adjustModal: false }">
                                        <!-- Penyesuaian Stok Cepat -->
                                        <button @click="adjustModal = true" type="button" class="px-2.5 py-1.5 rounded-lg border border-teal-200 bg-teal-50 hover:bg-teal-100 text-teal-700 font-semibold text-xs transition-colors">
                                            + / - Stok
                                        </button>

                                        <a href="{{ route('admin.medicines.edit', $med) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('admin.medicines.destroy', $med) }}" onsubmit="return confirm('Hapus atau non-aktifkan obat {{ $med->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold transition-colors">
                                                Hapus
                                            </button>
                                        </form>

                                        <!-- Modal Sesuaikan Stok -->
                                        <div x-show="adjustModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                                            <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-left shadow-xl" @click.away="adjustModal = false">
                                                <h3 class="text-sm font-bold text-slate-900 mb-1">Penyesuaian Stok: {{ $med->name }}</h3>
                                                <p class="text-xs text-slate-500 mb-4">Stok saat ini: <strong class="font-mono text-slate-800">{{ $med->stock }} {{ $med->unit }}</strong></p>

                                                <form method="POST" action="{{ route('admin.medicines.adjust', $med) }}" class="space-y-4">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Mutasi</label>
                                                        <select name="adjustment_type" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                                                            <option value="IN">Penambahan Stok Masuk (+)</option>
                                                            <option value="OUT">Pengurangan / Rusak (-)</option>
                                                            <option value="ADJUSTMENT">Koreksi Fisik (Set Nilai)</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah ({{ $med->unit }})</label>
                                                        <input type="number" name="quantity" required min="1" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Alasan</label>
                                                        <input type="text" name="notes" required placeholder="Cth: Penerimaan suplai supplier / Stok opname" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                                                    </div>
                                                    <div class="flex items-center justify-end gap-2 pt-2">
                                                        <button type="button" @click="adjustModal = false" class="px-3 py-1.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700">Batal</button>
                                                        <button type="submit" class="px-4 py-1.5 bg-teal-600 text-white rounded-xl text-xs font-bold">Simpan Mutasi</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $medicines->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
