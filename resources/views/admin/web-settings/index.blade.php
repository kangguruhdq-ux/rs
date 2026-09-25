@extends('layouts.portal')

@section('title', 'Pengaturan Website & Media')
@section('page-title', 'Pengaturan Website & Foto')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Manajemen Website & Branding RS</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola identitas, logo, foto gedung, banner hero, nomor darurat, dan informasi publik rumah sakit.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" target="_blank" class="px-3.5 py-2 border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5 shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat Website
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
            <strong class="font-bold block mb-1">Gagal Menyimpan Pengaturan:</strong>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.web-settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- 1. Identitas Rumah Sakit & Logo -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Identitas & Logo Rumah Sakit</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Nama resmi, semboyan pelayanan, warna aksen branding, dan logo resmi.</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-teal-50 text-teal-700">Branding</span>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="hospital_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Rumah Sakit <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="hospital_name" name="hospital_name" value="{{ old('hospital_name', $settings['hospital_name'] ?? 'NEOS HOSPITAL') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="hospital_tagline" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Tagline / Moto Rumah Sakit
                        </label>
                        <input type="text" id="hospital_tagline" name="hospital_tagline" value="{{ old('hospital_tagline', $settings['hospital_tagline'] ?? 'Pelayanan Kesehatan Paripurna, Modern, dan Berkeadaban') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="primary_color" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Warna Aksen Primer (Hex) <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="color" id="primary_color_picker" value="{{ old('primary_color', $settings['primary_color'] ?? '#0d9488') }}" oninput="document.getElementById('primary_color').value = this.value" class="w-10 h-10 rounded-lg cursor-pointer border border-slate-300 p-1">
                            <input type="text" id="primary_color" name="primary_color" value="{{ old('primary_color', $settings['primary_color'] ?? '#0d9488') }}" required oninput="document.getElementById('primary_color_picker').value = this.value" class="w-32 px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono uppercase focus:ring-2 focus:ring-teal-500 outline-hidden">
                        </div>
                    </div>

                    <div>
                        <label for="default_consultation_fee" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Tarif Konsultasi Dasar (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="default_consultation_fee" name="default_consultation_fee" value="{{ old('default_consultation_fee', $settings['default_consultation_fee'] ?? 150000) }}" min="0" step="1000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="hospital_description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Deskripsi Profil Rumah Sakit
                        </label>
                        <textarea id="hospital_description" name="hospital_description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('hospital_description', $settings['hospital_description'] ?? 'NEOS HOSPITAL adalah institusi pelayanan kesehatan rujukan utama yang menyediakan spektrum pelayanan medis rawat jalan terintegrasi, rawat inap berstandar KARS, IGD 24 jam responsif, laboratorium terakreditasi, dan instalasi farmasi presisi.') }}</textarea>
                    </div>
                </div>

                <!-- Logo Upload -->
                <div class="pt-4 border-t border-slate-100" x-data="{ logoPreview: null }">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Logo Resmi Rumah Sakit
                    </label>
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center p-2 shrink-0">
                            <template x-if="logoPreview">
                                <img :src="logoPreview" class="max-h-full max-w-full object-contain">
                            </template>
                            <template x-if="!logoPreview">
                                @if(\App\Models\Setting::getLogoUrl())
                                    <img src="{{ \App\Models\Setting::getLogoUrl() }}" alt="Logo" class="max-h-full max-w-full object-contain">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-teal-700 text-white flex items-center justify-center font-bold text-2xl">
                                        +
                                    </div>
                                @endif
                            </template>
                        </div>
                        <div class="flex-1 space-y-1.5">
                            <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { logoPreview = e.target.result; }; reader.readAsDataURL(file); }" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[11px] text-slate-400">Format: PNG transparan, JPG, WEBP. Maksimal 2MB. Tampil di header, footer, & kop dokumen.</p>
                            @if(!empty($settings['hospital_logo']))
                                <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer pt-1">
                                    <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                    <span>Hapus logo kustom (Gunakan simbol standar)</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Manajemen Foto Utama Website (Hero Banner & Eksterior Gedung) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Foto & Media Utama Website</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola foto gedung rumah sakit dan banner visual yang tampil di beranda publik & tentang kami.</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700">Foto Website</span>
            </div>

            <div class="p-6 space-y-6">
                <!-- Foto Gedung Eksterior RS -->
                <div x-data="{ exteriorPreview: null }">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Foto Gedung / Eksterior Rumah Sakit (Beranda & Tentang Kami)
                    </label>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                        <div class="w-full sm:w-48 h-32 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden relative shrink-0 shadow-2xs">
                            <template x-if="exteriorPreview">
                                <img :src="exteriorPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!exteriorPreview">
                                <img src="{{ \App\Models\Setting::getExteriorImageUrl() }}" alt="Gedung RS" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex-1 space-y-1.5">
                            <input type="file" id="exterior_image" name="exterior_image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { exteriorPreview = e.target.result; }; reader.readAsDataURL(file); }" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[11px] text-slate-400">Ganti foto fasad gedung RS. Format: JPG, PNG, WEBP (maks. 4MB). Tampil langsung pada Beranda & Tentang Kami.</p>
                        </div>
                    </div>
                </div>

                <!-- Foto Hero Banner Beranda -->
                <div class="pt-6 border-t border-slate-100" x-data="{ heroPreview: null }">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Foto Banner Visual Utama (Hero Showcase)
                    </label>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                        <div class="w-full sm:w-48 h-32 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden relative shrink-0 shadow-2xs">
                            <template x-if="heroPreview">
                                <img :src="heroPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!heroPreview">
                                <img src="{{ \App\Models\Setting::getHeroImageUrl() }}" alt="Hero Banner" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="flex-1 space-y-1.5">
                            <input type="file" id="hero_image" name="hero_image" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { heroPreview = e.target.result; }; reader.readAsDataURL(file); }" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[11px] text-slate-400">Unggah foto perawat, dokter, atau fasilitas beresolusi tinggi untuk banner atas website.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Kontak, Alamat, & Layanan Gawat Darurat (IGD 24 Jam) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Kontak, Alamat & IGD 24 Jam</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Informasi saluran telepon, WhatsApp, dan lokasi ambulans kedaruratan.</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700">Kedaruratan</span>
            </div>

            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="emergency_phone" class="block text-xs font-bold uppercase tracking-wider text-rose-700 mb-1.5">
                            Hotline IGD 24 Jam <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone', $settings['emergency_phone'] ?? '(021) 555-0119') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-rose-300 font-mono text-xs font-bold text-rose-700 focus:ring-2 focus:ring-rose-500 outline-hidden">
                    </div>

                    <div>
                        <label for="emergency_whatsapp" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            WhatsApp Ambulans & IGD
                        </label>
                        <input type="text" id="emergency_whatsapp" name="emergency_whatsapp" value="{{ old('emergency_whatsapp', $settings['emergency_whatsapp'] ?? '081199990119') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="hospital_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Telepon Sentral / Operator RS <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="hospital_phone" name="hospital_phone" value="{{ old('hospital_phone', $settings['hospital_phone'] ?? '(021) 555-0100') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="hospital_whatsapp" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            WhatsApp Informasi & Pendaftaran
                        </label>
                        <input type="text" id="hospital_whatsapp" name="hospital_whatsapp" value="{{ old('hospital_whatsapp', $settings['hospital_whatsapp'] ?? '081288880100') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="hospital_email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Email Informasi Resmi <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="hospital_email" name="hospital_email" value="{{ old('hospital_email', $settings['hospital_email'] ?? 'info@neoshospital.com') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="google_maps_url" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Tautan Google Maps
                        </label>
                        <input type="url" id="google_maps_url" name="google_maps_url" value="{{ old('google_maps_url', $settings['google_maps_url'] ?? 'https://maps.google.com/?q=Jakarta') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="hospital_address" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Alamat Lengkap Rumah Sakit <span class="text-red-500">*</span>
                        </label>
                        <textarea id="hospital_address" name="hospital_address" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('hospital_address', $settings['hospital_address'] ?? 'Jl. Merdeka Sehat No. 128, Jakarta Pusat, DKI Jakarta 10110') }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="emergency_location_note" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Petunjuk Akses Masuk IGD
                        </label>
                        <input type="text" id="emergency_location_note" name="emergency_location_note" value="{{ old('emergency_location_note', $settings['emergency_location_note'] ?? 'Akses langsung pintu timur melalui Jl. Layanan Darurat dengan ramp ambulans.') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" class="px-8 py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-md">
                Simpan Seluruh Pengaturan & Foto
            </button>
        </div>
    </form>
</div>
@endsection
