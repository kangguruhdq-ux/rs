@extends('layouts.public')

@section('title', 'Tata Tertib & Jam Besuk Pasien Rawat Inap')

@section('content')
<div class="space-y-12 pb-20">
    <!-- Hero Header -->
    <section class="bg-gradient-to-b from-teal-900 via-teal-800 to-slate-900 text-white pt-20 pb-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs font-bold uppercase tracking-widest border border-teal-500/30">
                Panduan Pasien & Pengunjung
            </span>
            <h1 class="text-3xl md:text-5xl font-black tracking-tight max-w-3xl mx-auto leading-tight">
                Tata Tertib & Jam Besuk Pasien
            </h1>
            <p class="text-slate-300 text-sm md:text-base max-w-2xl mx-auto font-light leading-relaxed">
                Pengaturan waktu berkunjung dirancang untuk mengoptimalkan istirahat pasien, mempercepat proses penyembuhan, dan menjaga keamanan lingkungan rawat inap.
            </p>
        </div>
    </section>

    <!-- Schedule Cards Grid -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20 space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Bangsal Reguler (VIP, Kelas 1, 2, 3) -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xl space-y-4">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-700">Ruang Perawatan Reguler & VIP</span>
                    <span class="text-xs font-bold text-slate-400">Setiap Hari</span>
                </div>
                <h3 class="text-xl font-black text-slate-900">Jadwal Kunjungan Pasien</h3>

                <div class="space-y-3 pt-2">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-slate-700 block">Sesi Siang</span>
                            <span class="text-[11px] text-slate-400">Waktu kunjungan istirahat makan siang</span>
                        </div>
                        <span class="text-base font-black font-mono text-teal-700">10:30 - 12:00 WIB</span>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-slate-700 block">Sesi Sore & Malam</span>
                            <span class="text-[11px] text-slate-400">Waktu kunjungan istirahat petang</span>
                        </div>
                        <span class="text-base font-black font-mono text-teal-700">16:30 - 19:30 WIB</span>
                    </div>
                </div>

                <div class="text-[11px] text-slate-500 pt-2">
                    * Maksimal 2 (dua) orang pengunjung bergantian di dalam kamar pada saat yang sama.
                </div>
            </div>

            <!-- Intensive Care (ICU / ICCU / PICU / NICU) -->
            <div class="bg-white rounded-3xl p-8 border border-rose-200 shadow-xl space-y-4">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700">Ruang Intensif (ICU / ICCU / NICU)</span>
                    <span class="text-xs font-bold text-slate-400">Pengawasan Ketat</span>
                </div>
                <h3 class="text-xl font-black text-slate-900">Jadwal Kunjungan Ruang Intensif</h3>

                <div class="space-y-3 pt-2">
                    <div class="p-4 bg-rose-50/50 rounded-2xl border border-rose-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-slate-700 block">Sesi Siang ICU</span>
                            <span class="text-[11px] text-slate-400">Hanya untuk keluarga inti</span>
                        </div>
                        <span class="text-base font-black font-mono text-rose-700">11:00 - 12:00 WIB</span>
                    </div>

                    <div class="p-4 bg-rose-50/50 rounded-2xl border border-rose-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-slate-700 block">Sesi Sore ICU</span>
                            <span class="text-[11px] text-slate-400">Edukasi perkembangan oleh dokter jaga</span>
                        </div>
                        <span class="text-base font-black font-mono text-rose-700">17:00 - 18:00 WIB</span>
                    </div>
                </div>

                <div class="text-[11px] text-slate-500 pt-2">
                    * Wajib mengenakan gaun pelindung dan masker medis. Maksimal 1 orang bergantian.
                </div>
            </div>
        </div>

        <!-- Ketentuan & Larangan Pengunjung (Bethesda Rules) -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xs space-y-6">
            <h3 class="text-lg font-bold text-slate-900">Tata Tertib Demi Keselamatan & Kenyamanan Pasien:</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-700">
                <div class="flex items-start gap-3 p-3.5 bg-slate-50 rounded-xl">
                    <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                    </div>
                    <div>
                        <strong class="text-slate-900 block font-bold mb-0.5">Batasan Usia Anak Dibawah 12 Tahun</strong>
                        Anak usia di bawah 12 tahun tidak diperkenankan memasuki area ruang rawat inap demi mencegah penularan penyakit menular (daya tahan tubuh anak rentan).
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3.5 bg-slate-50 rounded-xl">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-12.728 12.728M9 9h6m-6 3h6m-6 3h3"/>
                        </svg>
                    </div>
                    <div>
                        <strong class="text-slate-900 block font-bold mb-0.5">Kawasan Bebas Rokok & Vape 100%</strong>
                        Dilarang keras merokok atau menggunakan rokok elektrik di seluruh area gedung dan lingkungan rumah sakit.
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3.5 bg-slate-50 rounded-xl">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                        </svg>
                    </div>
                    <div>
                        <strong class="text-slate-900 block font-bold mb-0.5">Wajib Kartu Penunggu Pasien</strong>
                        Penunggu pasien rawat inap wajib menggunakan Kartu Penunggu resmi yang diterbitkan bagian pendaftaran admisi (maksimal 1-2 penunggu).
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3.5 bg-slate-50 rounded-xl">
                    <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/>
                        </svg>
                    </div>
                    <div>
                        <strong class="text-slate-900 block font-bold mb-0.5">Kepatuhan Cuci Tangan 6 Langkah</strong>
                        Pengunjung diwajibkan mencuci tangan dengan cairan antiseptik hand-rub sebelum dan sesudah menyentuh pasien.
                    </div>
                </div>
            </div>

            @if(!empty($visitingInfo))
                <div class="p-4 bg-teal-50 rounded-2xl border border-teal-100 text-xs text-teal-800 leading-relaxed">
                    <strong>Catatan Tambahan Direksi:</strong><br>
                    {{ $visitingInfo }}
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
