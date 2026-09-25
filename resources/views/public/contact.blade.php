@extends('layouts.public')

@section('title', 'Kontak & Lokasi - ' . \App\Models\Setting::get('hospital_name', 'SKAGATA HOSPITAL'))

@section('content')
<!-- Header -->
<div class="bg-slate-900 text-white py-14 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-400 bg-teal-950/60 border border-teal-500/30 px-3 py-1 rounded-full">
                Layanan Pelanggan & Informasi
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white mt-4 mb-3">
                Hubungi Kami & Pusat Bantuan
            </h1>
            <p class="text-slate-300 text-base leading-relaxed">
                Kami siap membantu menjawab kebutuhan informasi pelayanan, jadwal klinik spesialis, rujukan pasien, serta kritik dan saran untuk perbaikan mutu.
            </p>
        </div>
    </div>
</div>

<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Contact Information Column -->
            <div class="space-y-6">
                <!-- Contact Card -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs">
                    <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Kantor Pusat & Informasi
                    </h3>

                    <div class="space-y-4 text-sm">
                        <div>
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Alamat Gedung</span>
                            <p class="text-slate-700 font-medium leading-relaxed">
                                {{ \App\Models\Setting::get('hospital_address', 'Jl. Kesehatan No. 100, Jakarta Pusat') }}
                            </p>
                        </div>

                        <div>
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Telepon Informasi (PABX)</span>
                            <p class="text-slate-800 font-mono font-semibold">
                                {{ \App\Models\Setting::get('hospital_phone', '(021) 555-0100') }}
                            </p>
                        </div>

                        <div>
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Hotline Gawat Darurat (IGD 24 Jam)</span>
                            <p class="text-red-600 font-mono font-bold text-base">
                                {{ \App\Models\Setting::get('hospital_emergency_phone', '(021) 555-0911') }}
                            </p>
                        </div>

                        <div>
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Email Resmi</span>
                            <p class="text-teal-600 font-medium">
                                {{ \App\Models\Setting::get('hospital_email', 'info@skagatahospital.com') }}
                            </p>
                        </div>

                        <div>
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Jam Operasional Poliklinik</span>
                            <p class="text-slate-700 font-medium">
                                Senin - Sabtu: 07.30 - 20.00 WIB<br>
                                <span class="text-xs text-slate-500">IGD & Rawat Inap beroperasi 24 Jam Non-Stop</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Emergency Dispatch Card -->
                <div class="bg-red-50 border border-red-200 rounded-2xl p-6">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-3 h-3 rounded-full bg-red-600 animate-ping"></span>
                        <h4 class="font-bold text-red-900 text-sm uppercase tracking-wide">Butuh Ambulans Cepat?</h4>
                    </div>
                    <p class="text-xs text-red-700 mb-4 leading-relaxed">
                        Jika Anda atau keluarga mengalami kondisi medis kritis, jangan mengisi formulir online. Segera hubungi nomor darurat kami.
                    </p>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::get('hospital_emergency_phone', '0215550911')) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold transition-colors">
                        Telepon Ambulans Sekarang
                    </a>
                </div>
            </div>

            <!-- Contact Form Column -->
            <div class="lg:col-span-2">
                <div class="bg-white border border-slate-200 rounded-2xl p-8 shadow-xs">
                    <h2 class="text-xl font-bold text-slate-900 mb-2">Kirim Pesan / Permintaan Informasi</h2>
                    <p class="text-sm text-slate-600 mb-6">Silakan lengkapi formulir di bawah ini. Staf humas kami akan merespons melalui email atau WhatsApp.</p>

                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                <strong class="font-semibold block">Pesan Berhasil Terkirim!</strong>
                                <span>{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                            <strong class="font-semibold block mb-1">Terdapat kesalahan pengisian formulir:</strong>
                            <ul class="list-disc pl-5 space-y-1 text-xs">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('public.contact.submit') }}" class="space-y-5">
                        @csrf

                        <!-- Honeypot anti-spam field -->
                        <div class="hidden" aria-hidden="true">
                            <label for="website_hp">Leave blank</label>
                            <input type="text" id="website_hp" name="website_hp" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="100" placeholder="Cth: Budi Santoso" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Alamat Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="100" placeholder="budi@example.com" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="phone" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Nomor Telepon / WhatsApp
                                </label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" maxlength="20" placeholder="081234567890" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                            </div>

                            <div>
                                <label for="subject" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Subjek Pesan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required maxlength="150" placeholder="Cth: Informasi Biaya Rawat Inap" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                Isi Pesan / Pertanyaan <span class="text-red-500">*</span>
                            </label>
                            <textarea id="message" name="message" rows="5" required maxlength="2000" placeholder="Tuliskan pertanyaan atau keluhan Anda secara detail di sini..." class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">{{ old('message') }}</textarea>
                            <p class="text-[11px] text-slate-400 mt-1">Maksimum 2.000 karakter.</p>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="px-6 py-3 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm transition-colors shadow-xs">
                                Kirim Pesan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
