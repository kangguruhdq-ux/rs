@extends('layouts.portal')

@section('title', 'Pengaturan & Branding Rumah Sakit')
@section('page-title', 'Konfigurasi Sistem & Branding')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Identitas & Branding Rumah Sakit</h2>
                <p class="text-xs text-slate-500 mt-1">Konfigurasi nama institusi, kontak darurat, kustomisasi logo, dan tarif standar konsultasi.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold font-mono bg-purple-50 text-purple-700 border border-purple-200">
                SUPER_ADMIN ONLY
            </span>
        </div>

        @if(session('success'))
            <div class="m-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <strong class="font-bold block mb-1">Gagal Menyimpan Pengaturan:</strong>
                <ul class="list-disc pl-5 space-y-1 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('superadmin.settings.update') }}" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-8">
            @csrf
            @method('PUT')

            <!-- Identitas Umum -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Profil Institusi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="hospital_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Rumah Sakit <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="hospital_name" name="hospital_name" value="{{ old('hospital_name', $settings['hospital_name'] ?? 'SKAGATA HOSPITAL') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="hospital_tagline" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Tagline / Motto Layanan
                        </label>
                        <input type="text" id="hospital_tagline" name="hospital_tagline" value="{{ old('hospital_tagline', $settings['hospital_tagline'] ?? 'Pelayanan Kesehatan Paripurna & Beretika') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="hospital_description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Deskripsi Singkat Rumah Sakit
                        </label>
                        <textarea id="hospital_description" name="hospital_description" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('hospital_description', $settings['hospital_description'] ?? '') }}</textarea>
                    </div>

                    <div>
                        <label for="primary_color" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Warna Utama Tema (#HEX) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="primary_color" name="primary_color" value="{{ old('primary_color', $settings['primary_color'] ?? '#0d9488') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="default_consultation_fee" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Tarif Standar Konsultasi Dokter (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="default_consultation_fee" name="default_consultation_fee" value="{{ old('default_consultation_fee', $settings['default_consultation_fee'] ?? 150000) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="logo" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Unggah Logo Institusi (PNG/JPG - Maks 2MB)
                        </label>
                        <input type="file" id="logo" name="logo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                    </div>
                </div>
            </div>

            <!-- Kontak & Gawat Darurat -->
            <div class="pt-6 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Kontak Resmi & Jalur Darurat</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="hospital_address" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Alamat Fisik Rumah Sakit <span class="text-red-500">*</span>
                        </label>
                        <textarea id="hospital_address" name="hospital_address" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('hospital_address', $settings['hospital_address'] ?? 'Jl. Kesehatan No. 100, Jakarta Pusat') }}</textarea>
                    </div>

                    <div>
                        <label for="hospital_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Telepon Informasi (PABX) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="hospital_phone" name="hospital_phone" value="{{ old('hospital_phone', $settings['hospital_phone'] ?? '(021) 555-0100') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="hospital_email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Email Resmi <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="hospital_email" name="hospital_email" value="{{ old('hospital_email', $settings['hospital_email'] ?? 'info@skagatahospital.com') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="emergency_phone" class="block text-xs font-bold uppercase tracking-wider text-red-700 mb-1.5">
                            Hotline IGD 24 Jam <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone', $settings['emergency_phone'] ?? '(021) 555-0911') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-red-300 text-xs font-bold text-red-700 focus:ring-2 focus:ring-red-500 outline-hidden">
                    </div>

                    <div>
                        <label for="emergency_whatsapp" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            WhatsApp Ambulans Cito
                        </label>
                        <input type="text" id="emergency_whatsapp" name="emergency_whatsapp" value="{{ old('emergency_whatsapp', $settings['emergency_whatsapp'] ?? '0811911911') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="px-8 py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs">
                    Simpan Pengaturan Branding
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
