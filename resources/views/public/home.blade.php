@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
{{-- Hero Section --}}
<section class="bg-slate-900 text-white relative overflow-hidden border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-teal-950 text-teal-300 border border-teal-800 mb-4">
                <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                Pelayanan Medis Terakreditasi Paripurna
            </span>

            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
                {{ \App\Models\Setting::get('hospital_name', 'SKAGATA HOSPITAL') }}
            </h1>

            <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed font-normal">
                {{ \App\Models\Setting::get('hospital_tagline', 'Pelayanan Kesehatan Terpercaya, Modern, dan Berkeadaban') }}. Dilengkapi dengan dokter spesialis berpengalaman, teknologi diagnostik modern, dan sistem pendaftaran poliklinik terintegrasi.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('patient.appointments.create') }}" class="px-5 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm rounded-lg shadow-xs transition inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Pendaftaran Poliklinik Online
                </a>
                <a href="{{ route('doctors.index') }}" class="px-5 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-sm rounded-lg border border-slate-700 transition">
                    Jadwal Dokter Spesialis
                </a>
                <a href="{{ route('emergency') }}" class="px-4 py-3 text-rose-400 hover:text-rose-300 text-sm font-semibold inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    IGD 24 Jam: {{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Quick Services Bar --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <a href="{{ route('clinics.index') }}" class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs hover:border-teal-500 hover:shadow-sm transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-teal-700">6 Poliklinik Spesialis</div>
                    <div class="text-xs text-slate-500">Penyakit Dalam, Anak, Jantung, Gigi</div>
                </div>
            </div>
        </a>

        <a href="{{ route('emergency') }}" class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs hover:border-rose-500 hover:shadow-sm transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-rose-700">Instalasi Gawat Darurat</div>
                    <div class="text-xs text-slate-500">Dokter siaga & ambulans 24 Jam</div>
                </div>
            </div>
        </a>

        <a href="{{ route('services.index') }}" class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs hover:border-teal-500 hover:shadow-sm transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 group-hover:text-teal-700">Laboratorium 24 Jam</div>
                    <div class="text-xs text-slate-500">Hasil akurat & terverifikasi</div>
                </div>
            </div>
        </a>

        <a href="{{ route('patient.invoices.index') }}" class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs hover:border-teal-500 hover:shadow-sm transition group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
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
        <a href="{{ route('clinics.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800">
            Lihat Seluruh Poliklinik &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($clinics as $clinic)
        <div class="bg-white rounded-xl border border-slate-200 p-6 flex flex-col justify-between hover:border-slate-300 transition shadow-2xs">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-mono font-semibold px-2 py-0.5 bg-slate-100 text-slate-700 rounded">
                        Kode: {{ $clinic->code }}
                    </span>
                    <span class="text-xs text-slate-500">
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
                <a href="{{ route('patient.appointments.create', ['clinic_id' => $clinic->id]) }}" class="px-3 py-1.5 bg-teal-700 hover:bg-teal-800 text-white rounded text-xs font-semibold transition">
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
                <h2 class="text-xs font-bold text-teal-800 uppercase tracking-wider">Tenaga Medis</h2>
                <p class="text-2xl font-bold text-slate-900 tracking-tight mt-1">Dokter Spesialis Kami</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800">
                Cari Dokter & Jadwal Praktek &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($doctors as $doc)
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-5 flex flex-col justify-between">
                <div>
                    <div class="w-16 h-16 rounded-full bg-teal-800 text-white font-bold text-xl flex items-center justify-center mb-4">
                        {{ substr($doc->full_name, 3, 1) }}
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 leading-snug mb-1">{{ $doc->full_name }}</h3>
                    <div class="text-xs text-teal-700 font-medium mb-3">{{ $doc->specialization }}</div>
                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed mb-4">
                        {{ $doc->education }}
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-200/80">
                    <div class="text-[11px] text-slate-500 mb-2">Poli: <strong>{{ $doc->clinic->name ?? 'Umum' }}</strong></div>
                    <a href="{{ route('patient.appointments.create', ['doctor_id' => $doc->id]) }}" class="block text-center w-full py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded text-xs font-semibold transition">
                        Pilih Jadwal &rarr;
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Artikel Kesehatan Edukasi --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
            <h2 class="text-xs font-bold text-teal-800 uppercase tracking-wider">Edukasi Medis</h2>
            <p class="text-2xl font-bold text-slate-900 tracking-tight mt-1">Artikel & Informasi Kesehatan</p>
        </div>
        <a href="{{ route('articles.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800">
            Lihat Semua Artikel &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($articles as $art)
        <article class="bg-white rounded-xl border border-slate-200 p-6 flex flex-col justify-between shadow-2xs">
            <div>
                <span class="text-[10px] font-semibold text-teal-700 uppercase tracking-wider">
                    {{ $art->category->name ?? 'Kesehatan' }}
                </span>
                <h3 class="text-base font-bold text-slate-900 mt-2 mb-2 leading-snug hover:text-teal-700 transition">
                    <a href="{{ route('articles.show', $art->slug) }}">{{ $art->title }}</a>
                </h3>
                <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed mb-4">
                    {{ $art->excerpt }}
                </p>
            </div>
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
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
