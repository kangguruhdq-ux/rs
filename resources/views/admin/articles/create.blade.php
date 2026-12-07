@extends('layouts.portal')

@section('title', 'Tulis Artikel Baru')
@section('page-title', 'Tulis Artikel')

@section('content')
<div class="max-w-5xl mx-auto space-y-4">
    <div>
        <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Artikel
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Compact Action Header --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/60">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Tulis Artikel & Edukasi Medis Baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Artikel yang dipublikasikan akan langsung muncul pada rubrik Edukasi & Berita Kesehatan.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.articles.index') }}" class="px-3.5 py-1.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-white transition-colors">
                    Batal
                </a>
                <button type="submit" form="article-form" class="px-4 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan & Terbitkan
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="m-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <strong class="font-bold block mb-1">Gagal Menyimpan Artikel:</strong>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="article-form" method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" x-data="{ imagePreview: null }" class="p-4 sm:p-5 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div class="sm:col-span-2 lg:col-span-4">
                    <label for="title" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Judul Artikel Medis <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Cth: Mengenal Gejala Awal Serangan Jantung dan Pertolongan Pertama" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="category_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Kategori Artikel
                    </label>
                    <select id="category_id" name="category_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Status Publikasi <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="PUBLISHED" {{ old('status', 'PUBLISHED') === 'PUBLISHED' ? 'selected' : '' }}>PUBLISHED (Terbitkan Sekarang)</option>
                        <option value="DRAFT" {{ old('status') === 'DRAFT' ? 'selected' : '' }}>DRAFT (Simpan Konsep)</option>
                        <option value="ARCHIVED" {{ old('status') === 'ARCHIVED' ? 'selected' : '' }}>ARCHIVED (Arsipkan)</option>
                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <label for="excerpt" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Ringkasan Singkat (Excerpt)
                    </label>
                    <textarea id="excerpt" name="excerpt" rows="2" placeholder="Ringkasan 1-2 kalimat untuk kartu artikel..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('excerpt') }}</textarea>
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <label for="content" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Konten Lengkap Artikel <span class="text-red-500">*</span>
                    </label>
                    <textarea id="content" name="content" rows="8" required placeholder="Tuliskan naskah artikel, penjelasan medis, tips pencegahan, dan rujukan dokter..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden leading-relaxed">{{ old('content') }}</textarea>
                </div>

                <div class="sm:col-span-2 lg:col-span-4 pt-1">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Foto / Thumbnail Utama Artikel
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
                            <input type="file" id="featured_image" name="featured_image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { imagePreview = e.target.result; }; reader.readAsDataURL(file); }" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[10px] text-slate-400">Rasio 16:9 disarankan. Format: JPG, PNG, WEBP (maks. 2MB).</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('admin.articles.index') }}" class="px-3.5 py-1.5 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Artikel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
