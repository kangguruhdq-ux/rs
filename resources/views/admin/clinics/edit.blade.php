@extends('layouts.portal')

@section('title', 'Edit Poliklinik - ' . $clinic->name)
@section('page-title', 'Edit Poliklinik')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    <div>
        <a href="{{ route('admin.clinics.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Poliklinik
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Compact Action Header --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/60">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Perbarui Poliklinik: {{ $clinic->name }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi layanan poli, kuota antrean, dan lokasi praktik.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.clinics.index') }}" class="px-3.5 py-1.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-white transition-colors">
                    Batal
                </a>
                <button type="submit" form="clinic-edit-form" class="px-4 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="m-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <strong class="font-bold block mb-1">Terjadi kesalahan input:</strong>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="clinic-edit-form" method="POST" action="{{ route('admin.clinics.update', $clinic) }}" class="p-4 sm:p-5 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nama Poliklinik <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $clinic->name) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="code" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Kode Poliklinik <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="code" name="code" value="{{ old('code', $clinic->code) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono uppercase focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="queue_prefix" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Prefix Antrean <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="queue_prefix" name="queue_prefix" value="{{ old('queue_prefix', $clinic->queue_prefix) }}" required maxlength="5" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono uppercase focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="consultation_duration" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Durasi Konsultasi / Pasien (Menit) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="consultation_duration" name="consultation_duration" value="{{ old('consultation_duration', $clinic->consultation_duration ?? 20) }}" min="5" max="120" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="location" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Lokasi Gedung / Lantai
                    </label>
                    <input type="text" id="location" name="location" value="{{ old('location', $clinic->location ?? $clinic->floor_location) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <label for="description" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Deskripsi Layanan
                    </label>
                    <textarea id="description" name="description" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('description', $clinic->description) }}</textarea>
                </div>

                <div class="sm:col-span-2 lg:col-span-4 pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $clinic->is_active) ? 'checked' : '' }} class="rounded text-teal-600 focus:ring-teal-500">
                        <span>Aktifkan Poliklinik</span>
                    </label>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('admin.clinics.index') }}" class="px-3.5 py-1.5 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
