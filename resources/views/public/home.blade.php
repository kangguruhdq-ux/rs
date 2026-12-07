@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
@php
    $heroSlides = \App\Models\Setting::getHeroSlides();
@endphp

{{-- Hero Section with Full-Bleed Hospital Carousel / Slider --}}
<section class="relative min-h-[620px] lg:min-h-[680px] bg-slate-950 text-white overflow-hidden border-b border-slate-800 flex flex-col justify-between"
         x-data="{
             activeSlide: 0,
             totalSlides: {{ count($heroSlides) }},
             timer: null,
             startAutoPlay() {
                 this.stopAutoPlay();
                 this.timer = setInterval(() => {
                     this.next();
                 }, 6500);
             },
             stopAutoPlay() {
                 if (this.timer) clearInterval(this.timer);
             },
             next() {
                 this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
             },
             prev() {
                 this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
             },
             goTo(index) {
                 this.activeSlide = index;
             }
         }"
         x-init="startAutoPlay()"
         @mouseenter="stopAutoPlay()"
         @mouseleave="startAutoPlay()">

    {{-- Full-Bleed Background Images (Covering entire hero background) --}}
    @foreach($heroSlides as $idx => $slide)
        <div class="absolute inset-0 bg-cover bg-center transition-all duration-1000 ease-in-out"
             :class="activeSlide === {{ $idx }} ? 'opacity-100 scale-100 z-0' : 'opacity-0 scale-105 pointer-events-none -z-10'"
             style="background-image: url('{{ $slide['image'] }}');">
        </div>
    @endforeach

    {{-- Multi-layered Dark Medical Gradient Overlay for Contrast & Prestige --}}
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/85 to-slate-950/45 z-10 pointer-events-none"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-slate-950/60 z-10 pointer-events-none"></div>

    {{-- Hero Content Grid --}}
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-20 sm:pt-14 sm:pb-24 relative z-20 my-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            {{-- Left Column: Hospital Identity, Dynamic Captions & CTAs --}}
            <div class="lg:col-span-7 space-y-6">
                
                {{-- Accreditation & Slide Badges --}}
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-teal-950/90 text-teal-300 border border-teal-700/70 shadow-sm backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-teal-400 animate-pulse"></span>
                        Akreditasi Paripurna KARS Bintang Lima
                    </span>
                    
                    {{-- Dynamic Active Slide Tag --}}
                    @foreach($heroSlides as $idx => $slide)
                        <span x-show="activeSlide === {{ $idx }}" x-cloak
                              class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/10 text-white border border-white/20 backdrop-blur-md transition-all">
                            {{ $slide['tag'] }}
                        </span>
                    @endforeach
                </div>

                {{-- Hospital Name --}}
                <div>
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                        {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}
                    </h1>
                    
                    {{-- Dynamic Slide Tagline & Description (In-flow layout to prevent overlapping with buttons) --}}
                    <div class="mt-4">
                        @foreach($heroSlides as $idx => $slide)
                            <div x-show="activeSlide === {{ $idx }}" x-cloak
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="space-y-1.5">
                                <h2 class="text-base sm:text-xl font-bold text-teal-300">
                                    {{ $slide['title'] }}
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl font-normal">
                                    {{ $slide['description'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('patient.appointments.create') }}" class="px-5 py-3.5 bg-teal-600 hover:bg-teal-500 text-white font-bold text-xs sm:text-sm rounded-xl shadow-lg shadow-teal-900/40 transition-all hover:scale-[1.02] active:scale-[0.98] inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Pendaftaran Pasien Online
                    </a>
                    
                    <a href="{{ route('doctors.schedules') }}" class="px-5 py-3.5 bg-slate-900/80 hover:bg-slate-800 text-slate-100 font-bold text-xs sm:text-sm rounded-xl border border-slate-700/80 backdrop-blur-md transition-all hover:scale-[1.02] active:scale-[0.98] inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Jadwal Dokter Spesialis
                    </a>

                    <a href="tel:{{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}" class="px-4 py-3.5 bg-rose-600/90 hover:bg-rose-600 text-white font-bold text-xs sm:text-sm rounded-xl border border-rose-500/50 backdrop-blur-md transition-all inline-flex items-center gap-2 shadow-lg shadow-rose-950/40">
                        <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                        IGD 24 Jam: {{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}
                    </a>
                </div>

                {{-- Interactive Slide Indicators & Controls (Cleanly positioned inside hero) --}}
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach($heroSlides as $idx => $slide)
                            <button type="button" @click="goTo({{ $idx }})"
                                    class="px-2.5 py-1 rounded-lg text-[11px] font-semibold transition-all flex items-center gap-1.5"
                                    :class="activeSlide === {{ $idx }} ? 'bg-teal-500/25 text-teal-300 border border-teal-500/50 shadow-xs' : 'bg-slate-900/70 text-slate-400 hover:text-slate-200 border border-slate-800'">
                                <span class="w-1.5 h-1.5 rounded-full" :class="activeSlide === {{ $idx }} ? 'bg-teal-400' : 'bg-slate-600'"></span>
                                <span>{{ $slide['tag'] }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" @click="prev()" aria-label="Slide Sebelumnya"
                                class="w-7 h-7 rounded-lg bg-slate-900/80 hover:bg-teal-600 text-slate-300 hover:text-white border border-slate-700/80 flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <span class="text-[11px] font-mono text-slate-400 px-1">
                            <span x-text="activeSlide + 1"></span>/<span x-text="totalSlides"></span>
                        </span>
                        <button type="button" @click="next()" aria-label="Slide Selanjutnya"
                                class="w-7 h-7 rounded-lg bg-slate-900/80 hover:bg-teal-600 text-slate-300 hover:text-white border border-slate-700/80 flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Realtime Hospital Metrics Strip --}}
                <div class="pt-4 border-t border-slate-800/80 grid grid-cols-2 sm:grid-cols-4 gap-4 text-left">
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800/80 backdrop-blur-sm">
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">24/7</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">IGD & Ambulans Siaga</div>
                    </div>
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800/80 backdrop-blur-sm">
                        <div class="text-xl sm:text-2xl font-black text-teal-400 font-mono">{{ $clinics->count() }}+ Poli</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">Spesialisasi Medis</div>
                    </div>
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800/80 backdrop-blur-sm">
                        <div class="text-xl sm:text-2xl font-black text-emerald-400 font-mono">{{ $bedSummary['available'] ?? 0 }} Bed</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">Kamar Rawat Kosong</div>
                    </div>
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800/80 backdrop-blur-sm">
                        <div class="text-xl sm:text-2xl font-black text-sky-400 font-mono">100%</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">RME Terintegrasi</div>
                    </div>
                </div>

            </div>

            {{-- Right Column: Floating Hospital Service Status Card & Quick Controls --}}
            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl p-6 sm:p-7 bg-slate-900/85 backdrop-blur-xl border border-slate-700/80 shadow-2xl space-y-5">
                    
                    {{-- Card Header: Live Operational Status --}}
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-teal-600/30 border border-teal-500/40 text-teal-300 flex items-center justify-center font-bold">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs font-black text-white uppercase tracking-wider block">Status Layanan RS</span>
                                <span class="text-[11px] text-emerald-400 font-medium flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                                    Pelayanan Siaga Aktif Hari Ini
                                </span>
                            </div>
                        </div>

                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-800 text-slate-300 border border-slate-700 font-mono">
                            {{ date('d M Y') }}
                        </span>
                    </div>

                    {{-- Status Items --}}
                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950/60 border border-slate-800/80">
                            <div class="flex items-center gap-2.5">
                                <div class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></div>
                                <span class="font-semibold text-slate-200">IGD & Ambulans 24 Jam</span>
                            </div>
                            <span class="font-bold text-rose-400 bg-rose-950/60 px-2 py-0.5 rounded text-[10px] border border-rose-800/40">SIAGA PENUH</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950/60 border border-slate-800/80">
                            <div class="flex items-center gap-2.5">
                                <div class="w-2 h-2 rounded-full bg-teal-400"></div>
                                <span class="font-semibold text-slate-200">Poliklinik Rawat Jalan</span>
                            </div>
                            <span class="font-bold text-teal-300 font-mono text-[11px]">08:00 - 20:00 WIB</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950/60 border border-slate-800/80">
                            <div class="flex items-center gap-2.5">
                                <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                                <span class="font-semibold text-slate-200">Farmasi & Laboratorium</span>
                            </div>
                            <span class="font-bold text-emerald-400 bg-emerald-950/60 px-2 py-0.5 rounded text-[10px] border border-emerald-800/40">24 JAM</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950/60 border border-slate-800/80">
                            <div class="flex items-center gap-2.5">
                                <div class="w-2 h-2 rounded-full bg-blue-400"></div>
                                <span class="font-semibold text-slate-200">Kamar Bedah & ICCU</span>
                            </div>
                            <span class="font-bold text-blue-300 text-[10px]">Cath Lab Siaga</span>
                        </div>
                    </div>

                    {{-- Quick Action Links in Card --}}
                    <div class="pt-2 border-t border-slate-800/80 flex items-center justify-between text-xs">
                        <a href="{{ route('public.visiting-hours') }}" class="text-teal-400 hover:text-teal-300 font-semibold transition flex items-center gap-1">
                            <span>Jam Besuk Pasien</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('public.patient-flow') }}" class="text-slate-400 hover:text-slate-200 transition flex items-center gap-1">
                            <span>Alur Pelayanan</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- Floating Prev / Next Arrow Chevrons on Screen Edges --}}
    <button type="button" @click="prev()" aria-label="Slide Sebelumnya"
            class="hidden md:flex absolute left-4 top-1/2 -translate-y-1/2 z-30 w-11 h-11 rounded-full bg-slate-950/70 hover:bg-teal-600 text-slate-200 hover:text-white border border-slate-700/80 backdrop-blur-md items-center justify-center transition-all hover:scale-105 shadow-xl">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>
    <button type="button" @click="next()" aria-label="Slide Selanjutnya"
            class="hidden md:flex absolute right-4 top-1/2 -translate-y-1/2 z-30 w-11 h-11 rounded-full bg-slate-950/70 hover:bg-teal-600 text-slate-200 hover:text-white border border-slate-700/80 backdrop-blur-md items-center justify-center transition-all hover:scale-105 shadow-xl">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

