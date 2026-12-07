@extends('layouts.public')

@section('title', 'Alur Pelayanan Pasien')

@section('content')
<div class="space-y-12 pb-20">
    <!-- Hero Header -->
    <section class="bg-gradient-to-b from-teal-900 via-teal-800 to-slate-900 text-white pt-20 pb-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs font-bold uppercase tracking-widest border border-teal-500/30">
                Panduan Kemudahan Berobat
            </span>
            <h1 class="text-3xl md:text-5xl font-black tracking-tight max-w-3xl mx-auto leading-tight">
                Alur Pelayanan & Prosedur Pasien
            </h1>
            <p class="text-slate-300 text-sm md:text-base max-w-2xl mx-auto font-light leading-relaxed">
                Panduan langkah demi langkah proses berobat bagi pasien umum, asuransi swasta rekanan, maupun peserta BPJS Kesehatan.
            </p>
        </div>
    </section>

    <!-- Interactive Flow Tabs -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20 space-y-8" x-data="{ tab: 'rawat-jalan' }">
        <!-- Tab Buttons -->
        <div class="bg-white rounded-2xl border border-slate-200 p-2 shadow-xl flex flex-wrap gap-2">
            <button type="button" @click="tab = 'rawat-jalan'" :class="{ 'bg-teal-700 text-white shadow-xs': tab === 'rawat-jalan', 'text-slate-600 hover:bg-slate-50': tab !== 'rawat-jalan' }" class="flex-1 py-3 px-4 rounded-xl font-bold text-xs transition-all text-center">
                1. Rawat Jalan (Umum)
            </button>
            <button type="button" @click="tab = 'bpjs'" :class="{ 'bg-teal-700 text-white shadow-xs': tab === 'bpjs', 'text-slate-600 hover:bg-slate-50': tab !== 'bpjs' }" class="flex-1 py-3 px-4 rounded-xl font-bold text-xs transition-all text-center">
                2. Pasien BPJS Kesehatan
            </button>
            <button type="button" @click="tab = 'rawat-inap'" :class="{ 'bg-teal-700 text-white shadow-xs': tab === 'rawat-inap', 'text-slate-600 hover:bg-slate-50': tab !== 'rawat-inap' }" class="flex-1 py-3 px-4 rounded-xl font-bold text-xs transition-all text-center">
                3. Rawat Inap (Admisi)
            </button>
            <button type="button" @click="tab = 'igd'" :class="{ 'bg-rose-700 text-white shadow-xs': tab === 'igd', 'text-slate-600 hover:bg-slate-50': tab !== 'igd' }" class="flex-1 py-3 px-4 rounded-xl font-bold text-xs transition-all text-center">
                4. IGD Kedaruratan 24 Jam
            </button>
        </div>

        <!-- 1. Rawat Jalan (Umum) -->
        <div x-show="tab === 'rawat-jalan'" class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xs space-y-6">
            <h3 class="text-xl font-black text-slate-900">Alur Pelayanan Pasien Rawat Jalan (Umum / Asuransi Mandiri)</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs font-mono">1</span>
                    <h4 class="font-bold text-slate-900 text-sm">Pendaftaran</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Daftar online via web/aplikasi atau ambil nomor antrean di mesin loket pendaftaran lobi.</p>
                </div>
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs font-mono">2</span>
                    <h4 class="font-bold text-slate-900 text-sm">Pemeriksaan Awal</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Perawat poliklinik mengukur tanda vital (tensi, nadi, suhu tubuh, berat badan) dan keluhan utama.</p>
                </div>
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs font-mono">3</span>
                    <h4 class="font-bold text-slate-900 text-sm">Konsultasi Dokter</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Pemeriksaan fisik oleh dokter spesialis, penetapan diagnosis klinis, dan rujukan penunjang jika perlu.</p>
                </div>
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs font-mono">4</span>
                    <h4 class="font-bold text-slate-900 text-sm">Farmasi & Kasir</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Pembayaran di kasir (tunai, debit, QRIS, asuransi) dan pengambilan obat resep di loket apotek.</p>
                </div>
            </div>
        </div>

        <!-- 2. BPJS Kesehatan -->
        <div x-show="tab === 'bpjs'" x-cloak class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xs space-y-6">
            <h3 class="text-xl font-black text-slate-900">Alur Pasien JKN-KIS BPJS Kesehatan</h3>
            
            <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100 text-xs text-emerald-800">
                <strong>Syarat Berkas yang Wajib Dibawa:</strong> KTP / KK, Kartu KIS Digital / Fisik, dan Surat Rujukan Faskes 1 (Puskesmas / Klinik Pratama) yang masih berlaku.
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs font-mono">1</span>
                    <h4 class="font-bold text-slate-900 text-sm">Validasi SEP BPJS</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Lakukan perekaman sidik jari (fingerprint) dan cetak Surat Eligibilitas Peserta (SEP) di loket BPJS.</p>
                </div>
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs font-mono">2</span>
                    <h4 class="font-bold text-slate-900 text-sm">Menuju Poliklinik</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Menunggu pemanggilan di ruang tunggu poliklinik spesialis sesuai rujukan faskes.</p>
                </div>
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs font-mono">3</span>
                    <h4 class="font-bold text-slate-900 text-sm">Pemeriksaan Dokter</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Dokter spesialis memeriksa, mencatat riwayat pada rekam medis elektronik, dan meresepkan terapi.</p>
                </div>
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs font-mono">4</span>
                    <h4 class="font-bold text-slate-900 text-sm">Apotek & Surat Kontrol</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Ambil obat di farmasi BPJS dan dapatkan Surat Kontrol Ulang untuk kunjungan berikutnya.</p>
                </div>
            </div>
        </div>

        <!-- 3. Rawat Inap -->
        <div x-show="tab === 'rawat-inap'" x-cloak class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xs space-y-6">
            <h3 class="text-xl font-black text-slate-900">Alur Pasien Admisi Rawat Inap</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs font-mono">1</span>
                    <h4 class="font-bold text-slate-900 text-sm">Surat Perintah Rawat</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Diterbitkan oleh dokter spesialis poliklinik atau dokter jaga IGD yang merekomendasikan opname.</p>
                </div>
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs font-mono">2</span>
                    <h4 class="font-bold text-slate-900 text-sm">Pemilihan Kelas Kamar</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Keluarga memilih ruang rawat (VVIP, VIP, Kelas 1, 2, 3) di konter Admisi sesuai ketersediaan.</p>
                </div>
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs font-mono">3</span>
                    <h4 class="font-bold text-slate-900 text-sm">Perawatan di Kamar</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Pasien diantar ke kamar rawat inap oleh perawat dengan gelang identitas barcode yang aman.</p>
                </div>
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs font-mono">4</span>
                    <h4 class="font-bold text-slate-900 text-sm">Rencana Pulang</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Visit akhir dokter, penyelesaian administrasi kasir, penyerahan obat pulang, dan resume medis.</p>
                </div>
            </div>
        </div>

        <!-- 4. IGD -->
        <div x-show="tab === 'igd'" x-cloak class="bg-white rounded-3xl p-8 border border-rose-200 shadow-xs space-y-6">
            <h3 class="text-xl font-black text-rose-900">Alur Pelayanan Gawat Darurat (IGD 24 Jam)</h3>
            
            <div class="p-4 bg-rose-50 rounded-2xl border border-rose-100 text-xs text-rose-800">
                <strong>Prinsip Triage Internasional:</strong> Penanganan di IGD tidak berdasarkan urutan kedatangan, melainkan diprioritaskan berdasarkan tingkat keparahan ancaman jiwa dan fungsi vital tubuh.
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-5 bg-red-50 rounded-2xl border border-red-200 space-y-2">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black bg-red-600 text-white">MERAH (RESUSITASI)</span>
                    <h4 class="font-bold text-slate-900 text-sm">Penanganan Langsung (0 Menit)</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Henti jantung, stroke akut, trauma perdarahan hebat, sesak napas berat langsung masuk ruang resusitasi.</p>
                </div>
                <div class="p-5 bg-amber-50 rounded-2xl border border-amber-200 space-y-2">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-600 text-white">KUNING (EMERGENCY)</span>
                    <h4 class="font-bold text-slate-900 text-sm">Penanganan Cepat (&le; 15 Menit)</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Patah tulang tertutup, nyeri kolik abdomen berat, demam tinggi disertai kejang, luka robek lebar.</p>
                </div>
                <div class="p-5 bg-emerald-50 rounded-2xl border border-emerald-200 space-y-2">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-600 text-white">HIJAU (NON-EMERGENCY)</span>
                    <h4 class="font-bold text-slate-900 text-sm">Penanganan Terencana</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Luka lecet ringan, batuk pilek tanpa sesak, demam ringan dapat ditangani di poliklinik atau ruang transit IGD.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
