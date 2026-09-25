@extends('layouts.portal')

@section('title', 'Edit Artikel - ' . $article->title)
@section('page-title', 'Edit Artikel Medis')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Artikel
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-900">Perbarui Artikel: {{ $article->title }}</h2>
            <p class="text-xs text-slate-500 mt-1">Perbarui judul naskah, kategori edukasi, konten medis, dan ganti foto artikel.</p>
        </div>

        @if($errors->any())
            <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <strong class="font-bold block mb-1">Gagal Menyimpan Artikel:</strong>
                <ul class="list-disc pl-5 space-y-1 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" x-data="{ imagePreview: null, removeImage: false }" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Judul Artikel Medis <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kategori Artikel
                    </label>
                    <select id="category_id" name="category_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $article->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Status Publikasi <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="PUBLISHED" {{ old('status', $article->status) === 'PUBLISHED' ? 'selected' : '' }}>PUBLISHED (Terbitkan Sekarang)</option>
                        <option value="DRAFT" {{ old('status', $article->status) === 'DRAFT' ? 'selected' : '' }}>DRAFT (Simpan Konsep)</option>
                        <option value="ARCHIVED" {{ old('status', $article->status) === 'ARCHIVED' ? 'selected' : '' }}>ARCHIVED (Arsipkan)</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="excerpt" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Ringkasan / Sinopsis Singkat (Excerpt)
                    </label>
                    <textarea id="excerpt" name="excerpt" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('excerpt', $article->excerpt) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Konten Lengkap Artikel <span class="text-red-500">*</span>
                    </label>
                    <textarea id="content" name="content" rows="12" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden leading-relaxed">{{ old('content', $article->content) }}</textarea>
                </div>

                <div class="sm:col-span-2 pt-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Foto / Thumbnail Utama Artikel
                    </label>
                    <div class="flex items-center gap-5">
                        <div class="w-36 h-24 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden relative shrink-0 shadow-2xs">
                            <template x-if="imagePreview">
                                <img :src="imagePreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!imagePreview">
                                <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex-1 space-y-2">
                            <input type="file" id="featured_image" name="featured_image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { imagePreview = e.target.result; removeImage = false; }; reader.readAsDataURL(file); }" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[11px] text-slate-400">Pilih foto baru untuk mengganti thumbnail. Format: JPG, PNG, WEBP (maks. 2MB).</p>
                            @if($article->featured_image)
                                <div class="pt-1">
                                    <label class="inline-flex items-center gap-2 text-xs text-rose-600 cursor-pointer">
                                        <input type="checkbox" name="remove_image" value="1" x-model="removeImage" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                        <span>Hapus foto kustom dan gunakan foto ilustrasi standar</span>
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
