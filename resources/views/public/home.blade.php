@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
{{-- Hero Section --}}
<section class="bg-slate-900 text-white relative overflow-hidden border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            {{-- Left: Text & CTA --}}
            <div class="lg:col-span-7 reveal-left">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-teal-950/80 text-teal-300 border border-teal-800/80 mb-6">
                    <span class="w-2 h-2 rounded-full bg-teal-400 animate-pulse"></span>
                    Akreditasi Paripurna KARS Bintang Lima
                </span>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}
                </h1>

                <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed font-normal">
                    {{ \App\Models\Setting::get('hospital_tagline', 'Pelayanan Kesehatan Paripurna, Modern, dan Berkeadaban') }}. Dilengkapi dengan dokter spesialis berpengalaman, teknologi diagnostik modern, dan sistem pendaftaran poliklinik terintegrasi bebas antrean.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('patient.appointments.create') }}" class="px-5 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm rounded-xl shadow-xs transition-colors inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Pendaftaran Poliklinik Online
                    </a>
                    <a href="{{ route('doctors.index') }}" class="px-5 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-sm rounded-xl border border-slate-700 transition-colors">
                        Jadwal Dokter Spesialis
                    </a>
                    <a href="{{ route('emergency') }}" class="px-4 py-3 text-rose-400 hover:text-rose-300 text-sm font-semibold inline-flex items-center gap-1.5 transition-colors">
                        <svg class="w-4 h-4 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        IGD 24 Jam: {{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}
                    </a>
                </div>

                {{-- Stats Strip --}}
                <div class="mt-10 pt-8 border-t border-slate-800/80 grid grid-cols-3 gap-6 text-left">
                    <div>
                        <div class="text-2xl font-extrabold text-white font-mono">24/7</div>
                        <div class="text-xs text-slate-400 mt-0.5">IGD & Ambulans Siaga</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-teal-400 font-mono">6+</div>
                        <div class="text-xs text-slate-400 mt-0.5">Poli Spesialisasi Medis</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-white font-mono">100%</div>
                        <div class="text-xs text-slate-400 mt-0.5">Rekam Medis Terstandar</div>
                    </div>
                </div>
            </div>

            {{-- Right: Authentic Hospital Image --}}
            <div class="lg:col-span-5 relative reveal-right">
                <div class="relative rounded-3xl overflow-hidden border border-slate-700 shadow-2xl bg-slate-800 group">
                    <img src="{{ asset('images/hospital-exterior.jpg') }}" alt="Gedung NEOS HOSPITAL" class="w-full h-80 sm:h-96 object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 p-4 rounded-2xl bg-slate-900/80 backdrop-blur-md border border-slate-700/60 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-white block">Gedung Pusat Pelayanan Medis</span>
                            <span class="text-[11px] text-teal-400 block font-medium">NEOS HOSPITAL • Jakarta</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30">
                            Fasilitas Modern
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Quick Services Bar --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <a href="{{ route('clinics.index') }}" class="interactive-card bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:border-teal-500 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-teal-700">6 Poliklinik Spesialis</div>
                    <div class="text-xs text-slate-500">Penyakit Dalam, Anak, Jantung, Bedah</div>
                </div>
            </div>
        </a>

        <a href="{{ route('emergency') }}" class="interactive-card bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:border-rose-500 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-rose-700">Instalasi Gawat Darurat</div>
                    <div class="text-xs text-slate-500">Dokter siaga & ambulans 24 Jam</div>
                </div>
            </div>
        </a>

        <a href="{{ route('services.index') }}" class="interactive-card bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:border-teal-500 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-teal-700">Laboratorium 24 Jam</div>
                    <div class="text-xs text-slate-500">Hasil akurat & terverifikasi</div>
                </div>
            </div>
        </a>

        <a href="{{ route('document.verify', 'verify') }}" class="interactive-card bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:border-teal-500 transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-teal-700">Verifikasi Dokumen Medis</div>
                    <div class="text-xs text-slate-500">Cek keaslian surat & kwitansi</div>
                </div>
            </div>
        </a>
    </div>
</section>

{{-- Poliklinik Spesialis --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
            <h2 class="text-xs font-bold text-teal-800 uppercase tracking-wider">Poliklinik Rawat Jalan</h2>
            <p class="text-2xl font-bold text-slate-900 tracking-tight mt-1">Layanan Medis Terpadu</p>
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

{{-- Dokter Spesialis dengan Foto Asli --}}
<section class="bg-white border-y border-slate-200 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <h2 class="text-xs font-bold text-teal-800 uppercase tracking-wider">Tenaga Medis Spesialis</h2>
                <p class="text-2xl font-bold text-slate-900 tracking-tight mt-1">Dokter Spesialis Kami</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 transition-colors">
                Cari Dokter & Jadwal Praktik &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($doctors as $index => $doc)
            @php
                $doctorImgMap = [
                    1 => 'doctor-1.jpg',
                    2 => 'doctor-2.jpg',
                    3 => 'doctor-3.jpg',
                    4 => 'doctor-4.jpg',
                    5 => 'doctor-5.jpg',
                ];
                $docImg = $doctorImgMap[$doc->id] ?? ('doctor-' . (($index % 5) + 1) . '.jpg');
            @endphp
            <div class="interactive-card bg-slate-50 rounded-2xl border border-slate-200 p-5 flex flex-col justify-between">
                <div>
                    {{-- Doctor Photo --}}
                    <div class="w-full h-48 rounded-xl overflow-hidden bg-slate-200 mb-4 border border-slate-200 relative group">
                        <img src="{{ asset('images/' . $docImg) }}" alt="{{ $doc->full_name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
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

{{-- Artikel Kesehatan Edukasi dengan Foto --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
            <h2 class="text-xs font-bold text-teal-800 uppercase tracking-wider">Edukasi Medis</h2>
            <p class="text-2xl font-bold text-slate-900 tracking-tight mt-1">Artikel & Informasi Kesehatan</p>
        </div>
        <a href="{{ route('articles.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 transition-colors">
            Lihat Semua Artikel &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($articles as $idx => $art)
        @php
            $artImgMap = [
                0 => 'article-1.jpg',
                1 => 'article-2.jpg',
                2 => 'article-3.jpg',
            ];
            $artImg = $artImgMap[$idx % 3];
        @endphp
        <article class="interactive-card bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between shadow-2xs">
            <div>
                <div class="h-44 w-full overflow-hidden bg-slate-100 relative group">
                    <img src="{{ asset('images/' . $artImg) }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <span class="absolute top-3 left-3 text-[10px] font-bold text-teal-900 bg-teal-50/90 backdrop-blur-xs px-2.5 py-1 rounded-full border border-teal-200 uppercase tracking-wider">
                        {{ $art->category->name ?? 'Kesehatan' }}
                    </span>
                </div>
                <div class="p-5">
                    <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug hover:text-teal-700 transition-colors">
                        <a href="{{ route('articles.show', $art->slug) }}">{{ $art->title }}</a>
                    </h3>
                    <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                        {{ $art->excerpt }}
                    </p>
                </div>
            </div>
            <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                <span>{{ $art->published_at ? $art->published_at->format('d M Y') : '-' }}</span>
                <a href="{{ route('articles.show', $art->slug) }}" class="text-teal-700 font-semibold hover:underline">
                    Baca Selengkapnya &rarr;
                </a>
            </div>
        </article>
        @endforeach
    </div>
</section>
@endsection
