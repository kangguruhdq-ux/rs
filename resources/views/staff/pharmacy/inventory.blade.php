@extends('layouts.portal')

@section('title', 'Inventaris & Stok Obat')
@section('page-title', 'Inventaris Obat Farmasi')

@section('content')
<div class="space-y-6" x-data="{ adjustModal: false, activeMed: null }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Stok & Inventaris Farmasi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pantau tingkat persediaan obat, peringatan stok minimum, dan lakukan penyesuaian stok masuk/keluar.</p>
        </div>
        <a href="{{ route('staff.pharmacy.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
            &larr; Kembali ke Antrean Resep
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('staff.pharmacy.inventory') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-56">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama obat atau SKU/barcode..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} class="rounded text-teal-600 focus:ring-teal-500">
                <span>Hanya Stok Menipis (&le; Min Stok)</span>
            </label>

            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Filter
            </button>

            @if(request('search') || request('low_stock'))
                <a href="{{ route('staff.pharmacy.inventory') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-lg transition-colors">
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
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Kode SKU</th>
                            <th class="px-6 py-4">Nama Obat</th>
                            <th class="px-6 py-4">Bentuk & Satuan</th>
                            <th class="px-6 py-4 text-right">Harga Jual</th>
                            <th class="px-6 py-4 text-center">Stok Fisik</th>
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
                                    <div class="text-xs text-slate-400">{{ $med->category ?? 'Obat Bebas' }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    {{ $med->form }} / {{ $med->unit }}
                                </td>
                                <td class="px-6 py-4 text-right font-mono text-xs font-bold text-slate-900">
                                    Rp {{ number_format($med->selling_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center font-mono font-bold text-sm">
                                    <span class="{{ $med->stock <= $med->minimum_stock ? 'text-red-600' : 'text-slate-900' }}">
                                        {{ $med->stock }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if($med->stock <= 0)
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold bg-red-100 text-red-700">Habis</span>
                                    @elseif($med->stock <= $med->minimum_stock)
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800">Menipis (&le; {{ $med->minimum_stock }})</span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700">Aman</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <button type="button" @click="activeMed = {{ Js::from($med) }}; adjustModal = true" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                        Sesuaikan Stok
                                    </button>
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

    <!-- Stock Adjustment Modal -->
    <div x-show="adjustModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="adjustModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <h3 class="text-base font-bold text-slate-900 mb-1">Penyesuaian Stok Obat</h3>
            <p class="text-xs text-slate-500 mb-4" x-text="activeMed ? activeMed.name + ' (Stok Sekarang: ' + activeMed.stock + ' ' + activeMed.unit + ')' : ''"></p>

            <form method="POST" :action="activeMed ? `/staff/pharmacy/medicines/${activeMed.id}/adjust` : '#'" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Jenis Mutasi / Transaksi <span class="text-red-500">*</span>
                    </label>
                    <select name="type" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="RECEIVE">Penerimaan Barang Baru (RECEIVE +)</option>
                        <option value="ADJUSTMENT">Koreksi Stok Opname (ADJUSTMENT)</option>
                        <option value="RETURN">Retur Pembelian (RETURN -)</option>
                        <option value="DAMAGE">Barang Rusak (DAMAGE -)</option>
                        <option value="EXPIRED">Obat Kedaluwarsa (EXPIRED -)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Jumlah Perubahan Stok <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="quantity" required placeholder="Gunakan minus (-) untuk pengurangan stok" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    <p class="text-[10px] text-slate-400 mt-1">Masukkan angka positif untuk penambahan, angka negatif untuk pengurangan.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nomor Referensi / Surat Jalan (Opsional)
                    </label>
                    <input type="text" name="reference_number" placeholder="Cth: PO-2026-0901" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Catatan Mutasi
                    </label>
                    <input type="text" name="notes" placeholder="Cth: Stok opname akhir bulan" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="adjustModal = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-lg transition-colors">
                        Simpan Penyesuaian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
