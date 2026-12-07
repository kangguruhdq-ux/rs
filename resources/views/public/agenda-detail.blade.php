@extends('layouts.public')

@section('title', $agenda->title)

@section('content')
<div class="space-y-12 pb-20 pt-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <a href="{{ route('public.agendas') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-900 transition-colors">
            &larr; Kembali ke Daftar Agenda
        </a>

        <!-- Header -->
        <div class="space-y-4">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-700 border border-teal-100">
                {{ $agenda->category }}
            </span>
            <h1 class="text-2xl md:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                {{ $agenda->title }}
            </h1>
            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 font-medium">
                <span class="inline-flex items-center gap-1.5 text-teal-700 font-bold">
                    <svg class="w-4 h-4 shrink-0 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $agenda->formatted_date }}
                </span>
                <span class="text-slate-300">•</span>
                <span class="inline-flex items-center gap-1.5 text-slate-600 font-mono">
                    <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $agenda->time_start ? substr($agenda->time_start, 0, 5) : '-' }} - {{ $agenda->time_end ? substr($agenda->time_end, 0, 5) : 'Selesai' }} WIB
                </span>
                <span class="text-slate-300">•</span>
                <span class="inline-flex items-center gap-1.5 text-slate-600">
                    <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{ $agenda->location }}
                </span>
            </div>
        </div>

        <!-- Banner Poster -->
        <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-md">
            <img src="{{ $agenda->image_url }}" alt="{{ $agenda->title }}" class="w-full h-80 md:h-96 object-cover">
        </div>

        <!-- Content & Information -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xs space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100 text-xs">
                <div>
                    <span class="text-slate-400 block font-medium">Narasumber / Instruktur:</span>
                    <strong class="text-slate-900 font-bold text-sm">{{ $agenda->speaker ?? 'Tim Medis NEOS HOSPITAL' }}</strong>
                </div>
                <div>
                    <span class="text-slate-400 block font-medium">Kapasitas Tempat Duduk:</span>
                    <strong class="text-slate-900 font-bold text-sm">{{ $agenda->quota }} Peserta</strong>
                </div>
            </div>

            <div class="prose prose-slate max-w-none text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                {{ $agenda->description }}
            </div>

            <div class="pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                <div class="text-xs text-slate-500">
                    Pendaftaran dibuka hingga H-1 acara atau saat kuota telah terpenuhi.
                </div>
                @if($agenda->registration_url)
                    <a href="{{ $agenda->registration_url }}" target="_blank" class="px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs shadow-md transition-colors inline-flex items-center gap-2">
                        <span>Konfirmasi Pendaftaran / Hubungi Panitia</span>
                        &rarr;
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