</section>

{{-- Quick Action Cards (Bethesda-style Elevated Action Grid) --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 sm:-mt-14 relative z-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card 1: Pendaftaran Online --}}
        <a href="{{ route('patient.appointments.create') }}" class="interactive-card bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:border-teal-500 hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-700 border border-teal-100 flex items-center justify-center shrink-0 group-hover:bg-teal-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-teal-700 transition-colors">Pendaftaran Rawat Jalan</div>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Ambil tiket dan nomor antrean poliklinik secara daring tanpa perlu antre fisik.</p>
                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-teal-700 mt-2">Daftar Sekarang &rarr;</span>
                </div>
            </div>
        </a>

        {{-- Card 2: Jadwal Dokter --}}
        <a href="{{ route('doctors.schedules') }}" class="interactive-card bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:border-teal-500 hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-700 border border-sky-100 flex items-center justify-center shrink-0 group-hover:bg-sky-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-sky-700 transition-colors">Jadwal Praktik Dokter</div>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Informasi jam praktik dokter spesialis dan ketersediaan kuota konsultasi.</p>
                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-sky-700 mt-2">Cek Jadwal &rarr;</span>
                </div>
            </div>
        </a>

        {{-- Card 3: Tempat Tidur Realtime --}}
        <a href="{{ route('bed-availability') }}" class="interactive-card bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:border-emerald-500 hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-100 flex items-center justify-center shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">Ketersediaan Kamar</div>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Update realtime sisa bed kosong: VVIP, VIP, Kelas I, II, III BPJS & ICU.</p>
                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 mt-2">Lihat Info Bed &rarr;</span>
                </div>
            </div>
        </a>

        {{-- Card 4: Paket MCU & Laboratorium --}}
        <a href="{{ route('mcu.index') }}" class="interactive-card bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:border-indigo-500 hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-100 flex items-center justify-center shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-indigo-700 transition-colors">Paket Medical Check Up</div>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Skrining kesehatan terstandar: Jantung, Pra-Nikah, Eksekutif & Karyawan.</p>
                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-indigo-700 mt-2">Pilih Paket MCU &rarr;</span>
                </div>
            </div>
        </a>
    </div>
