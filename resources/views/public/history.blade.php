@extends('layouts.public')

@section('title', 'Sejarah & Profil Rumah Sakit')

@section('content')
<div class="space-y-16 pb-20">
    <!-- Hero Header -->
    <section class="bg-gradient-to-b from-teal-900 via-teal-800 to-slate-900 text-white pt-20 pb-24 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs font-bold uppercase tracking-widest border border-teal-500/30">
                Sejarah & Perjalanan Dedikasi
            </span>
            <h1 class="text-3xl md:text-5xl font-black tracking-tight max-w-3xl mx-auto leading-tight">
                Menelusuri Jejak Pelayanan Kesehatan Bermartabat
            </h1>
            <p class="text-slate-300 text-sm md:text-base max-w-2xl mx-auto font-light leading-relaxed">
                Tumbuh dari cita-cita luhur kemanusiaan menghadirkan layanan medis paripurna, terpercaya, dan berteknologi tinggi untuk negeri.
            </p>
        </div>
    </section>

    <!-- Main History & Milestones -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20">
        <div class="bg-white rounded-3xl p-8 md:p-12 border border-slate-200 shadow-xl space-y-10 reveal-on-scroll">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-xl">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Kilas Sejarah Pendirian</h2>
                    <p class="text-xs md:text-sm text-slate-600 leading-relaxed">
                        {{ $historyText ?? 'Didirikan dengan komitmen teguh untuk menghadirkan pelayanan kesehatan paripurna, berkeadaban, dan terjangkau bagi seluruh lapisan masyarakat. Berawal dari klinik kesehatan pratama berkapasitas 20 tempat tidur, NEOS HOSPITAL kini bertransformasi menjadi pusat rujukan medis modern terlengkap dengan sertifikasi akreditasi Paripurna KARS.' }}
                    </p>
                    <div class="p-4 bg-teal-50/60 rounded-2xl border border-teal-100 space-y-1 text-xs">
                        <div class="font-bold text-teal-900">Komitmen Layanan Tanpa Batas</div>
                        <div class="text-teal-700">Terbuka 24 jam non-stop melayani pasien mandiri, pemegang asuransi, dan seluruh peserta JKN-KIS BPJS Kesehatan.</div>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <div class="relative rounded-2xl overflow-hidden shadow-md border border-slate-100">
                        <img src="{{ \App\Models\Setting::getHistoryImageUrl() }}" alt="Gedung Rumah Sakit" class="w-full h-80 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent flex items-end p-6">
                            <div class="text-white text-xs">
                                <span class="font-bold block text-sm">Gedung Pelayanan Terpadu & Paviliun Rawat Inap</span>
                                <span>Kapasitas 180+ tempat tidur dengan fasilitas Cath Lab dan ICU Modern</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Milestones Timeline (Bethesda Style) -->
            <div class="pt-8 border-t border-slate-100 space-y-6">
                <h3 class="text-lg font-bold text-slate-900 text-center">Tonggak Sejarah & Transformasi Medis</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-teal-200 transition-colors">
                        <span class="text-xs font-black font-mono text-teal-600">FASE 1</span>
                        <h4 class="text-sm font-bold text-slate-900 mt-1">Pendirian & Lokasi Awal</h4>
                        <p class="text-xs text-slate-500 mt-2 leading-relaxed">Pembangunan gedung pertama dengan poliklinik umum, IGD dasar, dan apotek 24 jam.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-teal-200 transition-colors">
                        <span class="text-xs font-black font-mono text-teal-600">FASE 2</span>
                        <h4 class="text-sm font-bold text-slate-900 mt-1">Ekspansi Spesialis</h4>
                        <p class="text-xs text-slate-500 mt-2 leading-relaxed">Pembukaan poliklinik spesialis lengkap (Jantung, Anak, Saraf, Bedah) serta gedung Rawat Inap VVIP & VIP.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-teal-200 transition-colors">
                        <span class="text-xs font-black font-mono text-teal-600">FASE 3</span>
                        <h4 class="text-sm font-bold text-slate-900 mt-1">Akreditasi Paripurna</h4>
                        <p class="text-xs text-slate-500 mt-2 leading-relaxed">Raihan akreditasi Bintang Lima Paripurna KARS dan penetapan sebagai Rumah Sakit Ramah Pasien & Lansia.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-teal-200 transition-colors">
                        <span class="text-xs font-black font-mono text-teal-600">FASE 4 (KINI)</span>
                        <h4 class="text-sm font-bold text-slate-900 mt-1">Transformasi Smart Hospital</h4>
                        <p class="text-xs text-slate-500 mt-2 leading-relaxed">Integrasi rekam medis elektronik (RME), antrean audio digital TV, dan pusat penanganan kardiovaskular terpadu.</p>
                    </div>
                </div>
            </div>

            <!-- Visi & Misi Cards -->
            <div class="pt-8 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 rounded-2xl bg-teal-50/50 border border-teal-100 space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-teal-700 text-white flex items-center justify-center font-bold text-sm">V</div>
                        <h3 class="text-base font-bold text-slate-900">Visi Kami</h3>
                    </div>
                    <p class="text-xs md:text-sm text-slate-700 leading-relaxed font-medium">
                        {{ $visionText ?? 'Menjadi rumah sakit pilihan utama masyarakat yang unggul dalam pelayanan medis, keselamatan pasien, dan inovasi teknologi kesehatan berkelanjutan.' }}
                    </p>
                </div>
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center font-bold text-sm">M</div>
                        <h3 class="text-base font-bold text-slate-900">Misi Kami</h3>
                    </div>
                    <div class="text-xs md:text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $missionText ?? "1. Memberikan pelayanan medis bermutu tinggi dan berorientasi keselamatan pasien.\n2. Mengembangkan kompetensi tenaga medis profesional secara berkelanjutan.\n3. Mengimplementasikan tata kelola klinis transparan dan ramah pasien." }}
                    </div>
                </div>
            </div>

            <!-- Sambutan Direktur & Pimpinan RS -->
            <div class="pt-8 border-t border-slate-100">
                <div class="bg-gradient-to-r from-slate-900 to-teal-950 rounded-2xl p-6 sm:p-8 text-white flex flex-col md:flex-row items-center gap-6">
                    <img src="{{ \App\Models\Setting::getDirectorImageUrl() }}" alt="Direktur RS" class="w-28 h-28 sm:w-36 sm:h-36 rounded-2xl object-cover border-2 border-teal-500/40 shadow-lg shrink-0">
                    <div class="space-y-2 text-center md:text-left">
                        <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-teal-300 bg-teal-900/60 px-2.5 py-0.5 rounded-full border border-teal-500/30">Pimpinan Rumah Sakit</span>
                        <h3 class="text-lg sm:text-xl font-black text-white tracking-tight">{{ \App\Models\Setting::get('hospital_director_name', 'Direksi & Manajemen ' . \App\Models\Setting::get('hospital_name', 'NEOS HOSPITAL')) }}</h3>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-light italic">
                            "{{ \App\Models\Setting::get('hospital_director_quote', 'Dedikasi kami adalah menghadirkan rasa aman, kepastian medis, dan pelayanan yang memanusiakan manusia di setiap langkah kesembuhan pasien.') }}"
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
