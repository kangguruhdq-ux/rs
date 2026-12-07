@extends('layouts.public')

@section('title', 'Pendaftaran Pasien Baru')

@section('content')
<div class="py-12 px-4 sm:px-6 lg:px-8 max-w-2xl mx-auto">
    <div class="bg-white p-8 rounded-xl shadow-xs border border-slate-200">
        <div class="mb-8">
            <span class="inline-block px-2.5 py-1 bg-teal-50 border border-teal-200 text-teal-800 text-[11px] font-semibold rounded-md uppercase tracking-wider mb-2">
                Pendaftaran Pasien Online
            </span>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Formulir Rekam Medis Baru</h2>
            <p class="text-xs text-slate-500 mt-1">
                Lengkapi identitas diri Anda dengan data yang valid sesuai KTP/Identitas Resmi. Nomor Rekam Medis (RM) akan diterbitkan secara otomatis setelah verifikasi data.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            {{-- 1. IDENTITAS DASAR --}}
            <div class="space-y-4">
                <h3 class="text-xs font-bold text-teal-800 uppercase tracking-wider border-b border-teal-100 pb-2">
                    1. Identitas Kependudukan
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nama Lengkap (Sesuai KTP) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            placeholder="Contoh: Ahmad Fadillah"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                        @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="nik" class="block text-xs font-semibold text-slate-700 mb-1">
                            NIK (16 Digit Angka) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="nik" name="nik" value="{{ old('nik') }}" required maxlength="16"
                            placeholder="3171011508890001"
                            class="w-full px-3 py-2 text-sm font-mono border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                        @error('nik')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="date_of_birth" class="block text-xs font-semibold text-slate-700 mb-1">
                            Tanggal Lahir <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" required
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                        @error('date_of_birth')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label for="gender" class="block text-xs font-semibold text-slate-700 mb-1">
                                Jenis Kelamin <span class="text-rose-500">*</span>
                            </label>
                            <select id="gender" name="gender" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                                <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label for="blood_type" class="block text-xs font-semibold text-slate-700 mb-1">
                                Gol. Darah <span class="text-rose-500">*</span>
                            </label>
                            <select id="blood_type" name="blood_type" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                                <option value="UNKNOWN" {{ old('blood_type') === 'UNKNOWN' ? 'selected' : '' }}>-</option>
                                <option value="A" {{ old('blood_type') === 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ old('blood_type') === 'B' ? 'selected' : '' }}>B</option>
                                <option value="AB" {{ old('blood_type') === 'AB' ? 'selected' : '' }}>AB</option>
                                <option value="O" {{ old('blood_type') === 'O' ? 'selected' : '' }}>O</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-xs font-semibold text-slate-700 mb-1">
                        Alamat Domisili Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="address" name="address" rows="2" required
                        placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota"
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">{{ old('address') }}</textarea>
                    @error('address')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- 2. KONTAK & DARURAT --}}
            <div class="space-y-4 pt-2">
                <h3 class="text-xs font-bold text-teal-800 uppercase tracking-wider border-b border-teal-100 pb-2">
                    2. Data Kontak & Kedaruratan
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nomor Telepon/HP <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                            placeholder="081234567890"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                        @error('phone')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="whatsapp" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nomor WhatsApp (Untuk Notifikasi Antrean)
                        </label>
                        <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                            placeholder="081234567890"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                    </div>

                    <div>
                        <label for="emergency_contact_name" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nama Kontak Darurat
                        </label>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}"
                            placeholder="Keluarga / Kerabat terdekat"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label for="emergency_contact_phone" class="block text-xs font-semibold text-slate-700 mb-1">
                                No. HP Darurat
                            </label>
                            <input type="text" id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}"
                                placeholder="0812xxxxxxx"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                        </div>
                        <div>
                            <label for="emergency_contact_relation" class="block text-xs font-semibold text-slate-700 mb-1">
                                Hubungan
                            </label>
                            <input type="text" id="emergency_contact_relation" name="emergency_contact_relation" value="{{ old('emergency_contact_relation') }}"
                                placeholder="Orang Tua/Pasangan"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="allergy_notes" class="block text-xs font-semibold text-slate-700 mb-1">
                        Catatan Riwayat Alergi Obat / Makanan (Bila Ada)
                    </label>
                    <input type="text" id="allergy_notes" name="allergy_notes" value="{{ old('allergy_notes') }}"
                        placeholder="Contoh: Alergi antibiotik amoxicillin, seafood, atau tidak ada"
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                </div>
            </div>

            {{-- 3. AKUN LOGIN PORTAL --}}
            <div class="space-y-4 pt-2">
                <h3 class="text-xs font-bold text-teal-800 uppercase tracking-wider border-b border-teal-100 pb-2">
                    3. Kredensial Akun Portal Pasien
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            placeholder="nama@email.com"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                        @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="username" class="block text-xs font-semibold text-slate-700 mb-1">
                            Username Unik <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required
                            placeholder="nama_pasien"
                            class="w-full px-3 py-2 text-sm font-mono border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                        @error('username')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div x-data="{ showPass: false }">
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                            Kata Sandi (Min. 8 Karakter) <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input :type="showPass ? 'text' : 'password'" id="password" name="password" required
                                class="w-full pl-3 pr-10 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                            <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition" :title="showPass ? 'Sembunyikan Kata Sandi' : 'Tampilkan Kata Sandi'">
                                <svg x-show="!showPass" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPass" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                        @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div x-data="{ showPassConfirm: false }">
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">
                            Ulangi Kata Sandi <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input :type="showPassConfirm ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required
                                class="w-full pl-3 pr-10 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-600 focus:outline-hidden">
                            <button type="button" @click="showPassConfirm = !showPassConfirm" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition" :title="showPassConfirm ? 'Sembunyikan Kata Sandi' : 'Tampilkan Kata Sandi'">
                                <svg x-show="!showPassConfirm" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassConfirm" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('login') }}" class="text-xs text-slate-600 hover:text-teal-700">
                    &larr; Sudah memiliki akun? Masuk
                </a>
                <button type="submit" class="px-6 py-2.5 bg-teal-700 hover:bg-teal-800 text-white font-semibold text-sm rounded-lg shadow-xs transition">
                    Daftar & Terbitkan Nomor RM &rarr;
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