</section>

{{-- Emergency Banner Siaga 24 Jam --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-gradient-to-r from-rose-900 via-rose-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 border border-rose-700/50">
        <div class="flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-rose-600/40 border border-rose-400/40 flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-white animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-500/30 text-rose-200 border border-rose-400/30">
                    Instalasi Gawat Darurat & Ambulans 24 Jam
                </span>
                <h3 class="text-xl sm:text-2xl font-extrabold mt-1 text-white">Layanan Kedaruratan Medis Terpadu</h3>
                <p class="text-xs sm:text-sm text-rose-200 mt-0.5 leading-relaxed">Dokter spesialis emergensi, perawat tersertifikasi BTCLS/ACLS, dan armada ambulans siaga 24 jam.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="tel:{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('emergency_phone', '(021) 555-0119')) }}" class="px-5 py-3 rounded-xl bg-white text-rose-800 font-bold text-sm shadow-md hover:bg-rose-50 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>Call Center: {{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}</span>
            </a>
            <a href="{{ route('emergency') }}" class="px-4 py-3 rounded-xl bg-rose-700/80 hover:bg-rose-700 text-white font-semibold text-sm border border-rose-500/40 transition">
                Panduan Triase & IGD &rarr;
            </a>
        </div>
    </div>
</section>

{{-- Layanan Unggulan (Center of Excellence - Bethesda Style) --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center max-w-3xl mx-auto mb-12">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-teal-50 text-teal-800 border border-teal-200">
            Center of Excellence
        </span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
            Layanan Medis Unggulan & Pusat Rujukan
        </h2>
        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
            Dikelola oleh tim dokter subspesialis terintegrasi dengan dukungan fasilitas teknologi canggih berstandar internasional untuk perawatan yang akurat, aman, dan berkesinambungan.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Excellence 1: Cardiovascular Center --}}
        <div class="interactive-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between shadow-2xs hover:border-teal-500 hover:shadow-md transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center font-bold mb-4">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <div class="text-[11px] font-bold text-rose-700 uppercase tracking-wider mb-1">Cath Lab 24 Jam</div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Pusat Jantung & Pembuluh Darah</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Layanan kateterisasi jantung (PCI/Stenting) siaga 24 jam dengan tim intervensi kardiologi terpadu dan ruang ICU Jantung khusus.
                </p>
            </div>
            <div class="pt-4 border-t border-slate-100 mt-4">
                <a href="{{ route('center-of-excellence') }}" class="text-xs font-bold text-teal-700 hover:text-teal-800 inline-flex items-center gap-1">
                    Pelajari Layanan &rarr;
                </a>
            </div>
        </div>

        {{-- Excellence 2: Stroke Center --}}
        <div class="interactive-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between shadow-2xs hover:border-teal-500 hover:shadow-md transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 border border-purple-100 flex items-center justify-center font-bold mb-4">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <div class="text-[11px] font-bold text-purple-700 uppercase tracking-wider mb-1">Code Stroke Terpadu</div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Comprehensive Stroke Center</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Protokol penanganan stroke hiperakut dalam rentang golden period (&lt; 4.5 jam) dilengkapi fasilitas Trombolisis IV dan Neuro-ICU.
                </p>
            </div>
            <div class="pt-4 border-t border-slate-100 mt-4">
                <a href="{{ route('center-of-excellence') }}" class="text-xs font-bold text-teal-700 hover:text-teal-800 inline-flex items-center gap-1">
                    Pelajari Layanan &rarr;
                </a>
            </div>
        </div>

        {{-- Excellence 3: Orthopedic & Trauma --}}
        <div class="interactive-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between shadow-2xs hover:border-teal-500 hover:shadow-md transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center font-bold mb-4">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/>
                    </svg>
                </div>
                <div class="text-[11px] font-bold text-amber-700 uppercase tracking-wider mb-1">Trauma & Rekonstruksi</div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Pusat Bedah Tulang & Sendi</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Operasi penggantian sendi panggul dan lutut (Arthroplasty), artroskopi minimal invasif, serta pemulihan cedera fisik olahraga.
                </p>
            </div>
            <div class="pt-4 border-t border-slate-100 mt-4">
                <a href="{{ route('center-of-excellence') }}" class="text-xs font-bold text-teal-700 hover:text-teal-800 inline-flex items-center gap-1">
                    Pelajari Layanan &rarr;
                </a>
            </div>
        </div>

        {{-- Excellence 4: Mother & Child --}}
        <div class="interactive-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between shadow-2xs hover:border-teal-500 hover:shadow-md transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 border border-teal-100 flex items-center justify-center font-bold mb-4">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="text-[11px] font-bold text-teal-700 uppercase tracking-wider mb-1">Maternal & Pediatrik</div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Pusat Kesehatan Ibu & Anak</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Kamar persalinan nyaman dengan tim dokter spesialis obgyn, dokter anak, dan fasilitas ruang intensif bayi baru lahir (NICU/PICU).
                </p>
            </div>
            <div class="pt-4 border-t border-slate-100 mt-4">
                <a href="{{ route('center-of-excellence') }}" class="text-xs font-bold text-teal-700 hover:text-teal-800 inline-flex items-center gap-1">
                    Pelajari Layanan &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Real-time Bed Dashboard & Patient Journey --}}
