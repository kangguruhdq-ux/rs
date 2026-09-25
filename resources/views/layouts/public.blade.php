<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50 text-slate-800">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pelayanan Kesehatan Terpercaya') - {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        [x-cloak] { display: none !important; }
        :root {
            --primary: {{ \App\Models\Setting::get('primary_color', '#0d9488') }};
        }
    </style>
</head>
<body class="min-h-full flex flex-col font-sans antialiased bg-slate-50 text-slate-900" x-data="{ mobileMenuOpen: false }">

    {{-- Top Emergency & Info Banner --}}
    <div class="bg-slate-900 text-slate-200 text-xs py-2 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 text-rose-400 font-semibold">
                    <svg class="w-3.5 h-3.5 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    IGD 24 JAM: <a href="tel:{{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}" class="hover:underline font-mono text-white">{{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}</a>
                </span>
                <span class="hidden md:inline text-slate-400">•</span>
                <span class="hidden md:inline text-slate-300">
                    {{ \App\Models\Setting::get('hospital_address', 'Jl. Merdeka Sehat No. 128, Jakarta') }}
                </span>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-slate-400">Jam Layanan: <strong class="text-slate-200">24 Jam</strong></span>
                <a href="{{ route('emergency') }}" class="text-rose-400 hover:text-rose-300 font-medium">Informasi Kedaruratan &rarr;</a>
            </div>
        </div>
    </div>

    {{-- Main Navigation Bar --}}
    {{-- Main Navigation Bar (Spacious & Modern) --}}
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                {{-- Brand Identity --}}
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 focus:outline-hidden focus:ring-2 focus:ring-teal-600 rounded-xl p-1">
                        @if(\App\Models\Setting::getLogoUrl())
                            <img src="{{ \App\Models\Setting::getLogoUrl() }}" alt="{{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}" class="w-11 h-11 object-contain rounded-xl">
                        @else
                            <div class="w-11 h-11 rounded-xl bg-teal-700 text-white flex items-center justify-center font-bold text-xl shadow-xs">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <span class="text-lg md:text-xl font-bold text-slate-900 tracking-tight block leading-tight">
                                {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}
                            </span>
                            <span class="text-[11px] text-teal-700 font-semibold block tracking-wide">Pusat Layanan Medis Modern</span>
                        </div>
                    </a>
                </div>

                {{-- Desktop Navigation Links with Generous Breathing Room & Dropdowns --}}
                <nav class="hidden xl:flex items-center gap-2 font-medium text-[13px] text-slate-700">
                    {{-- 1. Beranda --}}
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-colors {{ request()->routeIs('home') ? 'text-teal-700 font-bold bg-teal-50/60' : '' }}">
                        Beranda
                    </a>

                    {{-- 2. Profil & Fasilitas (Dropdown) --}}
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" class="px-3.5 py-2 rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center gap-1.5 {{ request()->routeIs('about') || request()->routeIs('facilities.*') || request()->routeIs('public.beds') ? 'text-teal-700 font-bold bg-teal-50/60' : '' }}">
                            <span>Tentang RS</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180 text-teal-600': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" x-cloak 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                             class="absolute left-0 mt-1 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50 space-y-1">
                            <a href="{{ route('about') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Profil & Visi Misi</span>
                                    <span class="text-[11px] text-slate-400 block">Sejarah, visi, dan akreditasi RS</span>
                                </div>
                            </a>
                            <a href="{{ route('facilities.index') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Fasilitas Penunjang</span>
                                    <span class="text-[11px] text-slate-400 block">Laboratorium, radiologi, Cath Lab</span>
                                </div>
                            </a>
                            <a href="{{ route('public.beds') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold text-slate-900">Info Kamar / Bed</span>
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    </div>
                                    <span class="text-[11px] text-slate-400 block">Ketersediaan tempat tidur realtime</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- 3. Layanan & MCU (Dropdown) --}}
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" class="px-3.5 py-2 rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center gap-1.5 {{ request()->routeIs('services.*') || request()->routeIs('public.mcu') || request()->routeIs('mcu.*') || request()->routeIs('emergency') ? 'text-teal-700 font-bold bg-teal-50/60' : '' }}">
                            <span>Layanan & Tarif</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180 text-teal-600': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" x-cloak 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                             class="absolute left-0 mt-1 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50 space-y-1">
                            <a href="{{ route('services.index') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Layanan Medis & Biaya</span>
                                    <span class="text-[11px] text-slate-400 block">Katalog tarif tindakan & prosedur</span>
                                </div>
                            </a>
                            <a href="{{ route('public.mcu') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Paket MCU Preventif</span>
                                    <span class="text-[11px] text-slate-400 block">Silver, Gold, Platinum Jantung</span>
                                </div>
                            </a>
                            <a href="{{ route('emergency') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-rose-50/60 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-rose-700 block">IGD & Ambulans 24 Jam</span>
                                    <span class="text-[11px] text-slate-400 block">Penanganan trauma gawat darurat</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- 4. Dokter & Jadwal (Dropdown) --}}
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" class="px-3.5 py-2 rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center gap-1.5 {{ request()->routeIs('doctors.*') || request()->routeIs('public.schedules') || request()->routeIs('clinics.*') ? 'text-teal-700 font-bold bg-teal-50/60' : '' }}">
                            <span>Dokter & Jadwal</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180 text-teal-600': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" x-cloak 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                             class="absolute left-0 mt-1 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50 space-y-1">
                            <a href="{{ route('doctors.index') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Daftar Dokter Spesialis</span>
                                    <span class="text-[11px] text-slate-400 block">Profil keahlian medis dan SIP</span>
                                </div>
                            </a>
                            <a href="{{ route('public.schedules') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Jadwal Praktik Dokter</span>
                                    <span class="text-[11px] text-slate-400 block">Filter hari dan jam praktik dokter</span>
                                </div>
                            </a>
                            <a href="{{ route('clinics.index') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Poliklinik Rawat Jalan</span>
                                    <span class="text-[11px] text-slate-400 block">Poli Umum, Jantung, Anak, Saraf</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- 5. Informasi & Edukasi (Dropdown) --}}
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" class="px-3.5 py-2 rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-colors flex items-center gap-1.5 {{ request()->routeIs('articles.*') ? 'text-teal-700 font-bold bg-teal-50/60' : '' }}">
                            <span>Informasi & Edukasi</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180 text-teal-600': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" x-cloak 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                             class="absolute left-0 mt-1 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50 space-y-1">
                            <a href="{{ route('articles.index') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Artikel & Tips Sehat</span>
                                    <span class="text-[11px] text-slate-400 block">Edukasi medis terverifikasi dokter</span>
                                </div>
                            </a>
                            <a href="{{ url('/display/queues') }}" target="_blank" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold text-teal-700">Layar TV Antrean</span>
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    </div>
                                    <span class="text-[11px] text-slate-400 block">Monitor audio pemanggil antrean</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- 6. Kontak & Pengaduan --}}
                    <a href="{{ route('contact') }}" class="px-3.5 py-2 rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-colors {{ request()->routeIs('contact') ? 'text-teal-700 font-bold bg-teal-50/60' : '' }}">
                        Kontak
                    </a>
                </nav>

                {{-- Action / Auth CTA --}}
                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        @php
                            $roleRoute = match(auth()->user()->role) {
                                'ADMIN', 'SUPER_ADMIN' => route('admin.dashboard'),
                                'DOCTOR' => route('doctor.dashboard'),
                                'NURSE' => route('staff.nurse.dashboard'),
                                'REGISTRATION' => route('staff.registration.dashboard'),
                                'PHARMACY' => route('staff.pharmacy.dashboard'),
                                'LABORATORY' => route('staff.laboratory.dashboard'),
                                default => route('patient.dashboard'),
                            };
                        @endphp
                        <a href="{{ $roleRoute }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-teal-700 text-white text-xs font-bold rounded-xl hover:bg-teal-800 transition shadow-xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Portal Medis ({{ auth()->user()->name }})</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2.5 text-slate-400 hover:text-rose-600 rounded-xl hover:bg-slate-100 transition" title="Keluar">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2.5 text-xs font-bold text-slate-700 hover:text-teal-700 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-teal-700 text-white text-xs font-bold rounded-xl hover:bg-teal-800 transition shadow-xs">
                            Daftar Pasien
                        </a>
                    @endauth
                </div>

                {{-- Mobile Menu Button --}}
                <div class="flex items-center xl:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="p-2.5 text-slate-600 hover:text-slate-900 rounded-xl hover:bg-slate-100 focus:outline-hidden" aria-label="Menu navigasi">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" x-show="!mobileMenuOpen">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" x-show="mobileMenuOpen" x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Drawer (Organized & Clean) --}}
        <div x-show="mobileMenuOpen" x-cloak class="xl:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-1 max-h-[80vh] overflow-y-auto">
            <a href="{{ route('home') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-slate-800 hover:bg-slate-100 text-xs">Beranda</a>
            <div class="px-3.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Profil & Fasilitas</div>
            <a href="{{ route('about') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Tentang Kami</a>
            <a href="{{ route('facilities.index') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Fasilitas Penunjang</a>
            <a href="{{ route('public.beds') }}" class="block px-3.5 py-2 rounded-xl text-emerald-700 font-bold hover:bg-emerald-50 text-xs">Info Ketersediaan Kamar / Bed</a>
            
            <div class="px-3.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Layanan & Tarif</div>
            <a href="{{ route('services.index') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Layanan Medis & Biaya</a>
            <a href="{{ route('public.mcu') }}" class="block px-3.5 py-2 rounded-xl text-teal-700 font-bold hover:bg-teal-50 text-xs">Paket Medical Check Up (MCU)</a>
            <a href="{{ route('emergency') }}" class="block px-3.5 py-2 rounded-xl text-rose-600 font-bold bg-rose-50 text-xs">IGD & Ambulans 24 Jam</a>

            <div class="px-3.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Dokter & Jadwal</div>
            <a href="{{ route('doctors.index') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Daftar Dokter Spesialis</a>
            <a href="{{ route('public.schedules') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Jadwal Praktik Dokter</a>
            <a href="{{ route('clinics.index') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Poliklinik Rawat Jalan</a>

            <div class="px-3.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Informasi & Kontak</div>
            <a href="{{ route('articles.index') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Artikel & Tips Sehat</a>
            <a href="{{ url('/display/queues') }}" target="_blank" class="block px-3.5 py-2 rounded-xl text-teal-700 font-bold hover:bg-slate-100 text-xs">Layar TV Antrean (Suara) &rarr;</a>
            <a href="{{ route('contact') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Kontak & Lokasi</a>

            <div class="pt-4 mt-2 border-t border-slate-200 flex flex-col gap-2">
                @auth
                    <a href="{{ $roleRoute ?? route('patient.dashboard') }}" class="w-full text-center px-4 py-2.5 bg-teal-700 text-white font-bold rounded-xl text-xs">Masuk Portal Medis</a>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center px-4 py-2.5 text-slate-700 font-bold border border-slate-300 rounded-xl text-xs">Masuk</a>
                    <a href="{{ route('register') }}" class="w-full text-center px-4 py-2.5 bg-teal-700 text-white font-bold rounded-xl text-xs">Daftar Pasien Baru</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 px-4 py-3 text-emerald-800 text-sm">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    @if(session('info'))
        <div class="bg-blue-50 border-b border-blue-200 px-4 py-3 text-blue-800 text-sm">
            <div class="max-w-7xl mx-auto flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('info') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border-b border-rose-200 px-4 py-3 text-rose-800 text-sm">
            <div class="max-w-7xl mx-auto">
                <div class="font-semibold mb-1">Terdapat kesalahan pada formulir:</div>
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1 page-entrance">
        @yield('content')
    </main>

    {{-- Institutional Hospital Footer --}}
    <footer class="bg-slate-900 text-slate-300 pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                {{-- Col 1: Identity --}}
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-lg">
                            +
                        </div>
                        <span class="text-lg font-bold text-white tracking-tight">
                            {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ \App\Models\Setting::get('hospital_description', 'Pusat pelayanan kesehatan komprehensif terpercaya dengan fasilitas medis modern dan tenaga profesional berintegritas tinggi.') }}
                    </p>
                    <div class="text-xs text-slate-400 space-y-1">
                        <div>Terakreditasi Paripurna KARS</div>
                        <div>Izin Operasional: No. 445/781/DINKES/2022</div>
                    </div>
                </div>

                {{-- Col 2: Poliklinik & Layanan --}}
                <div>
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-4">Layanan Medis</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('clinics.index') }}" class="hover:text-white transition">Poli Penyakit Dalam</a></li>
                        <li><a href="{{ route('clinics.index') }}" class="hover:text-white transition">Poli Anak & Tumbuh Kembang</a></li>
                        <li><a href="{{ route('clinics.index') }}" class="hover:text-white transition">Poli Jantung & Pembuluh Darah</a></li>
                        <li><a href="{{ route('clinics.index') }}" class="hover:text-white transition">Poli Bedah & Konservasi Gigi</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-white transition">Laboratorium & Diagnostik</a></li>
                        <li><a href="{{ route('facilities.index') }}" class="hover:text-white transition">Rawat Inap & ICU</a></li>
                    </ul>
                </div>

                {{-- Col 3: Akses Cepat Pasien --}}
                <div>
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-4">Akses Pasien</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Portal Pasien (Masuk)</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Pendaftaran Pasien Baru</a></li>
                        <li><a href="{{ route('doctors.index') }}" class="hover:text-white transition">Jadwal Praktek Dokter</a></li>
                        <li><a href="{{ route('emergency') }}" class="hover:text-white transition text-rose-400">Panduan IGD Kedaruratan</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-white transition">Pusat Informasi Kesehatan</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Pusat Bantuan & Pengaduan</a></li>
                    </ul>
                </div>

                {{-- Col 4: Kontak & Emergency --}}
                <div class="space-y-3">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-4">Kontak & Lokasi</h4>
                    <p class="text-xs text-slate-400">
                        {{ \App\Models\Setting::get('hospital_address', 'Jl. Merdeka Sehat No. 128, Jakarta Pusat') }}
                    </p>
                    <div class="text-xs space-y-1">
                        <div>Call Center: <strong class="text-white">{{ \App\Models\Setting::get('hospital_phone', '(021) 555-0199') }}</strong></div>
                        <div>WhatsApp: <strong class="text-white">{{ \App\Models\Setting::get('hospital_whatsapp', '+6281234567890') }}</strong></div>
                        <div>Email: <strong class="text-white">{{ \App\Models\Setting::get('hospital_email', 'info@neoshospital.com') }}</strong></div>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('emergency') }}" class="inline-block px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded text-xs font-semibold">
                            Hotline Darurat: {{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <div>
                    &copy; {{ date('Y') }} {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}. Seluruh hak cipta dilindungi undang-undang.
                </div>
                <div class="flex gap-6">
                    <a href="{{ route('about') }}" class="hover:text-slate-400">Privasi & Kerahasiaan Medis</a>
                    <a href="{{ route('contact') }}" class="hover:text-slate-400">Standar Pelayanan</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
