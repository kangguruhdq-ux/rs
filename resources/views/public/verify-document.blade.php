@extends('layouts.public')

@section('title', 'Verifikasi Dokumen Medis Resmi - ' . \App\Models\Setting::get('hospital_name', 'SKAGATA HOSPITAL'))

@section('content')
<div class="py-16 bg-slate-50 min-h-[80vh] flex items-center justify-center">
    <div class="max-w-xl w-full mx-auto px-4 sm:px-6">
        @if($document)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <!-- Status Header -->
                @if($document->is_valid)
                    <div class="bg-emerald-600 text-white p-6 text-center">
                        <div class="w-14 h-14 bg-white text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-md">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h1 class="text-xl font-extrabold tracking-tight">DOKUMEN RESMI TERVERIFIKASI</h1>
                        <p class="text-xs text-emerald-100 mt-1">Dokumen ini asli dan sah terdaftar pada sistem rekam medik kami.</p>
                    </div>
                @else
                    <div class="bg-red-600 text-white p-6 text-center">
                        <div class="w-14 h-14 bg-white text-red-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-md">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </div>
                        <h1 class="text-xl font-extrabold tracking-tight">STATUS DOKUMEN: TIDAK AKTIF / DICABUT</h1>
                        <p class="text-xs text-red-100 mt-1">Dokumen ini pernah terbit namun telah dicabut atau dinyatakan tidak berlaku.</p>
                    </div>
                @endif

                <!-- Document Details -->
                <div class="p-6 sm:p-8 space-y-4">
                    <div class="flex items-center justify-between py-2 border-b border-slate-100 text-sm">
                        <span class="text-slate-500 font-medium">Nomor Registrasi Dokumen</span>
                        <span class="font-mono font-bold text-slate-900">{{ $document->document_code }}</span>
                    </div>

                    <div class="flex items-center justify-between py-2 border-b border-slate-100 text-sm">
                        <span class="text-slate-500 font-medium">Jenis Dokumen</span>
                        <span class="font-semibold text-slate-800">
                            @switch($document->type)
                                @case('APPOINTMENT_CONFIRMATION')
                                    Bukti Pendaftaran Janji Temu
                                    @break
                                @case('INVOICE')
                                    Kuitansi / Tagihan Pelayanan
                                    @break
                                @case('MEDICAL_RECORD')
                                    Ringkasan Rekam Medis
                                    @break
                                @case('LAB_RESULT')
                                    Hasil Pemeriksaan Laboratorium
                                    @break
                                @case('PRESCRIPTION')
                                    Resep Obat Elektronik
                                    @break
                                @default
                                    {{ $document->type }}
                            @endswitch
                        </span>
                    </div>

                    <div class="flex items-center justify-between py-2 border-b border-slate-100 text-sm">
                        <span class="text-slate-500 font-medium">Nama Pasien</span>
                        <span class="font-bold text-slate-900 font-mono tracking-wider">{{ $maskedName ?? 'PASIEN RS' }}</span>
                    </div>

                    <div class="flex items-center justify-between py-2 border-b border-slate-100 text-sm">
                        <span class="text-slate-500 font-medium">Waktu Penerbitan</span>
                        <span class="text-slate-800">{{ $document->created_at->format('d/m/Y H:i:s') }} WIB</span>
                    </div>

                    <div class="py-2 text-xs">
                        <span class="text-slate-500 block mb-1 font-medium">Integritas Checksum (SHA-256)</span>
                        <span class="font-mono text-[11px] text-slate-700 bg-slate-100 p-2 rounded-md block break-all select-all">
                            {{ $document->file_hash ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100 bg-slate-50 p-4 rounded-xl text-xs text-slate-600 leading-relaxed flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-teal-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Sistem ini memverifikasi keaslian dokumen medis yang dicetak dari sistem informasi rumah sakit. Informasi nama pasien disamarkan untuk menjaga kerahasiaan data medis sesuai UU Perlindungan Data Pribadi.</span>
                    </div>
                </div>

                <div class="p-6 bg-slate-50 border-t border-slate-100 text-center">
                    <a href="{{ route('public.home') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800">
                        &larr; Kembali ke Beranda Rumah Sakit
                    </a>
                </div>
            </div>
        @else
            <!-- Not Found -->
            <div class="bg-white rounded-2xl border border-red-200 shadow-sm p-8 text-center">
                <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h1 class="text-xl font-extrabold text-slate-900 mb-2">DOKUMEN TIDAK DITEMUKAN</h1>
                <p class="text-sm text-slate-600 mb-6 leading-relaxed">
                    Kode dokumen <span class="font-mono font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded">{{ $documentCode }}</span> tidak tercatat dalam arsip sistem verifikasi resmi {{ \App\Models\Setting::get('hospital_name', 'SKAGATA HOSPITAL') }}.
                </p>
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs text-left mb-6">
                    <strong class="font-bold block mb-1">Perhatian Keamanan:</strong>
                    Waspadalah terhadap pemalsuan dokumen surat sakit, hasil lab, atau kuitansi pembayaran. Pastikan Anda hanya menerima dokumen resmi langsung dari petugas rumah sakit atau unduhan portal pasien.
                </div>
                <a href="{{ route('public.home') }}" class="inline-block px-5 py-2.5 rounded-lg bg-slate-900 text-white font-semibold text-xs hover:bg-slate-800 transition-colors">
                    Kembali ke Halaman Utama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
