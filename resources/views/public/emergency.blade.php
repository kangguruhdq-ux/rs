@extends('layouts.public')

@section('title', 'Instalasi Gawat Darurat (IGD 24 Jam) - ' . \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL'))

@section('content')
<!-- Emergency Banner -->
<div class="bg-red-800 text-white py-14 lg:py-20 relative overflow-hidden border-b border-red-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-white text-red-700 tracking-wide uppercase shadow-xs mb-4">
                    <span class="w-2 h-2 rounded-full bg-red-600 animate-ping"></span>
                    Layanan Kritis 24 Jam Siaga Penuh
                </span>
                <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white mb-4">
                    Instalasi Gawat Darurat & Ambulans Cepat Tanggap
                </h1>
                <p class="text-base sm:text-lg text-red-100 leading-relaxed mb-8">
                    Penanganan kondisi gawat darurat medis, trauma kecelakaan, serangan jantung, dan stroke secara cepat, tepat, dan terkoordinasi oleh tim dokter spesialis emergensi bersertifikasi ACLS & ATLS.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::get('hospital_emergency_phone', '0215550911')) }}" class="inline-flex items-center justify-center gap-3 px-8 py-4 rounded-xl bg-white text-red-700 font-extrabold text-lg shadow-lg hover:bg-red-50 transition-colors">
                        <svg class="w-6 h-6 text-red-600 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        HOTLINE IGD: {{ \App\Models\Setting::get('hospital_emergency_phone', '(021) 555-0911') }}
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-4 rounded-xl bg-red-900/80 hover:bg-red-950 text-white font-semibold text-base border border-red-700 transition-colors">
                        Petunjuk Lokasi & Dropzone
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-3xl overflow-hidden border border-red-700 shadow-2xl relative group">
                    <img src="{{ \App\Models\Setting::getEmergencyHeroImageUrl() }}" alt="Unit Gawat Darurat" class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute bottom-3 left-3 right-3 p-3 rounded-xl bg-slate-900/85 backdrop-blur-md border border-slate-700 text-xs text-white text-center font-medium">
                        Unit Reaksi Cepat IGD & Ambulans Siaga 24 Jam
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Triage Protocol -->
<div class="py-16 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-700 bg-teal-50 px-3 py-1 rounded-full border border-teal-200">Standar Triase Medis</span>
            <h2 class="text-3xl font-extrabold text-slate-900 mt-3">Sistem Prioritas Penanganan IGD</h2>
            <p class="text-slate-600 mt-2">
                Pasien di IGD dilayani berdasarkan tingkat keparahan klinis dan ancaman nyawa, bukan berdasarkan urutan waktu kedatangan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Merah -->
            <div class="interactive-card border-2 border-red-500 rounded-2xl p-6 bg-red-50/40 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-red-600 text-white uppercase tracking-wider">
                            Kategori 1: Merah
                        </span>
                        <span class="text-xs font-mono font-bold text-red-700">Respon: 0 Detik (Seketika)</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">Gawat Darurat Mengancam Jiwa</h3>
                    <p class="text-sm text-slate-700 mb-4 leading-relaxed">
                        Kondisi henti napas, henti jantung, syok berat, cedera kepala parah akibat trauma, sesak napas akut, atau stroke akut onset &lt; 4,5 jam.
                    </p>
                </div>
                <div class="pt-4 border-t border-red-200 text-xs text-red-900 font-semibold flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Langsung masuk Ruang Resusitasi Bedah/Medik
                </div>
            </div>

            <!-- Kuning -->
            <div class="interactive-card border-2 border-amber-400 rounded-2xl p-6 bg-amber-50/40 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-amber-500 text-white uppercase tracking-wider">
                            Kategori 2: Kuning
                        </span>
                        <span class="text-xs font-mono font-bold text-amber-700">Respon: &lt; 15 Menit</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">Darurat Tidak Kritis</h3>
                    <p class="text-sm text-slate-700 mb-4 leading-relaxed">
                        Pasien dengan patah tulang tanpa perdarahan masif, nyeri dada khas jantung dengan tanda vital stabil, asma akut sedang, atau luka bakar luas.
                    </p>
                </div>
                <div class="pt-4 border-t border-amber-200 text-xs text-amber-900 font-semibold flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Pemeriksaan & observasi di Ruang Tindakan IGD
                </div>
            </div>

            <!-- Hijau -->
            <div class="interactive-card border-2 border-emerald-500 rounded-2xl p-6 bg-emerald-50/40 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-600 text-white uppercase tracking-wider">
                            Kategori 3: Hijau
                        </span>
                        <span class="text-xs font-mono font-bold text-emerald-700">Respon: &lt; 60 Menit</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">Tidak Gawat Tidak Darurat</h3>
                    <p class="text-sm text-slate-700 mb-4 leading-relaxed">
                        Demam ringan tanpa dehidrasi berat, batuk pilek ringan, nyeri perut ringan, luka lecet superfisial tanpa ancaman kegawatdaruratan organ.
                    </p>
                </div>
                <div class="pt-4 border-t border-emerald-200 text-xs text-emerald-900 font-semibold flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Pelayanan poliklinik atau ruang rawat jalan IGD
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Layanan Ambulans & Hotline Info -->
<div class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 shadow-sm grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-rose-600 bg-rose-50 px-3 py-1 rounded-full border border-rose-200">
                    Armada Ambulans Terintegrasi
                </span>
                <h3 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-4 mb-4">
                    Penjemputan Medis Darurat & Evakuasi Cepat
                </h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    Ambulans kami dilengkapi dengan defibrilator (AED), ventilator portabel, tabung oksigen, monitor tanda vital digital, dan didampingi perawat bersertifikasi emergensi siap menjemput pasien di seluruh area Jabodetabek.
                </p>
                <div class="flex items-center gap-3">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::get('hospital_emergency_phone', '0215550911')) }}" class="px-6 py-3 bg-red-700 hover:bg-red-800 text-white font-bold text-sm rounded-xl transition-colors">
                        Hubungi Penjemputan Ambulans
                    </a>
                </div>
            </div>
            <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-md">
                <img src="{{ \App\Models\Setting::getEmergencyFacilityImageUrl() }}" alt="Fasilitas Rumah Sakit" class="w-full h-72 object-cover">
            </div>
        </div>
    </div>
</div>
@endsection
