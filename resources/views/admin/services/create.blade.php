@extends('layouts.portal')

@section('title', 'Tambah Layanan Medis')
@section('page-title', 'Tambah Layanan Medis')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    <div>
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Layanan
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Compact Action Header --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/60">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Tambah Layanan Medis & Diagnostik</h2>
                <p class="text-xs text-slate-500 mt-0.5">Layanan medis akan tampil di halaman informasi layanan publik rumah sakit.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.services.index') }}" class="px-3.5 py-1.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-white transition-colors">
                    Batal
                </a>
                <button type="submit" form="service-form" class="px-4 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="m-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <strong class="font-bold block mb-1">Gagal Menyimpan Layanan:</strong>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="service-form" method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" x-data="{ imagePreview: null }" class="p-4 sm:p-5 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                <div class="sm:col-span-2">
                    <label for="title" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nama Layanan Medis <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Cth: Pemeriksaan Laboratorium Darah Lengkap" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="category" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Kategori Layanan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="category" name="category" value="{{ old('category', 'Pelayanan Medis') }}" required placeholder="Cth: Rawat Jalan, Gawat Darurat" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="sort_order" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nomor Urutan Tampil
                    </label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <label for="description" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Deskripsi Lengkap Layanan <span class="text-red-500">*</span>
                    </label>
                    <textarea id="description" name="description" rows="2" required placeholder="Jelaskan detail prosedur, indikasi klinis, dan ketentuan layanan..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('description') }}</textarea>
                </div>

                <div class="sm:col-span-2 lg:col-span-3 pt-1">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Foto / Banner Layanan (Unggah Gambar)
                    </label>
                    <div class="flex items-center gap-4">
                        <div class="w-24 h-18 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                            <template x-if="imagePreview">
                                <img :src="imagePreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!imagePreview">
                                <div class="text-center p-1.5">
                                    <svg class="w-6 h-6 text-slate-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-[9px] text-slate-400 block">Pratinjau</span>
                                </div>
                            </template>
                        </div>
                        <div class="flex-1 space-y-1">
                            <input type="file" id="image" name="image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { imagePreview = e.target.result; }; reader.readAsDataURL(file); }" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[10px] text-slate-400">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2 lg:col-span-3 pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        <span class="text-xs font-semibold text-slate-700">Tampilkan layanan ini di website publik (Status Aktif)</span>
                    </label>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('admin.services.index') }}" class="px-3.5 py-1.5 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Layanan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
