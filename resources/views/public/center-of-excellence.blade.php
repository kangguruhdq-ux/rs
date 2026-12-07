@extends('layouts.public')

@section('title', 'Layanan Unggulan (Center of Excellence)')

@section('content')
<div class="space-y-16 pb-20">
    <!-- Hero Header -->
    <section class="bg-gradient-to-b from-teal-950 via-slate-900 to-slate-900 text-white pt-20 pb-28 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs font-bold uppercase tracking-widest border border-teal-500/30">
                Pusat Pelayanan Medis Spesialistik
            </span>
            <h1 class="text-3xl md:text-5xl font-black tracking-tight max-w-4xl mx-auto leading-tight">
                Layanan Unggulan Berstandar Internasional
            </h1>
            <p class="text-slate-300 text-sm md:text-base max-w-2xl mx-auto font-light leading-relaxed">
                Menghadirkan pusat penanganan terpadu dengan dokter subspesialis terkemuka, ruang tindakan intervensi kateterisasi (Cath Lab), dan teknologi pencitraan mutakhir.
            </p>
        </div>
    </section>

    <!-- 1. Kardiologi / Pusat Jantung Terpadu (Inspirasi RS Bethesda: Kardiologi) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-14 relative z-20">
        <div class="bg-white rounded-3xl p-8 md:p-12 border border-slate-200 shadow-xl space-y-8 reveal-on-scroll">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-50 text-rose-700 text-xs font-bold border border-rose-200">
                        <span class="w-2 h-2 rounded-full bg-rose-600 animate-pulse"></span>
                        Cardiovascular & Thoracic Center
                    </div>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-900 tracking-tight">Pusat Jantung & Pembuluh Darah Terpadu (Kardiologi)</h2>
                    <p class="text-xs md:text-sm text-slate-600 leading-relaxed">
                        Pusat Kardiologi NEOS HOSPITAL memberikan pelayanan komprehensif mulai dari pencegahan, diagnosis dini, terapi intervensi non-bedah, hingga rehabilitasi jantung pasca-serangan. Dilengkapi dengan laboratorium kateterisasi jantung (Cath Lab) 24 jam untuk tindakan <em>Primary Percutaneous Coronary Intervention</em> (Primary PCI) bagi pasien serangan jantung akut dalam periode emas <em>(Golden Period)</em>.
                    </p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                            <div class="w-6 h-6 rounded bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="text-xs">
                                <strong class="text-slate-900 block font-bold">Cath Lab & Pasang Ring (Stent)</strong>
                                <span class="text-slate-500">Tindakan kateterisasi dan angioplasti 24 jam non-stop</span>
                            </div>
                        </div>
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                            <div class="w-6 h-6 rounded bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="text-xs">
                                <strong class="text-slate-900 block font-bold">Echocardiography Doppler</strong>
                                <span class="text-slate-500">Pemeriksaan USG jantung detail oleh konsultan jantung</span>
                            </div>
                        </div>
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                            <div class="w-6 h-6 rounded bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="text-xs">
                                <strong class="text-slate-900 block font-bold">Treadmill & Holter Monitoring</strong>
                                <span class="text-slate-500">Perekaman irama jantung kontinyu 24-48 jam</span>
                            </div>
                        </div>
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                            <div class="w-6 h-6 rounded bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="text-xs">
                                <strong class="text-slate-900 block font-bold">Unit Perawatan Intensif (ICCU)</strong>
                                <span class="text-slate-500">Monitoring tanda vital terpusat 1:1 oleh perawat bersertifikasi</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex flex-wrap items-center gap-3">
                        <a href="{{ route('public.schedules') }}" class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs shadow-xs transition-colors">
                            Jadwal Dokter Spesialis Jantung &rarr;
                        </a>
                        <a href="tel:{{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}" class="px-5 py-2.5 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 font-bold text-xs hover:bg-rose-100 transition-colors">
                            Hotline Darurat Jantung: {{ \App\Models\Setting::get('emergency_phone', '(021) 555-0119') }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <img src="{{ \App\Models\Setting::getCardiologyImageUrl() }}" alt="Cath Lab Kardiologi" class="rounded-2xl shadow-md w-full h-80 object-cover border border-slate-200">
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Stroke Center (Inspirasi RS Bethesda: Stroke Center) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 md:p-12 border border-slate-200 shadow-xl space-y-8 reveal-on-scroll">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 order-2 lg:order-1">
                    <img src="{{ \App\Models\Setting::getStrokeImageUrl() }}" alt="Stroke Center & Neuro" class="rounded-2xl shadow-md w-full h-80 object-cover border border-slate-200">
                </div>

                <div class="lg:col-span-7 order-1 lg:order-2 space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold border border-blue-200">
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                        Comprehensive Stroke Care Unit
                    </div>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-900 tracking-tight">Stroke Center & Neuro-Trauma Terpadu</h2>
                    <p class="text-xs md:text-sm text-slate-600 leading-relaxed">
                        Stroke Center NEOS HOSPITAL merupakan unit reaksi cepat untuk penanganan stroke iskemik (sumbatan) maupun hemoragik (pendarahan). Dengan protokol penanganan darurat <em>Code Stroke</em> yang siaga 24 jam, tim dokter spesialis saraf, bedah saraf, dan radiologi intervensi bergerak cepat melakukan evaluasi CT-Scan kepala dan terapi trombolisis dalam rentang 4,5 jam pertama untuk mencegah kecacatan permanen.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                            <div class="w-6 h-6 rounded bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="text-xs">
                                <strong class="text-slate-900 block font-bold">Protokol "Code Stroke" Cepat</strong>
                                <span class="text-slate-500">Prioritas jalur cepat IGD ke ruang CT-Scan kepala</span>
                            </div>
                        </div>
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                            <div class="w-6 h-6 rounded bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="text-xs">
                                <strong class="text-slate-900 block font-bold">Terapi Trombolisis r-TPA</strong>
                                <span class="text-slate-500">Pemberian obat pelarut bekuan darah tepat waktu</span>
                            </div>
                        </div>
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                            <div class="w-6 h-6 rounded bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="text-xs">
                                <strong class="text-slate-900 block font-bold">Ruang Neuro-ICU Khusus</strong>
                                <span class="text-slate-500">Pemantauan tekanan intrakranial dan pernapasan intensif</span>
                            </div>
                        </div>
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 flex items-start gap-3">
                            <div class="w-6 h-6 rounded bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="text-xs">
                                <strong class="text-slate-900 block font-bold">Fisioterapi & Rehabilitasi Dini</strong>
                                <span class="text-slate-500">Terapi wicara, okupasi, dan motorik pemulihan fungsi tubuh</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex flex-wrap items-center gap-3">
                        <a href="{{ route('emergency') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-xs transition-colors">
                            Panduan Kenali Gejala FAST &rarr;
                        </a>
                        <a href="{{ route('public.schedules') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-800 font-bold text-xs transition-colors">
                            Konsultasi Dokter Spesialis Saraf
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
