@extends('layouts.public')

@section('title', 'Ketersediaan Kamar Rawat Inap (Info Bed) - ' . \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL'))

@section('content')
<div class="space-y-16 py-10">
    {{-- Header Banner --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-slate-900 via-teal-950 to-slate-900 rounded-3xl p-8 md:p-12 text-white relative overflow-hidden shadow-xl reveal-on-scroll">
            <div class="relative z-10 max-w-3xl space-y-4">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-teal-500/20 text-teal-300 border border-teal-500/30">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Informasi Bed & Kamar Realtime
                </span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight leading-tight">
                    Ketersediaan Tempat Tidur Rawat Inap
                </h1>
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                    Sistem transparansi informasi ketersediaan tempat tidur rawat inap {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }}. Data diperbarui secara otomatis dari sistem manajemen kamar dan admisi pasien.
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="tel:{{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}" class="px-5 py-3 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs uppercase tracking-wider transition-colors inline-flex items-center gap-2 shadow-md">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Admisi & Rujukan IGD: {{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}</span>
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('hospital_whatsapp', '6281234567890')) }}?text={{ urlencode('Halo NEOS HOSPITAL, saya ingin menanyakan ketersediaan kamar rawat inap.') }}" target="_blank" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs transition-colors">
                        Informasi Admisi via WhatsApp
                    </a>
                </div>
            </div>
            <div class="absolute -right-16 -bottom-16 w-80 h-80 rounded-full bg-teal-500/10 blur-3xl pointer-events-none"></div>
        </div>
    </section>

    {{-- Overall Stats Bar --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 reveal-on-scroll">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Total Kapasitas Bed</span>
                    <span class="text-3xl font-extrabold text-slate-900 font-mono mt-1 block">{{ $overall['total'] }}</span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Seluruh kelas rawat inap</span>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-emerald-200 bg-emerald-50/20 p-6 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-emerald-700 block uppercase tracking-wider">Tempat Tidur Tersedia (Kosong)</span>
                    <span class="text-3xl font-extrabold text-emerald-700 font-mono mt-1 block">{{ $overall['available'] }}</span>
                    <span class="text-[11px] text-emerald-600 mt-0.5 block">Siap menerima pasien baru</span>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-amber-700 block uppercase tracking-wider">Tempat Tidur Terisi</span>
                    <span class="text-3xl font-extrabold text-amber-800 font-mono mt-1 block">{{ $overall['occupied'] }}</span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Sedang dalam perawatan</span>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
            </div>
        </div>
    </section>

    {{-- Grid Rincian Kelas Kamar --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($bedStats as $cls => $stat)
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between hover:shadow-md transition-all duration-300 reveal-on-scroll">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-lg text-xs font-mono font-bold uppercase tracking-wider bg-slate-100 text-slate-700">
                                {{ $cls }}
                            </span>
                            @if($stat['available'] > 0)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Tersedia {{ $stat['available'] }} Bed
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    Kamar Penuh
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-xl font-bold text-slate-900">{{ $stat['name'] }}</h3>
                            @if($stat['avg_price'] > 0)
                                <span class="text-xs text-slate-500 font-medium block mt-1">
                                    Tarif mulai dari: <strong class="text-slate-900 font-mono">Rp {{ number_format($stat['avg_price'], 0, ',', '.') }} / hari</strong>
                                </span>
                            @endif
                        </div>

                        {{-- Progress Bar Kapasitas --}}
                        <div class="space-y-1.5 pt-2">
                            <div class="flex items-center justify-between text-xs text-slate-600">
                                <span>Keterisian:</span>
                                <span class="font-mono font-bold">
                                    {{ $stat['occupied'] }} / {{ $stat['total'] }} ({{ $stat['total'] > 0 ? round(($stat['occupied'] / $stat['total']) * 100) : 0 }}%)
                                </span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                @php
                                    $percent = $stat['total'] > 0 ? min(100, round(($stat['occupied'] / $stat['total']) * 100)) : 0;
                                @endphp
                                <div class="h-full bg-teal-600 rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        {{-- Meta Details --}}
                        <div class="pt-3 border-t border-slate-100 grid grid-cols-3 gap-2 text-center">
                            <div class="p-2 bg-slate-50 rounded-xl">
                                <span class="text-[10px] text-slate-400 block font-semibold">Tersedia</span>
                                <span class="text-base font-bold text-emerald-700 font-mono">{{ $stat['available'] }}</span>
                            </div>
                            <div class="p-2 bg-slate-50 rounded-xl">
                                <span class="text-[10px] text-slate-400 block font-semibold">Terisi</span>
                                <span class="text-base font-bold text-amber-800 font-mono">{{ $stat['occupied'] }}</span>
                            </div>
                            <div class="p-2 bg-slate-50 rounded-xl">
                                <span class="text-[10px] text-slate-400 block font-semibold">Perawatan</span>
                                <span class="text-base font-bold text-slate-600 font-mono">{{ $stat['maintenance'] }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 mt-6 border-t border-slate-100">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('hospital_whatsapp', '6281234567890')) }}?text={{ urlencode('Halo NEOS HOSPITAL, saya ingin konfirmasi ketersediaan kamar ' . $stat['name'] . '.') }}" target="_blank" class="w-full py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-800 font-bold text-xs text-center transition-colors block">
                            Hubungi Admisi Kelas Ini &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Catatan Kebijakan Rawat Inap --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200 space-y-3 reveal-on-scroll">
            <h4 class="text-sm font-bold text-slate-900">Catatan & Ketentuan Admisi Rawat Inap:</h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                * Ketersediaan tempat tidur dapat berubah sewaktu-waktu sesuai dinamika keluar-masuk pasien IGD dan rujukan operasi. Untuk kepastian pemesanan dan reservasi kamar bagi pasien rujukan dokter, harap menghubungi bagian pendaftaran admisi 24 jam di nomor <strong>{{ \App\Models\Setting::get('hospital_phone', '(021) 555-0199') }}</strong>.
            </p>
        </div>
    </section>
</div>
@endsection
