@extends('layouts.portal')

@section('title', 'Inventaris Stok Obat & Ledger')
@section('page-title', 'Inventaris Obat & Buku Besar Ledger')

@section('content')
<div class="space-y-6" x-data="{
    tab: '{{ $tab }}',
    createModal: false,
    editModal: false,
    adjustModal: false,
    cardModal: false,
    cardLoading: false,
    activeMed: null,
    cardMedicine: null,
    cardMovements: [],

    openAdjust(med) {
        this.activeMed = med;
        this.adjustModal = true;
    },

    openEdit(med) {
        this.activeMed = Object.assign({}, med);
        this.editModal = true;
    },

    async openCard(med) {
        this.cardMedicine = med;
        this.cardModal = true;
        this.cardLoading = true;
        this.cardMovements = [];
        try {
            const res = await fetch(`/staff/pharmacy/inventory/${med.id}/card`);
            const data = await res.json();
            this.cardMovements = data.movements || [];
        } catch (e) {
            console.error('Error fetching card:', e);
        } finally {
            this.cardLoading = false;
        }
    }
}">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Manajemen Stok & Buku Besar Ledger Farmasi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola katalog obat, batas minimum persediaan, kartu stok, dan audit mutasi barang secara real-time.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button @click="createModal = true" type="button" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Obat Baru
            </button>
            <a href="{{ route('staff.pharmacy.index') }}" class="px-3.5 py-2 border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs rounded-xl transition-colors inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Antrean Resep
            </a>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center border-b border-slate-200 gap-2">
        <a href="{{ route('staff.pharmacy.inventory', ['tab' => 'catalog']) }}"
           class="px-4 py-2.5 text-xs font-bold border-b-2 transition-all inline-flex items-center gap-2 {{ $tab === 'catalog' ? 'border-teal-600 text-teal-700 bg-teal-50/50 rounded-t-lg' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
            Katalog Stok Obat
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono {{ $tab === 'catalog' ? 'bg-teal-200 text-teal-800' : 'bg-slate-200 text-slate-600' }}">{{ number_format($stats['total']) }}</span>
        </a>
        <a href="{{ route('staff.pharmacy.inventory', ['tab' => 'ledger']) }}"
           class="px-4 py-2.5 text-xs font-bold border-b-2 transition-all inline-flex items-center gap-2 {{ $tab === 'ledger' ? 'border-teal-600 text-teal-700 bg-teal-50/50 rounded-t-lg' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Buku Besar Mutasi (Ledger)
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono {{ $tab === 'ledger' ? 'bg-teal-200 text-teal-800' : 'bg-slate-200 text-slate-600' }}">{{ number_format($ledgerStats['total']) }}</span>
        </a>
    </div>

    @if($tab === 'catalog')
        <!-- TAB 1: KATALOG OBAT -->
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
                <span class="text-xs text-amber-600 font-medium">Stok Menipis (Alert)</span>
                <div class="text-2xl font-bold font-mono text-amber-600 mt-1">{{ number_format($stats['low_stock']) }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-xs text-rose-600 font-medium">Stok Kosong (Habis)</span>
                <div class="text-2xl font-bold font-mono text-rose-600 mt-1">{{ number_format($stats['out_of_stock']) }}</div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <form method="GET" action="{{ route('staff.pharmacy.inventory') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="hidden" name="tab" value="catalog">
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
                    <a href="{{ route('staff.pharmacy.inventory', ['tab' => 'catalog']) }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-100 text-slate-600 font-semibold text-xs rounded-xl">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Medicines Table -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            @if($medicines->isEmpty())
                <div class="p-12 text-center text-slate-400 text-xs">
                    Tidak ada data obat yang sesuai dengan filter pencarian.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="px-6 py-4">Kode SKU</th>
                                <th class="px-6 py-4">Nama Obat & Kategori</th>
                                <th class="px-6 py-4">Satuan & Batch</th>
                                <th class="px-6 py-4 font-mono text-right">Harga Jual</th>
                                <th class="px-6 py-4 text-center">Stok / Min</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($medicines as $med)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-xs font-bold text-slate-900">
                                        {{ $med->sku }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-900">{{ $med->name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $med->category }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold text-[11px]">
                                            {{ $med->unit }}
                                        </span>
                                        @if($med->batch_number)
                                            <div class="text-[10px] text-slate-400 font-mono mt-0.5">Batch: {{ $med->batch_number }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right font-mono font-bold text-slate-900">
                                        Rp {{ number_format($med->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-center font-mono">
                                        <div class="font-bold {{ $med->stock <= $med->minimum_stock ? 'text-rose-600' : 'text-slate-900' }}">
                                            {{ number_format($med->stock) }} {{ $med->unit }}
                                        </div>
                                        <div class="text-[10px] text-slate-400">Min: {{ $med->minimum_stock }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $med->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $med->is_active ? 'AKTIF' : 'NON-AKTIF' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <!-- Penyesuaian Stok Cepat -->
                                            <button @click="openAdjust({{ Js::from($med) }})" type="button" title="Penyesuaian Stok Masuk/Keluar" class="px-2.5 py-1.5 rounded-lg border border-teal-200 bg-teal-50 hover:bg-teal-100 text-teal-700 font-semibold text-xs transition-colors">
                                                + / - Stok
                                            </button>

                                            <!-- Kartu Stok -->
                                            <button @click="openCard({{ Js::from($med) }})" type="button" title="Lihat Kartu Stok / Riwayat Mutasi" class="px-2.5 py-1.5 rounded-lg border border-sky-200 bg-sky-50 hover:bg-sky-100 text-sky-700 font-semibold text-xs transition-colors">
                                                Kartu Stok
                                            </button>

                                            <!-- Edit Obat -->
                                            <button @click="openEdit({{ Js::from($med) }})" type="button" title="Edit Master Obat" class="px-2.5 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                                Edit
                                            </button>

                                            <!-- Hapus Obat -->
                                            <form method="POST" action="{{ route('staff.pharmacy.inventory.destroy', $med) }}" onsubmit="return confirm('Hapus atau arsipkan obat {{ $med->name }} dari sistem?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus Obat" class="px-2.5 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold transition-colors">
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
                    {{ $medicines->links() }}
                </div>
            @endif
        </div>

    @else
        <!-- TAB 2: BUKU BESAR MUTASI (LEDGER) -->
        <!-- Ledger Stat Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Total Catatan Ledger</span>
                <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ number_format($ledgerStats['total']) }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-xs text-emerald-600 font-medium">Penerimaan (Receive)</span>
                <div class="text-2xl font-bold font-mono text-emerald-700 mt-1">{{ number_format($ledgerStats['receive']) }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-xs text-blue-600 font-medium">Penyerahan Resep</span>
                <div class="text-2xl font-bold font-mono text-blue-700 mt-1">{{ number_format($ledgerStats['dispense']) }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-xs text-purple-600 font-medium">Koreksi Opname</span>
                <div class="text-2xl font-bold font-mono text-purple-700 mt-1">{{ number_format($ledgerStats['adjustment']) }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-xs text-rose-600 font-medium">Rusak & Kadaluarsa</span>
                <div class="text-2xl font-bold font-mono text-rose-600 mt-1">{{ number_format($ledgerStats['damage_expired']) }}</div>
            </div>
        </div>

        <!-- Ledger Filter Bar -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <form method="GET" action="{{ route('staff.pharmacy.inventory') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <input type="hidden" name="tab" value="ledger">

                <!-- Filter Medicine -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Obat</label>
                    <select name="medicine_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                        <option value="">Semua Jenis Obat</option>
                        @foreach($allMedicines as $am)
                            <option value="{{ $am->id }}" {{ request('medicine_id') == $am->id ? 'selected' : '' }}>
                                {{ $am->name }} ({{ $am->sku }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Type -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jenis Mutasi</label>
                    <select name="type" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                        <option value="">Semua Tipe Mutasi</option>
                        <option value="RECEIVE" {{ request('type') === 'RECEIVE' ? 'selected' : '' }}>RECEIVE (Barang Masuk)</option>
                        <option value="DISPENSE" {{ request('type') === 'DISPENSE' ? 'selected' : '' }}>DISPENSE (Resep Pasien)</option>
                        <option value="ADJUSTMENT" {{ request('type') === 'ADJUSTMENT' ? 'selected' : '' }}>ADJUSTMENT (Koreksi Opname)</option>
                        <option value="RETURN" {{ request('type') === 'RETURN' ? 'selected' : '' }}>RETURN (Retur Suplier)</option>
                        <option value="DAMAGE" {{ request('type') === 'DAMAGE' ? 'selected' : '' }}>DAMAGE (Barang Rusak)</option>
                        <option value="EXPIRED" {{ request('type') === 'EXPIRED' ? 'selected' : '' }}>EXPIRED (Kadaluarsa)</option>
                    </select>
                </div>

                <!-- Search Ref / Notes -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">No. Ref / Catatan</label>
                    <input type="text" name="ledger_search" value="{{ request('ledger_search') }}" placeholder="Cari ref atau alasan..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                </div>

                <!-- Date Range -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors">
                        Terapkan
                    </button>
                    @if(request('medicine_id') || request('type') || request('ledger_search') || request('start_date'))
                        <a href="{{ route('staff.pharmacy.inventory', ['tab' => 'ledger']) }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-100 text-slate-600 font-semibold text-xs rounded-xl">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Ledger Table -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            @if($movements->isEmpty())
                <div class="p-12 text-center text-slate-400 text-xs">
                    Belum ada riwayat mutasi buku besar yang sesuai kriteria pencarian.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="px-6 py-4">Waktu & Tanggal</th>
                                <th class="px-6 py-4">Obat & SKU</th>
                                <th class="px-6 py-4 text-center">Tipe Mutasi</th>
                                <th class="px-6 py-4 text-center font-mono">Stok Awal</th>
                                <th class="px-6 py-4 text-center font-mono">Perubahan</th>
                                <th class="px-6 py-4 text-center font-mono">Stok Akhir</th>
                                <th class="px-6 py-4">No. Referensi</th>
                                <th class="px-6 py-4">Catatan & Petugas</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($movements as $mov)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-[11px] text-slate-600">
                                        <div>{{ $mov->created_at->format('d/m/Y') }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $mov->created_at->format('H:i:s') }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-900">{{ $mov->medicine?->name ?? 'Obat Dihapus' }}</div>
                                        <div class="text-[10px] font-mono text-slate-400">{{ $mov->medicine?->sku }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @php
                                            $typeBadge = match($mov->type) {
                                                'RECEIVE' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'DISPENSE' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                'ADJUSTMENT' => 'bg-purple-50 text-purple-700 border-purple-200',
                                                'RETURN' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                'DAMAGE' => 'bg-rose-50 text-rose-700 border-rose-200',
                                                'EXPIRED' => 'bg-red-50 text-red-700 border-red-200',
                                                default => 'bg-slate-50 text-slate-700 border-slate-200',
                                            };
                                        @endphp
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $typeBadge }}">
                                            {{ $mov->type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center font-mono text-slate-500">
                                        {{ number_format($mov->before_stock) }}
                                    </td>
                                    <td class="px-6 py-4 text-center font-mono font-bold {{ $mov->quantity >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $mov->quantity > 0 ? '+' : '' }}{{ number_format($mov->quantity) }}
                                    </td>
                                    <td class="px-6 py-4 text-center font-mono font-bold text-slate-900">
                                        {{ number_format($mov->after_stock) }}
                                    </td>
                                    <td class="px-6 py-4 font-mono text-[11px] text-slate-700">
                                        {{ $mov->reference_number ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-xs">
                                        <div class="text-slate-800">{{ $mov->notes ?? '-' }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">Petugas: {{ $mov->createdBy?->name ?? 'Sistem' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                        @if($mov->type !== 'DISPENSE')
                                            <form method="POST" action="{{ route('staff.pharmacy.inventory.ledger.destroy', $mov) }}" onsubmit="return confirm('Hapus catatan mutasi #{{ $mov->id }} dan kembalikan stok obat secara otomatis?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Batalkan / Hapus Mutasi Ini" class="px-2.5 py-1 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-[11px] transition-colors">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[10px] text-slate-400 italic">Terkunci</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>
    @endif

    <!-- MODAL 1: Tambah Obat Baru -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 text-left shadow-2xl border border-slate-200" @click.away="createModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-base font-bold text-slate-900">Tambah Obat Baru ke Inventaris</h3>
                <button type="button" @click="createModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form method="POST" action="{{ route('staff.pharmacy.inventory.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kode SKU / Barcode <span class="text-red-500">*</span></label>
                        <input type="text" name="sku" required placeholder="Cth: PARA-500" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono uppercase focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Obat & Dosis <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required placeholder="Cth: Paracetamol 500mg" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Farmakologi <span class="text-red-500">*</span></label>
                        <input type="text" name="category" required placeholder="Cth: Analgesik / Antipiretik" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Satuan Kemasan <span class="text-red-500">*</span></label>
                        <input type="text" name="unit" required placeholder="Cth: Tablet, Botol, Ampul" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" required min="0" step="100" placeholder="Cth: 5000" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Stok Awal Fisik <span class="text-red-500">*</span></label>
                        <input type="number" name="stock" required min="0" value="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Batas Minimum Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="minimum_stock" required min="0" value="10" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Batch</label>
                        <input type="text" name="batch_number" placeholder="Cth: BATCH-2026-A" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Kadaluarsa (Expiry Date)</label>
                        <input type="date" name="expiry_date" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Indikasi</label>
                        <textarea name="description" rows="2" placeholder="Catatan dosis, aturan pakai, atau instruksi penyimpanan..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-colors">Simpan Obat Baru</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: Edit Obat -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 text-left shadow-2xl border border-slate-200" @click.away="editModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-base font-bold text-slate-900">Edit Data Obat: <span class="text-teal-600" x-text="activeMed?.name"></span></h3>
                <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form method="POST" :action="activeMed ? `/staff/pharmacy/inventory/${activeMed.id}` : '#'" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kode SKU / Barcode <span class="text-red-500">*</span></label>
                        <input type="text" name="sku" required x-model="activeMed.sku" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono uppercase focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Obat & Dosis <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required x-model="activeMed.name" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Farmakologi <span class="text-red-500">*</span></label>
                        <input type="text" name="category" required x-model="activeMed.category" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Satuan Kemasan <span class="text-red-500">*</span></label>
                        <input type="text" name="unit" required x-model="activeMed.unit" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" required min="0" step="100" x-model="activeMed.price" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Batas Minimum Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="minimum_stock" required min="0" x-model="activeMed.minimum_stock" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Batch</label>
                        <input type="text" name="batch_number" x-model="activeMed.batch_number" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Kadaluarsa</label>
                        <input type="date" name="expiry_date" x-model="activeMed.expiry_date" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan</label>
                        <textarea name="description" rows="2" x-model="activeMed.description" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" :checked="activeMed && activeMed.is_active" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                            <span class="text-xs font-semibold text-slate-700">Status Aktif (dapat diresepkan dokter)</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: Penyesuaian Stok / Mutasi -->
    <div x-show="adjustModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-left shadow-2xl border border-slate-200" @click.away="adjustModal = false">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Penyesuaian Stok Fisik</h3>
            <p class="text-xs text-slate-500 mb-4" x-text="activeMed ? activeMed.name + ' (Stok Sekarang: ' + activeMed.stock + ' ' + activeMed.unit + ')' : ''"></p>

            <form method="POST" :action="activeMed ? `/staff/pharmacy/inventory/${activeMed.id}/adjust` : '#'" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Mutasi / Transaksi <span class="text-red-500">*</span></label>
                    <select name="type" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white focus:ring-2 focus:ring-teal-500 outline-hidden">
                        <option value="RECEIVE">Penerimaan Barang Suplier (RECEIVE +)</option>
                        <option value="ADJUSTMENT">Koreksi Stok Opname (ADJUSTMENT)</option>
                        <option value="RETURN">Retur Pembelian (RETURN +)</option>
                        <option value="DAMAGE">Barang Rusak / Hilang (DAMAGE -)</option>
                        <option value="EXPIRED">Obat Kedaluwarsa (EXPIRED -)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Unit <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity" required placeholder="Gunakan tanda (-) untuk pengurangan jika koreksi" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    <p class="text-[10px] text-slate-400 mt-1">Sistem otomatis menghitung penambahan/pengurangan berdasarkan tipe transaksi.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Referensi / Surat Jalan (Opsional)</label>
                    <input type="text" name="reference_number" placeholder="Cth: PO-2026-0901 / DO-SUP-88" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan / Alasan Mutasi <span class="text-red-500">*</span></label>
                    <input type="text" name="notes" required placeholder="Cth: Penerimaan distributor Kimia Farma / Stok opname" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="adjustModal = false" class="px-3.5 py-1.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-colors">Simpan Mutasi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4: Kartu Stok / Riwayat Mutasi Spesifik Obat -->
    <div x-show="cardModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-3xl w-full p-6 text-left shadow-2xl border border-slate-200 space-y-4" @click.away="cardModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Kartu Stok: <span class="text-teal-600" x-text="cardMedicine?.name"></span></h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        SKU: <span class="font-mono font-bold text-slate-700" x-text="cardMedicine?.sku"></span> &bull; 
                        Stok Fisik Saat Ini: <span class="font-mono font-bold text-teal-700" x-text="cardMedicine?.stock + ' ' + cardMedicine?.unit"></span>
                    </p>
                </div>
                <button type="button" @click="cardModal = false" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
            </div>

            <div x-show="cardLoading" class="py-12 text-center text-slate-400 text-xs">
                Memuat riwayat transaksi buku besar kartu stok...
            </div>

            <div x-show="!cardLoading">
                <template x-if="cardMovements.length === 0">
                    <div class="py-10 text-center text-slate-400 text-xs">
                        Belum ada catatan mutasi untuk obat ini.
                    </div>
                </template>

                <template x-if="cardMovements.length > 0">
                    <div class="overflow-x-auto max-h-[420px] rounded-xl border border-slate-200">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead class="sticky top-0 bg-slate-50 border-b border-slate-200 text-[10px] font-bold uppercase text-slate-500">
                                <tr>
                                    <th class="px-4 py-2.5">Waktu</th>
                                    <th class="px-4 py-2.5 text-center">Tipe</th>
                                    <th class="px-4 py-2.5 text-center">Sebelum</th>
                                    <th class="px-4 py-2.5 text-center">Mutasi</th>
                                    <th class="px-4 py-2.5 text-center">Sesudah</th>
                                    <th class="px-4 py-2.5">No. Ref</th>
                                    <th class="px-4 py-2.5">Keterangan</th>
                                    <th class="px-4 py-2.5">Petugas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                                <template x-for="item in cardMovements" :key="item.id">
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="px-4 py-2 text-slate-600" x-text="new Date(item.created_at).toLocaleString('id-ID')"></td>
                                        <td class="px-4 py-2 text-center">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold"
                                                  :class="{
                                                      'bg-emerald-50 text-emerald-700': item.type === 'RECEIVE',
                                                      'bg-blue-50 text-blue-700': item.type === 'DISPENSE',
                                                      'bg-purple-50 text-purple-700': item.type === 'ADJUSTMENT',
                                                      'bg-rose-50 text-rose-700': item.type === 'DAMAGE' || item.type === 'EXPIRED',
                                                      'bg-amber-50 text-amber-700': item.type === 'RETURN'
                                                  }"
                                                  x-text="item.type"></span>
                                        </td>
                                        <td class="px-4 py-2 text-center text-slate-500" x-text="item.before_stock"></td>
                                        <td class="px-4 py-2 text-center font-bold"
                                            :class="item.quantity >= 0 ? 'text-emerald-600' : 'text-rose-600'"
                                            x-text="(item.quantity > 0 ? '+' : '') + item.quantity"></td>
                                        <td class="px-4 py-2 text-center font-bold text-slate-900" x-text="item.after_stock"></td>
                                        <td class="px-4 py-2 text-slate-700" x-text="item.reference_number || '-'"></td>
                                        <td class="px-4 py-2 font-sans text-xs text-slate-700" x-text="item.notes || '-'"></td>
                                        <td class="px-4 py-2 font-sans text-[11px] text-slate-500" x-text="item.created_by?.name || 'Sistem'"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </template>
            </div>

            <div class="flex items-center justify-end pt-3 border-t border-slate-100">
                <button type="button" @click="cardModal = false" class="px-4 py-1.5 bg-slate-900 text-white rounded-xl text-xs font-semibold">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection
