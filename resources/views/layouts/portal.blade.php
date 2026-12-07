<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100 text-slate-800 overflow-x-hidden w-full max-w-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Portal Internal dan Pelayanan Medis Rumah Sakit.">
    <meta name="theme-color" content="#0d9488">
    <title>@yield('title', 'Portal') - {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}</title>

    @if(\App\Models\Setting::getFaviconUrl())
        <link rel="icon" type="image/x-icon" href="{{ \App\Models\Setting::getFaviconUrl() }}">
        <link rel="shortcut icon" href="{{ \App\Models\Setting::getFaviconUrl() }}">
    @else
        <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%230d9488'><path d='M19 10.5h-5.5V5c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v5.5H5c-.83 0-1.5.67-1.5 1.5s.67 1.5 1.5 1.5h5.5V19c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5v-5.5H19c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5z'/></svg>">
    @endif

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
<body class="h-full antialiased bg-slate-100 text-slate-900 overflow-x-hidden w-full max-w-full" x-data="{ sidebarOpen: false, commandPaletteOpen: false }" @keydown.window.ctrl.k.prevent="commandPaletteOpen = true" @keydown.window.cmd.k.prevent="commandPaletteOpen = true" @keydown.escape.window="commandPaletteOpen = false">

    {{-- Page Transition Loading Bar --}}
    <div id="page-progress-bar" class="fixed top-0 left-0 h-[2.5px] bg-gradient-to-r from-teal-500 via-emerald-400 to-sky-400 z-[9999] pointer-events-none transition-all duration-300 w-0 opacity-0"></div>

    <div class="min-h-full flex flex-col lg:flex-row">

        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden backdrop-blur-xs" @click="sidebarOpen = false"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-200 transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex flex-col justify-between shrink-0 shadow-lg lg:shadow-none">
            
            <div>
                {{-- Hospital Branding --}}
                <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        @if(\App\Models\Setting::getLogoUrl())
                            <img src="{{ \App\Models\Setting::getLogoUrl() }}" alt="Logo" class="w-8 h-8 object-contain rounded-md bg-white p-0.5">
                        @else
                            <div class="w-8 h-8 rounded-md bg-teal-600 text-white flex items-center justify-center font-bold text-lg">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            </div>
                        @endif
                        <div>
                            <span class="text-sm font-bold text-white tracking-tight block">
                                {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}
                            </span>
                            <span class="text-[10px] text-teal-400 font-medium block">
                                Portal {{ auth()->user()->role }}
                            </span>
                        </div>
                    </a>
                    <button class="lg:hidden p-1 text-slate-400 hover:text-white" @click="sidebarOpen = false">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Quick Command Trigger --}}
                <div class="p-3">
                    <button @click="commandPaletteOpen = true" type="button" class="w-full flex items-center justify-between px-3 py-2 bg-slate-800/80 hover:bg-slate-800 text-slate-400 text-xs rounded-lg border border-slate-700/60 transition">
                        <span class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Menu Cepat...
                        </span>
                        <kbd class="px-1.5 py-0.5 text-[10px] font-mono bg-slate-900 border border-slate-700 rounded text-slate-400">Ctrl K</kbd>
                    </button>
                </div>

                {{-- Navigation Links by Role --}}
                <nav class="px-3 py-2 space-y-1 text-xs font-medium">

                    {{-- 1. PATIENT MENU --}}
                    @if(auth()->user()->isPatient())
                        <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Pasien</div>
                        <a href="{{ route('patient.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.dashboard') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard Pasien
                        </a>
                        <a href="{{ route('patient.appointments.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-emerald-400 bg-emerald-950/40 border border-emerald-800/40 hover:bg-emerald-900/50 font-semibold">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Daftar Poliklinik Baru
                        </a>
                        <a href="{{ route('patient.appointments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.appointments.*') && !request()->routeIs('patient.appointments.create') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Janji Temu Saya
                        </a>
                        <a href="{{ route('patient.inpatient.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.inpatient.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Rawat Inap Saya
                        </a>
                        <a href="{{ route('patient.surgeries.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.surgeries.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                            Jadwal & Riwayat Operasi
                        </a>
                        <a href="{{ route('patient.timeline.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.timeline.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Garis Waktu Perawatan (Timeline)
                        </a>
                        <a href="{{ route('patient.medical-records.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.medical-records.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Riwayat Medis
                        </a>
                        <a href="{{ route('patient.prescriptions.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.prescriptions.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            Resep Obat
                        </a>
                        <a href="{{ route('patient.laboratory.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.laboratory.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            Hasil Laboratorium
                        </a>
                        <a href="{{ route('patient.radiology.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.radiology.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Hasil Radiologi & Imaging
                        </a>
                        <a href="{{ route('patient.invoices.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.invoices.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Tagihan & Pembayaran
                        </a>
                        <a href="{{ route('patient.profile') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('patient.profile') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profil Saya
                        </a>
                    @endif

                    {{-- 2. DOCTOR MENU --}}
                    @if(auth()->user()->isDoctor())
                        <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Dokter Pemeriksa</div>
                        <a href="{{ route('doctor.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('doctor.dashboard') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Dashboard Praktek
                        </a>
                        <a href="{{ route('doctor.appointments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('doctor.appointments.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Daftar Pasien & Antrean
                        </a>
                        <a href="{{ route('doctor.inpatient.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('doctor.inpatient.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Pasien Rawat Inap & Visite
                        </a>
                        <a href="{{ route('doctor.surgeries.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('doctor.surgeries.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                            Jadwal & Laporan Operasi
                        </a>
                        <a href="{{ route('doctor.medical-records.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('doctor.medical-records.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Rekam Medis Pasien
                        </a>
                        <a href="{{ route('doctor.prescriptions.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('doctor.prescriptions.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            Resep Obat (e-Prescription)
                        </a>
                    @endif

                    {{-- 3. STAFF DESK MENU --}}
                    @if(auth()->user()->isRegistration() || auth()->user()->isAdmin())
                        <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Loket Pendaftaran</div>
                        <a href="{{ route('staff.registration.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('staff.registration.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            Loket Antrean & Check-in
                        </a>
                    @endif

                    @if(auth()->user()->isPharmacy() || auth()->user()->isAdmin())
                        <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Instalasi Farmasi</div>
                        <a href="{{ route('staff.pharmacy.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('staff.pharmacy.dashboard') || request()->routeIs('staff.pharmacy.show') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            Antrean Penyerahan Obat
                        </a>
                        <a href="{{ route('staff.pharmacy.inventory') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('staff.pharmacy.inventory') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            Stok Obat & Ledger
                        </a>
                    @endif

                    @if(auth()->user()->isLaboratory() || auth()->user()->isAdmin())
                        <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Laboratorium</div>
                        <a href="{{ route('staff.laboratory.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('staff.laboratory.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            Order & Pengujian Lab
                        </a>
                    @endif

                    @if(auth()->user()->isNurse() || auth()->user()->isAdmin())
                        <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Keperawatan & Rawat Inap</div>
                        <a href="{{ route('staff.nurse.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('staff.nurse.dashboard') || request()->routeIs('staff.nurse.index') || request()->routeIs('staff.nurse.admissions.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Admisi Rawat Inap & Bed
                        </a>
                        <a href="{{ route('staff.nurse.surgeries.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('staff.nurse.surgeries.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                            Monitoring Bedah & PACU
                        </a>
                    @endif

                    @if(auth()->user()->isRadiology() || auth()->user()->isAdmin())
                        <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Radiologi & Imaging</div>
                        <a href="{{ route('staff.radiology.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('staff.radiology.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Antrean & Hasil Radiologi
                        </a>
                    @endif

                    @if(auth()->user()->isCashier() || auth()->user()->isAdmin())
                        <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Kasir Pembayaran</div>
                        <a href="{{ route('staff.cashier.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('staff.cashier.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Loket Kasir & Pembayaran
                        </a>
                    @endif

                    {{-- 4. ADMIN MANAGEMENT MENU (Organized & Structured per Specification) --}}
                    @if(auth()->user()->isAdmin())
                        {{-- Group 1: Operasional Pasien --}}
                        <div class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Operasional Pasien</div>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            Ringkasan Operasional
                        </a>
                        <a href="{{ route('admin.patients.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.patients.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Direktori Pasien
                        </a>
                        <a href="{{ route('admin.appointments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.appointments.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Kelola Janji Temu
                        </a>
                        <a href="{{ route('admin.registration.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.registration.*') || request()->routeIs('staff.registration.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            Loket Pendaftaran & Antrean
                        </a>
                        <a href="{{ route('admin.inpatient.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.inpatient.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Manajemen Rawat Inap & Bed
                        </a>

                        {{-- Group 2: Operasional Klinis & Bedah --}}
                        <div class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Operasional Klinis & Bedah</div>
                        <a href="{{ route('admin.surgeries.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.surgeries.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                            Jadwal & Antrean Operasi
                        </a>
                        <a href="{{ route('admin.operating-rooms.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.operating-rooms.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Kamar Operasi (OK)
                        </a>
                        <a href="{{ route('admin.medicines.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.medicines.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            Master Obat & Farmasi
                        </a>
                        <a href="{{ route('admin.pharmacy.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.pharmacy.*') || request()->routeIs('staff.pharmacy.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Antrean Penyerahan Obat
                        </a>

                        {{-- Group 3: Manajemen & Master --}}
                        <div class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Manajemen & Master</div>
                        <a href="{{ route('admin.doctors.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.doctors.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Dokter Spesialis
                        </a>
                        <a href="{{ route('admin.schedules.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.schedules.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Jadwal Dokter
                        </a>
                        <a href="{{ route('admin.clinics.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.clinics.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Poliklinik
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.services.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Layanan & Tarif Medis
                        </a>
                        <a href="{{ route('admin.mcu-packages.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.mcu-packages.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Paket MCU (Check Up)
                        </a>
                        <a href="{{ route('admin.facilities.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.facilities.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Fasilitas Rumah Sakit
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.users.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            Kelola Akun Pengguna
                        </a>
                        <a href="{{ route('admin.billing.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.billing.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Keuangan & Tagihan
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.reports.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            Laporan & Export
                        </a>

                        {{-- Group 4: Sistem, Web & Audit --}}
                        <div class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Sistem & Audit</div>
                        <a href="{{ route('admin.bpjs.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.bpjs.*') ? 'bg-emerald-700 text-white font-semibold' : 'text-emerald-400 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Bridging BPJS & V-Claim
                        </a>
                        <a href="{{ route('admin.web-settings.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.web-settings.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Pengaturan Web & Media
                        </a>
                        <a href="{{ route('admin.agendas.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.agendas.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Agenda & Kegiatan RS
                        </a>
                        <a href="{{ route('admin.partners.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.partners.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Rekanan Asuransi & BPJS
                        </a>
                        <a href="{{ route('admin.articles.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.articles.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            Artikel & Edukasi Medis
                        </a>
                        <a href="{{ route('admin.contact-messages.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.contact-messages.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Pesan Pengunjung
                        </a>
                        <a href="{{ route('admin.audit.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl {{ request()->routeIs('admin.audit.*') || request()->routeIs('superadmin.audit.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/80' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Jejak Audit Seluruh Web
                        </a>
                    @endif

                    {{-- 5. SUPER ADMIN MENU --}}
                    @if(auth()->user()->isSuperAdmin())
                        <div class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-amber-400">Super Administrator</div>
                        <a href="{{ route('superadmin.settings') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('superadmin.settings') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Branding & Pengaturan
                        </a>
                        <a href="{{ route('superadmin.backup.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('superadmin.backup.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Backup & Restore
                        </a>
                        <a href="{{ route('superadmin.audit.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('superadmin.audit.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Audit Logs
                        </a>
                        <a href="{{ route('superadmin.health.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('superadmin.health.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Kesehatan Sistem
                        </a>
                    @endif

                </nav>
            </div>

            {{-- User Account Footer in Sidebar --}}
            <div class="p-3 border-t border-slate-800 bg-slate-950/60">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5 overflow-hidden">
                        <div class="w-8 h-8 rounded-full bg-teal-800 text-teal-200 flex items-center justify-center font-bold text-xs shrink-0">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="truncate">
                            <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] text-slate-400 truncate">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-400 rounded-md hover:bg-slate-800 transition" title="Keluar">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Portal Area --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- Top Header --}}
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-30 shadow-2xs">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-md focus:outline-hidden" aria-label="Buka menu">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">
                        @yield('page_title', 'Portal Pelayanan')
                    </h1>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-teal-700 px-2.5 py-1.5 rounded-md hover:bg-slate-100 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Ke Website Publik
                    </a>

                    <div class="h-4 w-px bg-slate-200 hidden sm:block"></div>

                    <div class="text-xs text-slate-500 font-mono">
                        {{ now()->format('d M Y, H:i') }} WIB
                    </div>
                </div>
            </header>

            {{-- Flash Alert Messages --}}
            @if(session('success'))
                <div class="bg-emerald-50 border-b border-emerald-200 px-6 py-3 text-emerald-800 text-sm flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-50 border-b border-blue-200 px-6 py-3 text-blue-800 text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border-b border-rose-200 px-6 py-3 text-rose-800 text-sm">
                    <div class="font-semibold mb-1">Periksa kembali data Anda:</div>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Main Page Content --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto page-entrance">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Desktop Command Palette Modal (Ctrl + K) --}}
    <div x-show="commandPaletteOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="commandPaletteOpen = false"></div>

        <div class="mx-auto max-w-xl transform rounded-xl bg-white p-2 shadow-2xl transition-all border border-slate-200 relative">
            <div class="flex items-center px-3 border-b border-slate-200 pb-2">
                <svg class="w-5 h-5 text-slate-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" placeholder="Ketik perintah atau navigasi cepat..." class="w-full border-none focus:outline-hidden text-sm text-slate-900 py-1" autofocus>
                <span class="text-[10px] text-slate-400 font-mono">ESC untuk tutup</span>
            </div>
            <div class="py-2 text-xs">
                <div class="px-3 py-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aksi Cepat</div>
                @if(auth()->user()->isPatient())
                    <a href="{{ route('patient.appointments.create') }}" class="flex items-center gap-2 px-3 py-2 rounded-md hover:bg-slate-100 text-slate-700">
                        <span class="text-teal-600 font-semibold">+</span> Buat Janji Temu Poliklinik Baru
                    </a>
                    <a href="{{ route('patient.invoices.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-md hover:bg-slate-100 text-slate-700">
                        Lihat Tagihan & Kwitansi
                    </a>
                @endif
                @if(auth()->user()->isDoctor())
                    <a href="{{ route('doctor.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-md hover:bg-slate-100 text-slate-700">
                        Buka Antrean Pasien Hari Ini
                    </a>
                    <a href="{{ route('doctor.medical-records.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-md hover:bg-slate-100 text-slate-700">
                        Cari Riwayat Rekam Medis
                    </a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.appointments.create') }}" class="flex items-center gap-2 px-3 py-2 rounded-md hover:bg-slate-100 text-slate-700">
                        Daftarkan Janji Temu Baru (On-site)
                    </a>
                    <a href="{{ route('admin.billing.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-md hover:bg-slate-100 text-slate-700">
                        Buka Manajemen Billing & Pembayaran
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-md hover:bg-slate-100 text-slate-700">
                        Buka Laporan Operasional & Export
                    </a>
                @endif
                <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 rounded-md hover:bg-slate-100 text-slate-700 border-t border-slate-100 mt-1">
                    Buka Halaman Depan Website Rumah Sakit
                </a>
            </div>
        </div>
    </div>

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