<section class="bg-slate-50 border-y border-slate-200 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            {{-- Left: Bed Monitoring Widget --}}
            <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <h3 class="text-sm font-bold text-slate-900">Ketersediaan Tempat Tidur Real-time</h3>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">Diverifikasi dan diperbarui secara berkala dari Sistem SIMRS</p>
                    </div>
                    <a href="{{ route('bed-availability') }}" class="text-xs font-bold text-teal-700 hover:text-teal-800 transition">
                        Detail &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                        <div class="text-xl font-black text-slate-900 font-mono">{{ $bedSummary['vip'] ?? 0 }}</div>
                        <div class="text-[11px] text-slate-500 font-medium mt-0.5">Kamar VIP</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                        <div class="text-xl font-black text-slate-900 font-mono">{{ $bedSummary['standard'] ?? 0 }}</div>
                        <div class="text-[11px] text-slate-500 font-medium mt-0.5">Kelas 1 & 2</div>
                    </div>
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200/80 text-center">
                        <div class="text-xl font-black text-emerald-800 font-mono">{{ $bedSummary['bpjs'] ?? 0 }}</div>
                        <div class="text-[11px] text-emerald-700 font-medium mt-0.5">Kelas 3 BPJS</div>
                    </div>
                    <div class="p-3 rounded-xl bg-rose-50 border border-rose-200/80 text-center">
                        <div class="text-xl font-black text-rose-800 font-mono">{{ $bedSummary['icu'] ?? 0 }}</div>
                        <div class="text-[11px] text-rose-700 font-medium mt-0.5">ICU / ICCU</div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-600 bg-slate-50 p-3 rounded-xl border border-slate-200">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Total Tersedia: <strong class="text-slate-900">{{ $bedSummary['available'] ?? 0 }}</strong> dari {{ $bedSummary['total'] ?? 0 }} Tempat Tidur</span>
                    </div>
                    <a href="{{ route('visiting-hours') }}" class="text-xs font-semibold text-teal-700 hover:underline">
                        Tata Tertib Besuk
                    </a>
                </div>
            </div>

            {{-- Right: Patient Flow Guide --}}
            <div class="lg:col-span-6">
                <span class="text-xs font-bold text-teal-800 uppercase tracking-wider block">Transparansi Pelayanan</span>
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Alur Pelayanan Pasien Cepat & Jelas</h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                    Kami mendesain pengalaman berobat yang ringkas dan nyaman bagi seluruh pasien umum, asuransi swasta, maupun peserta BPJS Kesehatan JKN-KIS.
                </p>

                <div class="mt-6 space-y-3">
                    <div class="flex items-start gap-3.5 p-3 rounded-xl bg-white border border-slate-200 shadow-2xs">
                        <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-800 font-bold text-xs flex items-center justify-center shrink-0">1</span>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Pendaftaran & Konfirmasi Rujukan</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">Daftar online via web atau konfirmasi berkas rujukan faskes tingkat 1 di loket admisi.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5 p-3 rounded-xl bg-white border border-slate-200 shadow-2xs">
                        <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-800 font-bold text-xs flex items-center justify-center shrink-0">2</span>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Pemeriksaan Dokter Spesialis Terpadu</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">Konsultasi medis komprehensif didukung rekam medis elektronik terintegrasi.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5 p-3 rounded-xl bg-white border border-slate-200 shadow-2xs">
                        <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-800 font-bold text-xs flex items-center justify-center shrink-0">3</span>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Pelayanan Resep Farmasi & PIO Terbimbing</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">Pengambilan obat cepat dengan edukasi dosis oleh apoteker berlisensi.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-4">
                    <a href="{{ route('patient-flow') }}" class="text-xs font-bold text-teal-700 hover:text-teal-800 transition flex items-center gap-1">
                        Panduan Lengkap Alur Rawat Jalan & Inap &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Poliklinik Rawat Jalan Spesialis --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
            <span class="text-xs font-bold text-teal-800 uppercase tracking-wider">Poliklinik Rawat Jalan</span>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Layanan Medis Terpadu</h2>
        </div>
        <a href="{{ route('clinics.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 transition-colors">
            Lihat Seluruh Poliklinik &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($clinics as $clinic)
        <div class="interactive-card bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between shadow-2xs">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-mono font-semibold px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg">
                        Kode: {{ $clinic->code }}
                    </span>
                    <span class="text-xs text-slate-500 font-medium">
                        {{ $clinic->doctors_count }} Dokter Spesialis
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">{{ $clinic->name }}</h3>
                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed mb-4">
                    {{ $clinic->description }}
                </p>
                <div class="text-[11px] text-slate-500 flex items-center gap-1.5 mb-4">
                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    <span>{{ $clinic->location ?? 'Gedung Rawat Jalan' }}</span>
                </div>
            </div>
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">Konsultasi: {{ $clinic->consultation_duration }} mnt</span>
                <a href="{{ route('patient.appointments.create', ['clinic_id' => $clinic->id]) }}" class="px-3.5 py-2 bg-teal-700 hover:bg-teal-800 text-white rounded-xl text-xs font-semibold transition-colors shadow-2xs">
                    Daftar Poli &rarr;
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- Dokter Spesialis --}}
<section class="bg-white border-y border-slate-200 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs font-bold text-teal-800 uppercase tracking-wider">Tenaga Medis Profesional</span>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Dokter Spesialis Unggulan</h2>
            </div>
            <a href="{{ route('doctors.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 transition-colors">
                Cari Semua Dokter & Jadwal &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($doctors as $index => $doc)
            <div class="interactive-card bg-slate-50 rounded-2xl border border-slate-200 p-5 flex flex-col justify-between">
                <div>
                    {{-- Doctor Photo --}}
                    <div class="w-full h-48 rounded-xl overflow-hidden bg-slate-200 mb-4 border border-slate-200 relative group">
                        <img src="{{ $doc->photo_url }}" alt="{{ $doc->full_name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded text-[10px] font-bold font-mono bg-slate-900/80 text-white backdrop-blur-xs">
                            {{ $doc->status === 'ACTIVE' ? 'PRAKTIK AKTIF' : 'CUTI' }}
                        </span>
                    </div>

                    <h3 class="text-sm font-bold text-slate-900 leading-snug mb-1">{{ $doc->full_name }}</h3>
                    <div class="text-xs text-teal-700 font-semibold mb-2">{{ $doc->specialization }}</div>
                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed mb-4">
                        {{ $doc->education ?? 'Alumni Fakultas Kedokteran Terkemuka' }}
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-200">
                    <div class="text-[11px] text-slate-500 mb-2.5">Poli: <strong class="text-slate-700">{{ $doc->clinic->name ?? 'Umum' }}</strong></div>
                    <a href="{{ route('patient.appointments.create', ['doctor_id' => $doc->id]) }}" class="block text-center w-full py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-semibold transition-colors shadow-2xs">
                        Pilih Jadwal &rarr;
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Agenda & Kegiatan Terkini Rumah Sakit (New Bethesda Feature) --}}
@if(isset($agendas) && $agendas->count() > 0)
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
            <span class="text-xs font-bold text-teal-800 uppercase tracking-wider">Kegiatan Komunitas Medis</span>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Agenda & Seminar Rumah Sakit</h2>
        </div>
        <a href="{{ route('agendas.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 transition-colors">
            Lihat Semua Agenda &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($agendas as $agenda)
        <div class="interactive-card bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between shadow-2xs group">
            <div>
                <div class="h-44 w-full overflow-hidden bg-slate-100 relative">
                    <img src="{{ $agenda->image_url }}" alt="{{ $agenda->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <span class="absolute top-3 left-3 text-[10px] font-bold text-teal-900 bg-white/90 backdrop-blur-xs px-2.5 py-1 rounded-full border border-teal-200 shadow-2xs">
                        {{ $agenda->category }}
                    </span>
                    <span class="absolute bottom-3 right-3 text-[10px] font-bold {{ $agenda->is_free ? 'bg-emerald-600 text-white' : 'bg-slate-900 text-white' }} px-2.5 py-1 rounded-full shadow-2xs">
                        {{ $agenda->is_free ? 'GRATIS' : 'Rp ' . number_format($agenda->price, 0, ',', '.') }}
                    </span>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-2 text-xs font-semibold text-teal-700 mb-2">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ $agenda->event_date->format('d M Y') }} • {{ substr($agenda->start_time, 0, 5) }} WIB</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug group-hover:text-teal-700 transition-colors">
                        <a href="{{ route('agendas.show', $agenda->slug) }}">{{ $agenda->title }}</a>
                    </h3>
                    <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                        {{ $agenda->description }}
                    </p>
                    <div class="mt-3 text-[11px] text-slate-500 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        <span>{{ $agenda->location }}</span>
                    </div>
                </div>
            </div>
            <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">{{ $agenda->speaker ? 'Narasumber: ' . $agenda->speaker : 'Terbuka untuk Umum' }}</span>
                <a href="{{ route('agendas.show', $agenda->slug) }}" class="text-xs font-bold text-teal-700 hover:underline">
                    Daftar Acara &rarr;
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- Berita & Artikel Edukasi Kesehatan Populer --}}
<section class="bg-slate-50 border-y border-slate-200 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs font-bold text-teal-800 uppercase tracking-wider">Edukasi & Tips Sehat</span>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Artikel Informasi Medis Terkini</h2>
            </div>
            <a href="{{ route('articles.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 transition-colors">
                Lihat Semua Artikel &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($articles as $idx => $art)
            <article class="interactive-card bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between shadow-2xs group">
                <div>
                    <div class="h-44 w-full overflow-hidden bg-slate-100 relative">
                        <img src="{{ $art->featured_image_url }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-3 left-3 text-[10px] font-bold text-teal-900 bg-white/90 backdrop-blur-xs px-2.5 py-1 rounded-full border border-teal-200 shadow-2xs uppercase tracking-wider">
                            {{ $art->category->name ?? 'Kesehatan' }}
                        </span>
                    </div>
                    <div class="p-5">
                        <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug group-hover:text-teal-700 transition-colors">
                            <a href="{{ route('articles.show', $art->slug) }}">{{ $art->title }}</a>
                        </h3>
                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $art->excerpt }}
                        </p>
                    </div>
                </div>
                <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>{{ $art->published_at ? $art->published_at->format('d M Y') : '-' }}</span>
                    <a href="{{ route('articles.show', $art->slug) }}" class="text-teal-700 font-bold hover:underline">
                        Baca Artikel &rarr;
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Rekanan Asuransi & Jaminan BPJS (Bethesda Style Partner Grid) --}}
@if(isset($partners) && $partners->count() > 0)
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="text-xs font-bold text-teal-800 uppercase tracking-wider block">Kerjasama & Penjaminan</span>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Rekanan Asuransi & Korporasi</h2>
        <p class="text-xs sm:text-sm text-slate-600 mt-2">
            Mendukung kemudahan berobat dengan sistem klaim <strong>Cashless</strong>, Direct Billing, serta rujukan <strong>BPJS Kesehatan JKN-KIS</strong>.
        </p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-4 gap-4">
        @foreach($partners as $partner)
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex flex-col items-center justify-center text-center shadow-2xs hover:border-teal-400 hover:shadow-xs transition group">
            @if($partner->logo_url)
                <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="h-10 w-auto object-contain mb-3 grayscale group-hover:grayscale-0 transition">
            @else
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 font-bold flex items-center justify-center mb-2">
                    {{ substr($partner->name, 0, 2) }}
                </div>
            @endif
            <div class="text-xs font-bold text-slate-900 group-hover:text-teal-700 transition">{{ $partner->name }}</div>
            <span class="text-[10px] font-semibold text-slate-500 mt-1">
                {{ $partner->claim_type === 'CASHLESS' ? 'Klaim Non-Tunai (Cashless)' : 'Klaim Reimbursement' }}
            </span>
        </div>
        @endforeach
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('partners.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-teal-700 hover:text-teal-800 transition">
            Lihat Seluruh Daftar Rekanan & Alur Klaim Asuransi &rarr;
        </a>
    </div>
</section>
@endif

{{-- Feedback, Kritik & Saran Pasien Banner --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="bg-slate-900 rounded-3xl p-8 sm:p-10 text-white relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 border border-slate-800">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-teal-400">Kepuasan Pasien Prioritas Kami</span>
            <h3 class="text-2xl font-extrabold text-white mt-1">Pusat Layanan Informasi, Kritik & Saran</h3>
            <p class="text-xs sm:text-sm text-slate-300 mt-2 max-w-xl leading-relaxed">
                Kami terus berupaya meningkatkan mutu dan kenyamanan pelayanan. Sampaikan aspirasi, saran, maupun pertanyaan Anda secara langsung kepada tim manajemen kami.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('contact') }}" class="px-5 py-3 rounded-xl bg-teal-600 hover:bg-teal-500 text-white font-bold text-sm shadow-md transition">
                Sampaikan Masukan Pasien
            </a>
            <a href="{{ route('medicines.index') }}" class="px-4 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-sm border border-slate-700 transition">
                Katalog Obat & PIO
            </a>
        </div>
    </div>
</section>
@endsection
