@extends('layouts.portal')

@section('title', 'Tambah Paket Medical Check Up')
@section('page-title', 'Tambah Paket MCU')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Tambah Paket MCU Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftarkan paket skrining kesehatan preventif untuk perorangan atau korporat.</p>
        </div>
        <a href="{{ route('admin.mcu-packages.index') }}" class="px-4 py-2 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
            &larr; Kembali ke Katalog
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-xs text-red-700 space-y-1">
            <div class="font-bold">Terjadi kesalahan validasi:</div>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 md:p-8">
        <form method="POST" action="{{ route('admin.mcu-packages.store') }}" class="space-y-6" x-data="{ items: {{ json_encode(old('features', ['Pemeriksaan Fisik oleh Dokter Spesialis', 'Laboratorium Darah Lengkap & Urine', 'Profil Lemak (Kolesterol, HDL, LDL, Trigliserida)', 'Rontgen Thorax Digital', 'Rekam Jantung (EKG)'])) }} }">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Paket --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Paket MCU <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Cth: Paket MCU Eksekutif Platinum" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Kategori Paket <span class="text-red-500">*</span></label>
                    <input type="text" name="category" value="{{ old('category', 'Umum') }}" required placeholder="Cth: Eksekutif / Jantung / Wanita / Pra-Nikah" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                </div>

                {{-- Tarif Paket --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Tarif Paket (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', 0) }}" required min="0" step="5000" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                </div>

                {{-- Sasaran / Target Audience --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Target Pengguna</label>
                    <input type="text" name="target_audience" value="{{ old('target_audience') }}" placeholder="Cth: Pria & Wanita > 35 Tahun / Pasangan Menikah" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                </div>

                {{-- Urutan Sort Order --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nomor Urut Tampil</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 1) }}" min="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                </div>

                {{-- Deskripsi --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Deskripsi & Tujuan Pemeriksaan</label>
                    <textarea name="description" rows="3" placeholder="Jelaskan manfaat dan indikasi pemeriksaan paket MCU ini..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden leading-relaxed">{{ old('description') }}</textarea>
                </div>

                {{-- Item Pemeriksaan Dinamis --}}
                <div class="md:col-span-2 p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Daftar Item Pemeriksaan & Tes Laboratorium</span>
                            <span class="text-[11px] text-slate-500 block">Masukkan daftar tes yang termasuk dalam paket ini.</span>
                        </div>
                        <button type="button" @click="items.push('')" class="px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-xs font-bold transition-colors inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            Tambah Item
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-mono text-slate-400 w-6 text-right" x-text="index + 1 + '.'"></span>
                                <input type="text" :name="'features[]'" x-model="items[index]" placeholder="Cth: USG Abdomen / Echocardiografi / Audiometri" class="flex-1 px-3 py-2 bg-white rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                                <button type="button" @click="items.splice(index, 1)" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus baris ini">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Badges --}}
                <div class="md:col-span-2 flex flex-wrap items-center gap-6 p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_popular" value="1" {{ old('is_popular') ? 'checked' : '' }} class="w-4 h-4 rounded text-teal-600 focus:ring-teal-500 border-slate-300">
                        <span class="text-xs font-bold text-slate-800">Tandai sebagai Paket Populer / Rekomendasi Utama</span>
                    </label>

                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }} class="w-4 h-4 rounded text-teal-600 focus:ring-teal-500 border-slate-300">
                        <span class="text-xs font-bold text-slate-800">Aktif & Tampilkan di Website Publik</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.mcu-packages.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-xs transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Paket MCU
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
