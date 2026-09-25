@extends('layouts.portal')

@section('title', 'Tambah Dokter Baru')
@section('page-title', 'Tambah Dokter Spesialis')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.doctors.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Dokter
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-900">Registrasi Dokter Spesialis Baru</h2>
            <p class="text-xs text-slate-500 mt-1">Akun login portal dokter akan dibuat secara otomatis bersamaan dengan data profil klinis.</p>
        </div>

        @if($errors->any())
            <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <strong class="font-bold block mb-1">Gagal Menyimpan Dokter:</strong>
                <ul class="list-disc pl-5 space-y-1 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.doctors.store') }}" class="p-6 sm:p-8 space-y-6">
            @csrf

            <!-- Akun Pengguna -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Informasi Akun Portal</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Lengkap & Gelar <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Cth: dr. Budi Santoso, Sp.PD" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="username" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Username Login <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required placeholder="dr_budi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Email Resmi <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="dr.budi@skagatahospital.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Password Akun <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nomor HP / WhatsApp <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="081234567890" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                </div>
            </div>

            <!-- Profil Medis -->
            <div class="pt-6 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Profil Medis & Lisensi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="clinic_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Poliklinik Penempatan <span class="text-red-500">*</span>
                        </label>
                        <select id="clinic_id" name="clinic_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                            <option value="">-- Pilih Poliklinik --</option>
                            @foreach($clinics as $c)
                                <option value="{{ $c->id }}" {{ old('clinic_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="specialization" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Spesialisasi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="specialization" name="specialization" value="{{ old('specialization') }}" required placeholder="Cth: Spesialis Penyakit Dalam" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="license_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nomor SIP (Surat Izin Praktik) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="license_number" name="license_number" value="{{ old('license_number') }}" required placeholder="Cth: 503/SIP/2026" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Status Praktik <span class="text-red-500">*</span>
                        </label>
                        <select id="status" name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                            <option value="ACTIVE" {{ old('status', 'ACTIVE') == 'ACTIVE' ? 'selected' : '' }}>ACTIVE (Aktif Praktik)</option>
                            <option value="ON_LEAVE" {{ old('status') == 'ON_LEAVE' ? 'selected' : '' }}>ON_LEAVE (Cuti)</option>
                            <option value="INACTIVE" {{ old('status') == 'INACTIVE' ? 'selected' : '' }}>INACTIVE (Non-Aktif)</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="education" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Riwayat Pendidikan Kedokteran
                        </label>
                        <input type="text" id="education" name="education" value="{{ old('education') }}" placeholder="Cth: FK Universitas Indonesia, Sp.PD FKUI" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="biography" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Biografi Singkat Dokter
                        </label>
                        <textarea id="biography" name="biography" rows="3" placeholder="Profil pengalaman klinis dokter..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('biography') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.doctors.index') }}" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs">
                    Simpan Akun & Profil Dokter
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
