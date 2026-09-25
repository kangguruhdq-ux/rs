@extends('layouts.portal')

@section('title', 'Edit Fasilitas - ' . $facility->name)
@section('page-title', 'Edit Fasilitas')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Fasilitas
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-900">Perbarui Fasilitas: {{ $facility->name }}</h2>
            <p class="text-xs text-slate-500 mt-1">Perbarui informasi ruangan, lokasi gedung, serta ganti foto fasilitas rumah sakit.</p>
        </div>

        @if($errors->any())
            <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <strong class="font-bold block mb-1">Gagal Menyimpan Fasilitas:</strong>
                <ul class="list-disc pl-5 space-y-1 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data" x-data="{ photoPreview: null, removePhoto: false }" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Fasilitas <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $facility->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="location" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Lokasi / Gedung / Lantai
                    </label>
                    <input type="text" id="location" name="location" value="{{ old('location', $facility->location) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nomor Urutan Tampil
                    </label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $facility->sort_order) }}" min="0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Deskripsi Fasilitas & Peralatan
                    </label>
                    <textarea id="description" name="description" rows="4" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('description', $facility->description) }}</textarea>
                </div>

                <div class="sm:col-span-2 pt-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Foto Fasilitas
                    </label>
                    <div class="flex items-center gap-5">
                        <div class="w-36 h-24 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden relative shrink-0 shadow-2xs">
                            <template x-if="photoPreview">
                                <img :src="photoPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                <img src="{{ $facility->photo_url }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex-1 space-y-2">
                            <input type="file" id="photo" name="photo" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; removePhoto = false; }; reader.readAsDataURL(file); }" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[11px] text-slate-400">Pilih foto baru untuk mengganti. Format: JPG, PNG, WEBP (maksimal 2MB).</p>
                            @if($facility->photo)
                                <div class="pt-1">
                                    <label class="inline-flex items-center gap-2 text-xs text-rose-600 cursor-pointer">
                                        <input type="checkbox" name="remove_photo" value="1" x-model="removePhoto" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                        <span>Hapus foto kustom dan gunakan foto standar</span>
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2 pt-2">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $facility->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        <span class="text-xs font-semibold text-slate-700">Tampilkan fasilitas ini di website publik (Status Aktif)</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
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
