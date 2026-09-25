@extends('layouts.public')

@section('title', 'Paket Medical Check Up (MCU) - ' . \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL'))

@section('content')
<div class="space-y-16 py-10">
    {{-- Header Banner --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-slate-900 via-teal-950 to-slate-900 rounded-3xl p-8 md:p-12 text-white relative overflow-hidden shadow-xl reveal-on-scroll">
            <div class="relative z-10 max-w-3xl space-y-4">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-teal-500/20 text-teal-300 border border-teal-500/30">
                    Layanan Preventif & Skrining Unggulan
                </span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight leading-tight">
                    Paket Medical Check Up (MCU)
                </h1>
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                    Investasikan masa depan Anda melalui evaluasi kesehatan komprehensif. Deteksi dini risiko penyakit kardiovaskular, metabolik, dan organ vital bersama tim dokter spesialis dan laboratorium berstandar akreditasi paripurna.
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('hospital_whatsapp', '6281234567890')) }}?text={{ urlencode('Halo NEOS HOSPITAL, saya ingin konsultasi dan reservasi jadwal Medical Check Up (MCU).') }}" target="_blank" class="px-5 py-3 rounded-xl bg-teal-600 hover:bg-teal-500 text-white font-bold text-xs uppercase tracking-wider transition-colors inline-flex items-center gap-2 shadow-md">
                        <span>Konsultasi & Reservasi MCU</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('services.index') }}" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs transition-colors">
                        Lihat Layanan Lainnya
                    </a>
                </div>
            </div>
            <div class="absolute -right-16 -bottom-16 w-80 h-80 rounded-full bg-teal-500/10 blur-3xl pointer-events-none"></div>
        </div>
    </section>

    {{-- Filter Kategori --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-2 pb-2">
            <a href="{{ route('public.mcu') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ empty(request('category')) ? 'bg-teal-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Semua Paket
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.mcu', ['category' => $cat]) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('category') === $cat ? 'bg-teal-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </section>

    {{-- Grid Paket MCU --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($packages->isEmpty())
            <div class="p-12 text-center text-slate-400 text-sm bg-white rounded-2xl border border-slate-200">
                Belum ada paket Medical Check Up pada kategori ini.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($packages as $pkg)
                    <div class="bg-white rounded-3xl border {{ $pkg->is_popular ? 'border-teal-500 ring-4 ring-teal-500/15' : 'border-slate-200' }} p-7 shadow-xs flex flex-col justify-between relative hover:shadow-lg transition-all duration-300 reveal-on-scroll">
                        @if($pkg->is_popular)
                            <div class="absolute -top-3.5 right-6 px-3.5 py-1 bg-teal-600 text-white font-bold text-[11px] rounded-full uppercase tracking-wider shadow-sm">
                                Rekomendasi Utama
                            </div>
                        @endif

                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 rounded-lg text-[11px] font-mono font-bold uppercase tracking-wider bg-slate-100 text-slate-700">
                                    {{ $pkg->category }}
                                </span>
                                @if($pkg->target_audience)
                                    <span class="text-[11px] text-teal-700 font-semibold">{{ $pkg->target_audience }}</span>
                                @endif
                            </div>

                            <div>
                                <h3 class="text-xl font-bold text-slate-900 leading-tight">{{ $pkg->name }}</h3>
                                @if($pkg->description)
                                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ $pkg->description }}</p>
                                @endif
                            </div>

                            <div class="pt-2 pb-2">
                                <span class="text-[11px] text-slate-400 block font-medium">Estimasi Biaya Paket</span>
                                <span class="text-2xl font-extrabold text-slate-900 font-mono tracking-tight">
                                    {{ $pkg->formatted_price }}
                                </span>
                            </div>

                            @if(!empty($pkg->features))
                                <div class="pt-4 border-t border-slate-100 space-y-2">
                                    <span class="text-xs font-bold text-slate-800 block">Item Pemeriksaan Termasuk:</span>
                                    <ul class="space-y-2">
                                        @foreach($pkg->features as $item)
                                            <li class="text-xs text-slate-600 flex items-start gap-2">
                                                <svg class="w-4 h-4 text-teal-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <div class="pt-6 mt-6 border-t border-slate-100 space-y-2">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('hospital_whatsapp', '6281234567890')) }}?text={{ urlencode('Halo NEOS HOSPITAL, saya ingin mendaftar ' . $pkg->name . ' (' . $pkg->formatted_price . '). Mohon informasi persiapan puasa dan jadwal MCU.') }}" target="_blank" class="w-full py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs uppercase tracking-wider text-center transition-colors block shadow-xs">
                                Reservasi Paket Ini via WhatsApp
                            </a>
                            <a href="{{ route('patient.appointments.create') }}" class="w-full py-2 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs text-center transition-colors block">
                                Buat Janji Temu Dokter
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Panduan Persiapan MCU --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200 space-y-4 reveal-on-scroll">
            <h3 class="text-base font-bold text-slate-900">Petunjuk & Persiapan Pasien Sebelum Pemeriksaan MCU:</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-slate-600 leading-relaxed">
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xs shrink-0">1</div>
                    <div>
                        <strong class="text-slate-900 block mb-1">Puasa 10-12 Jam</strong>
                        Puasa makan mulai pukul 22.00 malam sebelum pemeriksaan (air putih diperbolehkan) untuk akurasi glukosa & lipid darah.
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xs shrink-0">2</div>
                    <div>
                        <strong class="text-slate-900 block mb-1">Cukup Tidur & Istirahat</strong>
                        Hindari aktivitas fisik berat dan begadang pada malam sebelumnya agar tekanan darah dan rekam jantung stabil.
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xs shrink-0">3</div>
                    <div>
                        <strong class="text-slate-900 block mb-1">Pakaian Nyaman</strong>
                        Gunakan pakaian dua potong yang longgar untuk kemudahan pemeriksaan USG, rontgen dada, dan rekam jantung EKG.
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
