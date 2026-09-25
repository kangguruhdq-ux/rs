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
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18">
                {{-- Brand Identity --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 focus:outline-hidden focus:ring-2 focus:ring-teal-600 rounded-md">
                        @if(\App\Models\Setting::getLogoUrl())
                            <img src="{{ \App\Models\Setting::getLogoUrl() }}" alt="{{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}" class="w-10 h-10 object-contain rounded-lg">
                        @else
                            <div class="w-10 h-10 rounded-lg bg-teal-700 text-white flex items-center justify-center font-bold text-xl shadow-xs">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <span class="text-lg font-bold text-slate-900 tracking-tight block leading-tight">
                                {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}
                            </span>
                            <span class="text-[11px] text-teal-800 font-medium block">Pusat Layanan Medis Modern</span>
                        </div>
                    </a>
                </div>

                {{-- Desktop Navigation Links --}}
                <nav class="hidden lg:flex items-center gap-1 font-medium text-sm text-slate-700">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-md hover:bg-slate-100 {{ request()->routeIs('home') ? 'text-teal-700 font-semibold' : '' }}">Beranda</a>
                    <a href="{{ route('about') }}" class="px-3 py-2 rounded-md hover:bg-slate-100 {{ request()->routeIs('about') ? 'text-teal-700 font-semibold' : '' }}">Tentang Kami</a>
                    <a href="{{ route('clinics.index') }}" class="px-3 py-2 rounded-md hover:bg-slate-100 {{ request()->routeIs('clinics.*') ? 'text-teal-700 font-semibold' : '' }}">Poliklinik</a>
                    <a href="{{ route('doctors.index') }}" class="px-3 py-2 rounded-md hover:bg-slate-100 {{ request()->routeIs('doctors.*') ? 'text-teal-700 font-semibold' : '' }}">Dokter & Jadwal</a>
                    <a href="{{ route('services.index') }}" class="px-3 py-2 rounded-md hover:bg-slate-100 {{ request()->routeIs('services.*') ? 'text-teal-700 font-semibold' : '' }}">Layanan</a>
                    <a href="{{ route('facilities.index') }}" class="px-3 py-2 rounded-md hover:bg-slate-100 {{ request()->routeIs('facilities.*') ? 'text-teal-700 font-semibold' : '' }}">Fasilitas</a>
                    <a href="{{ route('articles.index') }}" class="px-3 py-2 rounded-md hover:bg-slate-100 {{ request()->routeIs('articles.*') ? 'text-teal-700 font-semibold' : '' }}">Artikel Sehat</a>
                    <a href="{{ url('/display/queues') }}" target="_blank" class="px-3 py-2 rounded-md hover:bg-slate-100 text-teal-700 font-semibold inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Antrean TV
                    </a>
                    <a href="{{ route('contact') }}" class="px-3 py-2 rounded-md hover:bg-slate-100 {{ request()->routeIs('contact') ? 'text-teal-700 font-semibold' : '' }}">Kontak</a>
                </nav>

                {{-- Action / Auth CTA --}}
                <div class="hidden sm:flex items-center gap-3">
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
                        <a href="{{ $roleRoute }}" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-700 text-white text-sm font-semibold rounded-lg hover:bg-teal-800 transition shadow-xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Portal ({{ auth()->user()->name }})
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-slate-100" title="Keluar">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-teal-700 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-teal-700 text-white text-sm font-semibold rounded-lg hover:bg-teal-800 transition shadow-xs">
                            Daftar Pasien
                        </a>
                    @endauth
                </div>

                {{-- Mobile Menu Button --}}
                <div class="flex items-center sm:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="p-2 text-slate-600 hover:text-slate-900 rounded-md focus:outline-hidden" aria-label="Menu navigasi">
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
        <div x-show="mobileMenuOpen" x-cloak class="sm:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-100">Beranda</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-100">Tentang Kami</a>
            <a href="{{ route('clinics.index') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-100">Poliklinik</a>
            <a href="{{ route('doctors.index') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-100">Dokter & Jadwal</a>
            <a href="{{ route('services.index') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-100">Layanan Medis</a>
            <a href="{{ route('facilities.index') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-100">Fasilitas</a>
            <a href="{{ route('articles.index') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-100">Artikel Sehat</a>
            <a href="{{ route('emergency') }}" class="block px-3 py-2 rounded-md font-semibold text-rose-600 bg-rose-50">Kedaruratan / IGD 24 Jam</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md font-medium text-slate-800 hover:bg-slate-100">Kontak</a>

            <div class="pt-4 border-t border-slate-200 flex flex-col gap-2">
                @auth
                    <a href="{{ $roleRoute ?? route('patient.dashboard') }}" class="w-full text-center px-4 py-2.5 bg-teal-700 text-white font-semibold rounded-lg">Masuk Portal</a>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center px-4 py-2 text-slate-700 font-semibold border border-slate-300 rounded-lg">Masuk</a>
                    <a href="{{ route('register') }}" class="w-full text-center px-4 py-2 bg-teal-700 text-white font-semibold rounded-lg">Daftar Pasien Baru</a>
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
