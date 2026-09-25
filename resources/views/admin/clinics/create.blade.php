@extends('layouts.portal')

@section('title', 'Tambah Poliklinik Baru')
@section('page-title', 'Tambah Poliklinik')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.clinics.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Poliklinik
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-900">Formulir Pendaftaran Poliklinik</h2>
            <p class="text-xs text-slate-500 mt-1">Lengkapi data master poli spesialis baru beserta penomoran antrean.</p>
        </div>

        @if($errors->any())
            <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <strong class="font-bold block mb-1">Terjadi kesalahan input:</strong>
                <ul class="list-disc pl-5 space-y-1 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.clinics.store') }}" class="p-6 sm:p-8 space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Poliklinik <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Cth: Poli Penyakit Dalam" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="code" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kode Poliklinik <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" required placeholder="Cth: POLI-INT" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-mono uppercase focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="queue_prefix" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Prefix Kode Antrean <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="queue_prefix" name="queue_prefix" value="{{ old('queue_prefix', 'A') }}" required maxlength="5" placeholder="Cth: A, B, C" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-mono uppercase focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="consultation_duration" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Durasi Konsultasi / Pasien (Menit) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="consultation_duration" name="consultation_duration" value="{{ old('consultation_duration', 20) }}" min="5" max="120" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="location" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Lokasi Gedung / Lantai
                    </label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" placeholder="Cth: Gedung A Lantai 2 Sayap Barat" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Deskripsi Layanan Poliklinik
                    </label>
                    <textarea id="description" name="description" rows="3" placeholder="Uraian ruang lingkup penanganan medis..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('description') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded text-teal-600 focus:ring-teal-500">
                        <span>Aktifkan Poliklinik untuk Pendaftaran Online</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.clinics.index') }}" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs">
                    Simpan Poliklinik
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
