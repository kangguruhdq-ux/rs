<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50 text-slate-800 overflow-x-hidden w-full max-w-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Portal Layanan Rumah Sakit Digital Terintegrasi - Janji Temu Poliklinik, Rawat Inap, Farmasi, Laboratorium, dan Dokter Spesialis.">
    <meta name="theme-color" content="#0d9488">
    <title>@yield('title', 'Pelayanan Kesehatan Terpercaya') - {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}</title>

    @if(\App\Models\Setting::getFaviconUrl())
        <link rel="icon" type="image/x-icon" href="{{ \App\Models\Setting::getFaviconUrl() }}">
        <link rel="shortcut icon" href="{{ \App\Models\Setting::getFaviconUrl() }}">
    @else
        <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%230d9488'><path d='M19 10.5h-5.5V5c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v5.5H5c-.83 0-1.5.67-1.5 1.5s.67 1.5 1.5 1.5h5.5V19c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5v-5.5H19c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5z'/></svg>">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        [x-cloak] { display: none !important; }
        :root {
            --primary: {{ \App\Models\Setting::get('primary_color', '#0d9488') }};
        }
    </style>
</head>
<body class="min-h-full flex flex-col font-sans antialiased bg-slate-50 text-slate-900 overflow-x-hidden w-full max-w-full" 
      x-data="{ 
          mobileMenuOpen: false, 
          searchOpen: false, 
          searchQuery: '', 
          searchResults: null, 
          searchLoading: false,
          searchTimeout: null,
          performSearch() {
              clearTimeout(this.searchTimeout);
              if (this.searchQuery.length < 2) {
                  this.searchResults = null;
                  this.searchLoading = false;
                  return;
              }
              this.searchLoading = true;
              this.searchTimeout = setTimeout(() => {
                  fetch('{{ route('api.search.global') }}?q=' + encodeURIComponent(this.searchQuery))
                      .then(res => res.json())
                      .then(data => {
                          this.searchResults = data;
                          this.searchLoading = false;
                      })
                      .catch(() => { this.searchLoading = false; });
              }, 250);
          }
      }"
      @keydown.window.ctrl.k.prevent="searchOpen = true; $nextTick(() => $refs.searchInput.focus())">
    {{-- Page Transition Loading Bar --}}
    <div id="page-progress-bar" class="fixed top-0 left-0 h-[2.5px] bg-gradient-to-r from-teal-500 via-emerald-400 to-sky-400 z-[9999] pointer-events-none transition-all duration-300 w-0 opacity-0"></div>

    {{-- Top Emergency & Info Banner (RS Bethesda Inspired) --}}
    <div class="bg-slate-950 text-slate-200 text-xs py-2 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 text-rose-400 font-bold">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    IGD & AMBULANS 24 JAM: 
                    <a href="tel:{{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}" class="hover:underline font-mono text-white tracking-wide">
                        {{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}
                    </a>
                </span>
                <span class="hidden md:inline-flex items-center gap-1.5 text-slate-300 text-[11px]">
                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{ \App\Models\Setting::get('hospital_address', 'Jl. Merdeka Sehat No. 128, Jakarta') }}
                </span>
            </div>
            <div class="flex items-center gap-4 text-[11px]">
                <span class="text-slate-400">Pendaftaran & Rawat Jalan: <strong class="text-slate-200 font-mono">08:00 - 21:00 WIB</strong></span>
                <a href="{{ route('public.visiting-hours') }}" class="text-teal-400 hover:text-teal-300 font-semibold transition">
                    Jam Besuk Pasien &rarr;
                </a>
            </div>
        </div>
    </div>

    {{-- Global Quick Search Modal (Sleek Backdrop) --}}
    <div x-show="searchOpen" x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20 bg-slate-900/60 backdrop-blur-sm flex items-start justify-center"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden" 
             @click.away="searchOpen = false">
            
            {{-- Search Bar Input --}}
            <div class="relative flex items-center border-b border-slate-100 px-5 py-4">
                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" 
                       x-ref="searchInput"
                       x-model="searchQuery" 
                       @input="performSearch()"
                       placeholder="Cari dokter spesialis, poliklinik, obat, paket MCU, atau artikel kesehatan..." 
                       class="w-full pl-3 pr-10 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-hidden">
                
                <template x-if="searchLoading">
                    <div class="w-5 h-5 border-2 border-teal-600 border-t-transparent rounded-full animate-spin"></div>
                </template>
                <button type="button" @click="searchOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 text-xs">
                    ESC
                </button>
            </div>

            {{-- Search Results Dropdown --}}
            <div class="max-h-[60vh] overflow-y-auto p-4 space-y-4">
                <template x-if="!searchQuery || searchQuery.length < 2">
                    <div class="py-8 text-center text-slate-400 text-xs">
                        Ketik minimal 2 huruf untuk mulai mencari layanan, obat, atau dokter...
                    </div>
                </template>

                <template x-if="searchResults && (searchResults.doctors.length > 0 || searchResults.clinics.length > 0 || searchResults.medicines.length > 0 || searchResults.mcu.length > 0 || searchResults.articles.length > 0)">
                    <div class="space-y-4">
                        {{-- Doctors Group --}}
                        <template x-if="searchResults.doctors.length > 0">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2 px-2">Dokter Spesialis</div>
                                <div class="space-y-1">
                                    <template x-for="d in searchResults.doctors" :key="d.title">
                                        <a :href="d.url" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 transition">
                                            <div>
                                                <span class="text-xs font-bold text-slate-900 block" x-text="d.title"></span>
                                                <span class="text-[11px] text-teal-600" x-text="d.subtitle"></span>
                                            </div>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-700">Dokter</span>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Clinics Group --}}
                        <template x-if="searchResults.clinics.length > 0">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2 px-2">Poliklinik</div>
                                <div class="space-y-1">
                                    <template x-for="c in searchResults.clinics" :key="c.title">
                                        <a :href="c.url" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 transition">
                                            <div>
                                                <span class="text-xs font-bold text-slate-900 block" x-text="c.title"></span>
                                                <span class="text-[11px] text-slate-400" x-text="c.subtitle"></span>
                                            </div>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">Poli</span>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Medicines Group --}}
                        <template x-if="searchResults.medicines.length > 0">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2 px-2">Katalog Obat Farmasi</div>
                                <div class="space-y-1">
                                    <template x-for="m in searchResults.medicines" :key="m.title">
                                        <a :href="m.url" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 transition">
                                            <div>
                                                <span class="text-xs font-bold text-slate-900 block" x-text="m.title"></span>
                                                <span class="text-[11px] text-emerald-700 font-mono" x-text="m.subtitle"></span>
                                            </div>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700">Farmasi</span>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- MCU Group --}}
                        <template x-if="searchResults.mcu.length > 0">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2 px-2">Paket MCU</div>
                                <div class="space-y-1">
                                    <template x-for="p in searchResults.mcu" :key="p.title">
                                        <a :href="p.url" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 transition">
                                            <div>
                                                <span class="text-xs font-bold text-slate-900 block" x-text="p.title"></span>
                                                <span class="text-[11px] text-teal-700 font-mono" x-text="p.subtitle"></span>
                                            </div>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-700">MCU</span>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Articles Group --}}
                        <template x-if="searchResults.articles.length > 0">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2 px-2">Edukasi & Artikel</div>
                                <div class="space-y-1">
                                    <template x-for="a in searchResults.articles" :key="a.title">
                                        <a :href="a.url" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 transition">
                                            <div>
                                                <span class="text-xs font-bold text-slate-900 block" x-text="a.title"></span>
                                                <span class="text-[11px] text-slate-400" x-text="a.subtitle"></span>
                                            </div>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700">Artikel</span>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="searchResults && searchResults.doctors.length === 0 && searchResults.clinics.length === 0 && searchResults.medicines.length === 0 && searchResults.mcu.length === 0 && searchResults.articles.length === 0 && !searchLoading">
                    <div class="py-8 text-center text-slate-400 text-xs">
                        Tidak ada data yang cocok dengan "<span x-text="searchQuery" class="font-bold"></span>".
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- Main Navigation Bar (Spacious, Elegant & Airy Layout) --}}
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                
                {{-- Brand Identity --}}
                <div class="flex items-center gap-4 shrink-0">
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
                            <span class="text-lg md:text-xl font-black text-slate-900 tracking-tight block leading-tight">
                                {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}
                            </span>
                            <span class="text-[11px] text-teal-700 font-semibold block tracking-wide">Pusat Layanan Medis Terpercaya</span>
                        </div>
                    </a>
                </div>

                {{-- Desktop Navigation Dropdowns (Spacious with Breathing Room) --}}
                <nav class="hidden lg:flex items-center gap-1 xl:gap-2 font-medium text-[13px] xl:text-sm text-slate-700">
                    {{-- 1. Beranda --}}
                    <a href="{{ route('home') }}" class="whitespace-nowrap px-3 xl:px-3.5 py-2 rounded-xl transition-colors {{ request()->routeIs('home') ? 'text-teal-700 font-bold bg-teal-50/80 border border-teal-100/60' : 'hover:bg-slate-100/80 hover:text-slate-900' }}">
                        Beranda
                    </a>

                    {{-- 2. Tentang RS (Dropdown) --}}
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" class="whitespace-nowrap px-3 xl:px-3.5 py-2 rounded-xl transition-colors flex items-center gap-1.5 {{ request()->routeIs('about') || request()->routeIs('public.history') || request()->routeIs('facilities.*') || request()->routeIs('public.visiting-hours') || request()->routeIs('public.partners') ? 'text-teal-700 font-bold bg-teal-50/80 border border-teal-100/60' : 'hover:bg-slate-100/80 hover:text-slate-900' }}">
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
                             class="absolute left-0 mt-1 w-72 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50 space-y-1">
                            <a href="{{ route('about') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Profil & Visi Misi</span>
                                    <span class="text-[11px] text-slate-400 block">Identitas, visi, misi, dan akreditasi KARS</span>
                                </div>
                            </a>
                            <a href="{{ route('public.history') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Sejarah Rumah Sakit</span>
                                    <span class="text-[11px] text-slate-400 block">Tonggak sejarah & transformasi RS</span>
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
                            <a href="{{ route('public.visiting-hours') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Tata Tertib & Jam Besuk</span>
                                    <span class="text-[11px] text-slate-400 block">Jadwal berkunjung & aturan penunggu</span>
                                </div>
                            </a>
                            <a href="{{ route('public.partners') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Rekanan Asuransi & BPJS</span>
                                    <span class="text-[11px] text-slate-400 block">Jaringan penjamin cashless JKN-KIS</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- 3. Layanan (Dropdown) --}}
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" class="whitespace-nowrap px-3 xl:px-3.5 py-2 rounded-xl transition-colors flex items-center gap-1.5 {{ request()->routeIs('services.*') || request()->routeIs('public.excellence') || request()->routeIs('public.mcu') || request()->routeIs('public.beds') || request()->routeIs('public.medicines') || request()->routeIs('emergency') ? 'text-teal-700 font-bold bg-teal-50/80 border border-teal-100/60' : 'hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <span>Layanan</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180 text-teal-600': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" x-cloak 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                             class="absolute left-0 mt-1 w-72 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50 space-y-1">
                            <a href="{{ route('public.excellence') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold text-slate-900">Layanan Unggulan</span>
                                        <span class="px-1.5 py-0.2 rounded text-[9px] font-black bg-rose-100 text-rose-700">HOT</span>
                                    </div>
                                    <span class="text-[11px] text-slate-400 block">Pusat Jantung (Cath Lab) & Stroke Center</span>
                                </div>
                            </a>
                            <a href="{{ route('public.beds') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold text-slate-900">Info Kamar / Bed Realtime</span>
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    </div>
                                    <span class="text-[11px] text-slate-400 block">Ketersediaan tempat tidur VVIP - Kelas 3</span>
                                </div>
                            </a>
                            <a href="{{ route('public.mcu') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Paket Medical Check Up (MCU)</span>
                                    <span class="text-[11px] text-slate-400 block">Skrining perorangan & korporat</span>
                                </div>
                            </a>
                            <a href="{{ route('public.medicines') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Informasi Obat & Harga Farmasi</span>
                                    <span class="text-[11px] text-slate-400 block">Edukasi PIO & katalog obat apotek</span>
                                </div>
                            </a>
                            <a href="{{ route('services.index') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Layanan Medis & Biaya Tindakan</span>
                                    <span class="text-[11px] text-slate-400 block">Katalog tarif tindakan penunjang</span>
                                </div>
                            </a>
                            <a href="{{ route('emergency') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-rose-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-rose-700 block">IGD & Ambulans 24 Jam</span>
                                    <span class="text-[11px] text-slate-400 block">Triage trauma & kedaruratan medis</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- 4. Dokter (Dropdown) --}}
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" class="whitespace-nowrap px-3 xl:px-3.5 py-2 rounded-xl transition-colors flex items-center gap-1.5 {{ request()->routeIs('doctors.*') || request()->routeIs('public.schedules') || request()->routeIs('clinics.*') ? 'text-teal-700 font-bold bg-teal-50/80 border border-teal-100/60' : 'hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <span>Dokter</span>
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
                                    <span class="text-xs font-bold text-slate-900 block">Profil Dokter Spesialis</span>
                                    <span class="text-[11px] text-slate-400 block">Keahlian klinis & SIP resmi</span>
                                </div>
                            </a>
                            <a href="{{ route('public.schedules') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Jadwal Praktik Dokter</span>
                                    <span class="text-[11px] text-slate-400 block">Filter hari dan sesi poliklinik</span>
                                </div>
                            </a>
                            <a href="{{ route('clinics.index') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Poliklinik Rawat Jalan</span>
                                    <span class="text-[11px] text-slate-400 block">Poli Jantung, Anak, Saraf, Bedah</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- 5. Informasi (Dropdown) --}}
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" class="whitespace-nowrap px-3 xl:px-3.5 py-2 rounded-xl transition-colors flex items-center gap-1.5 {{ request()->routeIs('articles.*') || request()->routeIs('public.agendas*') || request()->routeIs('public.patient-flow') ? 'text-teal-700 font-bold bg-teal-50/80 border border-teal-100/60' : 'hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <span>Informasi</span>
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
                                    <span class="text-[11px] text-slate-400 block">Edukasi medis terverifikasi</span>
                                </div>
                            </a>
                            <a href="{{ route('public.agendas') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Agenda & Kegiatan RS</span>
                                    <span class="text-[11px] text-slate-400 block">Donor darah, seminar, pelatihan</span>
                                </div>
                            </a>
                            <a href="{{ route('public.patient-flow') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">Alur Pelayanan Pasien</span>
                                    <span class="text-[11px] text-slate-400 block">Panduan alur rawat & BPJS</span>
                                </div>
                            </a>
                            <a href="{{ url('/display/queues') }}" target="_blank" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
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

                    {{-- 6. Kontak --}}
                    <a href="{{ route('contact') }}" class="whitespace-nowrap px-3 xl:px-3.5 py-2 rounded-xl transition-colors {{ request()->routeIs('contact') ? 'text-teal-700 font-bold bg-teal-50/80 border border-teal-100/60' : 'hover:bg-slate-100/80 hover:text-slate-900' }}">
                        Kontak
                    </a>
                </nav>

                {{-- Action: Global Search & Auth CTA (Clean & Compact) --}}
                <div class="hidden lg:flex items-center gap-2 shrink-0">
                    {{-- Global Search Button --}}
                    <button type="button" 
                            @click="searchOpen = true; $nextTick(() => $refs.searchInput.focus())" 
                            class="p-2 lg:px-2.5 lg:py-2 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-600 text-xs font-semibold transition flex items-center gap-1.5"
                            title="Pencarian Cepat (Ctrl+K)">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span class="hidden 2xl:inline">Cari</span>
                        <kbd class="hidden 2xl:inline px-1 py-0.5 text-[9px] font-mono bg-white rounded border border-slate-200 text-slate-400">Ctrl+K</kbd>
                    </button>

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
                        <a href="{{ $roleRoute }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-teal-700 text-white text-xs font-bold rounded-xl hover:bg-teal-800 transition shadow-xs whitespace-nowrap">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Portal SIMRS</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 rounded-xl hover:bg-slate-100 transition" title="Keluar">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2 text-xs font-bold text-slate-700 hover:text-teal-700 transition whitespace-nowrap">
                            Masuk
                        </a>
                        <a href="{{ route('patient.appointments.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-teal-700 text-white text-xs font-bold rounded-xl hover:bg-teal-800 transition shadow-2xs whitespace-nowrap">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Daftar Online</span>
                        </a>
                    @endauth
                </div>

                {{-- Mobile Menu Button --}}
                <div class="flex items-center gap-2 lg:hidden">
                    <button type="button" @click="searchOpen = true; $nextTick(() => $refs.searchInput.focus())" class="p-2 text-slate-600 hover:text-slate-900 rounded-xl hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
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

        {{-- Mobile Drawer --}}
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-1 max-h-[80vh] overflow-y-auto">
            <a href="{{ route('home') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-slate-800 hover:bg-slate-100 text-xs">Beranda</a>
            
            <div class="px-3.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Tentang Rumah Sakit</div>
            <a href="{{ route('about') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Profil & Visi Misi</a>
            <a href="{{ route('public.history') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Sejarah Rumah Sakit</a>
            <a href="{{ route('facilities.index') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Fasilitas Penunjang</a>
            <a href="{{ route('public.visiting-hours') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Tata Tertib & Jam Besuk</a>
            <a href="{{ route('public.partners') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Rekanan Asuransi & BPJS</a>

            <div class="px-3.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Layanan & Tarif</div>
            <a href="{{ route('public.excellence') }}" class="block px-3.5 py-2 rounded-xl text-rose-600 font-bold hover:bg-rose-50 text-xs">Layanan Unggulan (Pusat Jantung & Stroke)</a>
            <a href="{{ route('public.beds') }}" class="block px-3.5 py-2 rounded-xl text-emerald-700 font-bold hover:bg-emerald-50 text-xs">Info Ketersediaan Kamar / Bed</a>
            <a href="{{ route('public.mcu') }}" class="block px-3.5 py-2 rounded-xl text-teal-700 font-bold hover:bg-teal-50 text-xs">Paket Medical Check Up (MCU)</a>
            <a href="{{ route('public.medicines') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Pelayanan Obat & Informasi Harga Farmasi</a>
            <a href="{{ route('services.index') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Layanan Medis & Biaya</a>
            <a href="{{ route('emergency') }}" class="block px-3.5 py-2 rounded-xl text-rose-600 font-bold bg-rose-50 text-xs">IGD & Ambulans 24 Jam</a>

            <div class="px-3.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Dokter & Jadwal</div>
            <a href="{{ route('doctors.index') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Daftar Dokter Spesialis</a>
            <a href="{{ route('public.schedules') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Jadwal Praktik Mingguan</a>
            <a href="{{ route('clinics.index') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Poliklinik Rawat Jalan</a>

            <div class="px-3.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Informasi & Edukasi</div>
            <a href="{{ route('articles.index') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Artikel & Tips Sehat</a>
            <a href="{{ route('public.agendas') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Agenda & Kegiatan RS</a>
            <a href="{{ route('public.patient-flow') }}" class="block px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs">Alur Pelayanan Pasien</a>
            <a href="{{ url('/display/queues') }}" target="_blank" class="block px-3.5 py-2 rounded-xl text-teal-600 font-bold hover:bg-teal-50 text-xs">Layar TV Antrean Pasien</a>

            <div class="pt-3 border-t border-slate-100">
                <a href="{{ route('contact') }}" class="block px-3.5 py-2.5 rounded-xl font-bold text-slate-800 hover:bg-slate-100 text-xs">Kontak & Lokasi</a>
            </div>

            <div class="pt-4 border-t border-slate-200 flex flex-col gap-2">
                @auth
                    <a href="{{ route('login') }}" class="w-full text-center py-2.5 rounded-xl bg-teal-700 text-white font-bold text-xs">
                        Ke Dashboard Portal
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center py-2.5 rounded-xl border border-slate-300 font-bold text-xs text-slate-800">
                        Masuk Pasien
                    </a>
                    <a href="{{ route('register') }}" class="w-full text-center py-2.5 rounded-xl bg-teal-700 text-white font-bold text-xs">
                        Pendaftaran Pasien Baru
                    </a>
                @endauth
            </div>
        </div>
    </header>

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
                <ul class="list-disc list-inside space-y-1 text-xs">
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

    {{-- Institutional Hospital Footer (Bethesda Inspired & Modern) --}}
    <footer class="bg-slate-950 text-slate-300 pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                {{-- Col 1: Identity & Accreditation --}}
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        @if(\App\Models\Setting::getLogoUrl())
                            <img src="{{ \App\Models\Setting::getLogoUrl() }}" alt="{{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}" class="w-10 h-10 object-contain rounded-xl bg-white p-1 shadow-xs shrink-0">
                        @else
                            <div class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold text-lg shadow-xs shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <span class="text-base font-black text-white tracking-tight block">
                                {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}
                            </span>
                            <span class="text-[10px] text-teal-400 font-semibold block tracking-wider uppercase">Pusat Layanan Medis Terpercaya</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ \App\Models\Setting::get('hospital_description', 'Pusat pelayanan kesehatan komprehensif terpercaya dengan fasilitas medis modern dan tenaga profesional berintegritas tinggi.') }}
                    </p>
                    <div class="text-xs text-slate-400 space-y-1 pt-1">
                        <div class="flex items-center gap-2">
                            <div class="flex items-center gap-0.5 text-amber-400">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span>Terakreditasi Paripurna KARS</span>
                        </div>
                        <div>Izin Operasional: No. 445/781/DINKES/2022</div>
                    </div>
                </div>

                {{-- Col 2: Layanan Medis --}}
                <div>
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-4">Layanan Medis</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('public.excellence') }}" class="hover:text-white transition text-rose-400 font-semibold">Pusat Kardiologi & Cath Lab</a></li>
                        <li><a href="{{ route('public.excellence') }}" class="hover:text-white transition text-blue-400 font-semibold">Stroke Center & Neurotrauma</a></li>
                        <li><a href="{{ route('clinics.index') }}" class="hover:text-white transition">Poliklinik Rawat Jalan</a></li>
                        <li><a href="{{ route('public.beds') }}" class="hover:text-white transition">Rawat Inap & ICU Realtime</a></li>
                        <li><a href="{{ route('public.mcu') }}" class="hover:text-white transition">Paket Medical Check Up</a></li>
                        <li><a href="{{ route('public.medicines') }}" class="hover:text-white transition">Informasi Obat & Farmasi</a></li>
                    </ul>
                </div>

                {{-- Col 3: Akses Cepat Pasien --}}
                <div>
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-4">Akses Pasien</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('public.schedules') }}" class="hover:text-white transition">Jadwal Praktik Dokter</a></li>
                        <li><a href="{{ route('public.patient-flow') }}" class="hover:text-white transition">Alur Pelayanan Pasien</a></li>
                        <li><a href="{{ route('public.visiting-hours') }}" class="hover:text-white transition">Tata Tertib Jam Besuk</a></li>
                        <li><a href="{{ route('public.partners') }}" class="hover:text-white transition">Rekanan Asuransi & BPJS</a></li>
                        <li><a href="{{ route('public.agendas') }}" class="hover:text-white transition">Agenda & Kegiatan RS</a></li>
                        <li><a href="{{ route('emergency') }}" class="hover:text-white transition text-rose-400 font-semibold">Hotline IGD Kedaruratan</a></li>
                    </ul>
                </div>

                {{-- Col 4: Kontak & Lokasi --}}
                <div class="space-y-3">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-4">Kontak & Lokasi</h4>
                    <p class="text-xs text-slate-400">
                        {{ \App\Models\Setting::get('hospital_address', 'Jl. Merdeka Sehat No. 128, Jakarta Pusat') }}
                    </p>
                    <div class="text-xs space-y-1">
                        <div>Call Center: <strong class="text-white font-mono">{{ \App\Models\Setting::get('hospital_phone', '(021) 555-0199') }}</strong></div>
                        <div>WhatsApp: <strong class="text-white font-mono">{{ \App\Models\Setting::get('hospital_whatsapp', '+6281234567890') }}</strong></div>
                        <div>Email: <strong class="text-white font-mono">{{ \App\Models\Setting::get('hospital_email', 'info@neoshospital.com') }}</strong></div>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('emergency') }}" class="inline-block px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded text-xs font-semibold shadow-xs">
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
                    <a href="{{ route('public.history') }}" class="hover:text-slate-400">Sejarah Rumah Sakit</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bar = document.getElementById('page-progress-bar');
            if (bar) {
                bar.style.opacity = '1';
                bar.style.width = '100%';
                setTimeout(() => {
                    bar.style.opacity = '0';
                    setTimeout(() => { bar.style.width = '0%'; }, 250);
                }, 280);
            }
        });

        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (link && link.href && !link.target && !link.hasAttribute('download') && link.href.startsWith(window.location.origin) && !link.href.includes('#') && link.href !== window.location.href) {
                const bar = document.getElementById('page-progress-bar');
                if (bar) {
                    bar.style.opacity = '1';
                    bar.style.width = '75%';
                }
            }
        });

        // Keep-Alive Ping every 5 minutes to prevent CSRF Token Expiration (Page Expired)
        setInterval(function() {
            fetch('/up', { method: 'GET' }).catch(function(){});
        }, 300000);
    </script>
    @stack('scripts')
</body>
</html>
