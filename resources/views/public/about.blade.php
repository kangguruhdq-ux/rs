@extends('layouts.public')

@section('title', 'Tentang Kami - ' . \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL'))

@section('content')
<!-- Hero Section -->
<div class="bg-slate-900 text-white py-16 lg:py-24 border-b border-slate-800 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 mb-4">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Terakreditasi Paripurna KARS
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white mb-6">
                    Pelayanan Medis Berstandar Internasional dengan Sentuhan Kemanusiaan
                </h1>
                <p class="text-base sm:text-lg text-slate-300 leading-relaxed">
                    {{ \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL') }} berkomitmen menyelenggarakan pelayanan kesehatan terpadu, berbasis bukti ilmiah modern, mengutamakan keselamatan pasien, dan menjunjung tinggi etika kedokteran luhur sejak tahun pendirian kami.
                </p>
            </div>
            <div class="lg:col-span-5">
                <div class="rounded-3xl overflow-hidden border border-slate-700 shadow-2xl relative group">
                    <img src="{{ asset('images/hospital-exterior.jpg') }}" alt="Gedung Rumah Sakit" class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute bottom-3 left-3 right-3 p-3 rounded-xl bg-slate-900/80 backdrop-blur-md border border-slate-700 text-xs text-white text-center font-medium">
                        Kompleks Medis Modern & Terintegrasi
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Visi, Misi, Nilai -->
<div class="py-16 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="interactive-card bg-slate-50 border border-slate-200 rounded-2xl p-8 relative">
                <div class="w-12 h-12 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold text-xl mb-6 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-900 mb-4">Visi Rumah Sakit</h2>
                <p class="text-slate-600 text-base leading-relaxed">
                    Menjadi pusat rujukan pelayanan kesehatan terdepan di Indonesia yang terpercaya, unggul dalam mutu klinis, riset kedokteran inovatif, serta berfokus penuh pada keselamatan dan kepuasan pasien.
                </p>
            </div>

            <div class="interactive-card bg-slate-50 border border-slate-200 rounded-2xl p-8 relative">
                <div class="w-12 h-12 rounded-xl bg-cyan-600 text-white flex items-center justify-center font-bold text-xl mb-6 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-900 mb-4">Misi Pelayanan</h2>
                <ul class="space-y-3 text-slate-600 text-base leading-relaxed">
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center text-xs font-bold mt-0.5 shrink-0">1</span>
                        <span>Memberikan layanan kesehatan holistik dan paripurna yang mudah diakses oleh seluruh lapisan masyarakat.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center text-xs font-bold mt-0.5 shrink-0">2</span>
                        <span>Menerapkan standar keselamatan klinis tertinggi didukung oleh teknologi medis mutakhir dan digitalisasi terintegrasi.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center text-xs font-bold mt-0.5 shrink-0">3</span>
                        <span>Mengembangkan sumber daya manusia tenaga medis dan paramedis yang kompeten, beretika, dan berjiwa melayani.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- 5 Nilai Utama -->
        <div class="mt-16">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="text-2xl font-bold text-slate-900">Tata Nilai Rumah Sakit</h2>
                <p class="text-slate-600 mt-2">Pondasi etika yang mendasari setiap keputusan medis dan interaksi dengan pasien.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                <div class="interactive-card p-6 bg-slate-50 border border-slate-200 rounded-xl">
                    <div class="font-mono text-teal-600 font-bold text-sm mb-1">01. INTEGRITAS</div>
                    <div class="font-bold text-slate-900 text-base mb-2">Kejujuran Klinis</div>
                    <p class="text-xs text-slate-600 leading-relaxed">Transparansi dalam diagnosis, tindakan terapi, dan pertanggungjawaban administratif medis.</p>
                </div>
                <div class="interactive-card p-6 bg-slate-50 border border-slate-200 rounded-xl">
                    <div class="font-mono text-teal-600 font-bold text-sm mb-1">02. EMPATI</div>
                    <div class="font-bold text-slate-900 text-base mb-2">Kepedulian Tulus</div>
                    <p class="text-xs text-slate-600 leading-relaxed">Mendengarkan keluhan dengan penuh perhatian dan memperlakukan setiap pasien layaknya keluarga sendiri.</p>
                </div>
                <div class="interactive-card p-6 bg-slate-50 border border-slate-200 rounded-xl">
                    <div class="font-mono text-teal-600 font-bold text-sm mb-1">03. EXCELLENCE</div>
                    <div class="font-bold text-slate-900 text-base mb-2">Keahlian Unggul</div>
                    <p class="text-xs text-slate-600 leading-relaxed">Terus memperbarui ilmu kedokteran terkini dan menerapkan praktik terbaik berbasis bukti klinis.</p>
                </div>
                <div class="interactive-card p-6 bg-slate-50 border border-slate-200 rounded-xl">
                    <div class="font-mono text-teal-600 font-bold text-sm mb-1">04. RESPONSIVE</div>
                    <div class="font-bold text-slate-900 text-base mb-2">Ketepatan Waktu</div>
                    <p class="text-xs text-slate-600 leading-relaxed">Tanggap cepat terhadap kondisi gawat darurat dan alur pemeriksaan yang efisien tanpa antrean berbelit.</p>
                </div>
                <div class="interactive-card p-6 bg-slate-50 border border-slate-200 rounded-xl">
                    <div class="font-mono text-teal-600 font-bold text-sm mb-1">05. KOLABORASI</div>
                    <div class="font-bold text-slate-900 text-base mb-2">Kerjasama Tim</div>
                    <p class="text-xs text-slate-600 leading-relaxed">Sinergi multidisiplin antara dokter spesialis, perawat, apoteker, dan analis laboratorium.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fasilitas Penunjang -->
<div class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-700 bg-teal-50 px-3 py-1 rounded-full border border-teal-200">Sarana & Prasarana</span>
            <h2 class="text-3xl font-extrabold text-slate-900 mt-3">Fasilitas Unggulan</h2>
            <p class="text-slate-600 mt-2">Infrastruktur modern yang menunjang ketepatan diagnosa dan kenyamanan pemulihan pasien.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($facilities as $index => $facility)
                @php
                    $facImgs = ['facility-ward.jpg', 'facility-bed.jpg', 'facility-lab.jpg', 'facility-pharmacy.jpg', 'facility-emergency.jpg', 'facility-radiology.jpg'];
                    $curImg = $facImgs[$index % count($facImgs)];
                @endphp
                <div class="interactive-card bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="h-40 w-full overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/' . $curImg) }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-mono font-semibold px-2.5 py-0.5 rounded bg-slate-100 text-slate-700">{{ $facility->category }}</span>
                                <span class="text-xs text-slate-500 font-medium">{{ $facility->floor_location }}</span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mb-2">{{ $facility->name }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">{{ $facility->description }}</p>
                        </div>
                    </div>
                    <div class="p-6 pt-0 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Kode: <span class="font-mono font-semibold text-slate-800">{{ $facility->code }}</span></span>
                        <span class="inline-flex items-center gap-1 text-emerald-600 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Operasional
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-xl border border-slate-200 text-slate-500">
                    Belum ada data fasilitas yang ditambahkan.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Standar Akreditasi KARS -->
<div class="py-16 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-900 rounded-2xl p-8 lg:p-12 text-white flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-400 bg-amber-950/60 border border-amber-500/30 px-3 py-1 rounded-full">Sertifikasi Resmi</span>
                <h3 class="text-2xl lg:text-3xl font-bold mt-4 mb-3">Akreditasi Rumah Sakit Bintang Lima</h3>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Sistem Manajemen Mutu Klinis, Tata Kelola Rumah Sakit, dan Pencegahan Infeksi telah diaudit dan dinyatakan lulus dengan predikat <strong>Paripurna</strong> oleh Komisi Akreditasi Rumah Sakit (KARS) Republik Indonesia.
                </p>
            </div>
            <div class="shrink-0 flex flex-col sm:flex-row gap-4">
                <a href="{{ route('doctors.index') }}" class="px-6 py-3 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm transition-colors text-center">
                    Cari Dokter Spesialis
                </a>
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 font-semibold text-sm transition-colors text-center">
                    Hubungi Informasi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
