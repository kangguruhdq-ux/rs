@extends('layouts.portal')

@section('title', 'Tambah Obat Baru')
@section('page-title', 'Tambah Master Obat')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    <div>
        <a href="{{ route('admin.medicines.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Katalog Obat
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Compact Action Header --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/60">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Registrasi Obat & Farmasi Baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Obat yang didaftarkan akan otomatis tersedia pada e-Prescription dokter dan kasir farmasi.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.medicines.index') }}" class="px-3.5 py-1.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-white transition-colors">
                    Batal
                </a>
                <button type="submit" form="medicine-form" class="px-4 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="m-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <strong class="font-bold block mb-1">Gagal Menyimpan Obat:</strong>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="medicine-form" method="POST" action="{{ route('admin.medicines.store') }}" class="p-4 sm:p-5 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div>
                    <label for="sku" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Kode SKU / Barcode <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="sku" name="sku" value="{{ old('sku') }}" required placeholder="Cth: MED-AMOX-500" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono uppercase focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-1 lg:col-span-3">
                    <label for="name" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nama Obat & Dosis <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Cth: Amoxicillin 500 mg" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="category" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="category" name="category" value="{{ old('category', 'Antibiotik') }}" required placeholder="Cth: Antibiotik" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="unit" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Satuan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="unit" name="unit" value="{{ old('unit', 'Tablet') }}" required placeholder="Cth: Tablet, Botol" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="price" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Harga Jual (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="price" name="price" value="{{ old('price', 0) }}" min="0" step="100" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="stock" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Stok Fisik Awal <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', 100) }}" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="minimum_stock" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Batas Min. Stok <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="minimum_stock" name="minimum_stock" value="{{ old('minimum_stock', 20) }}" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="expiry_date" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Tanggal Kadaluarsa
                    </label>
                    <input type="date" id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="batch_number" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nomor Batch
                    </label>
                    <input type="text" id="batch_number" name="batch_number" value="{{ old('batch_number') }}" placeholder="Cth: BATCH-2026-X9" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <label for="description" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Keterangan & Petunjuk Penggunaan
                    </label>
                    <textarea id="description" name="description" rows="2" placeholder="Aturan pakai khusus, efek samping, atau instruksi penyimpanan..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('description') }}</textarea>
                </div>

                <div class="sm:col-span-2 lg:col-span-4 pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        <span class="text-xs font-semibold text-slate-700">Obat Aktif & Siap Diresepkan</span>
                    </label>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('admin.medicines.index') }}" class="px-3.5 py-1.5 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Obat Baru
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
