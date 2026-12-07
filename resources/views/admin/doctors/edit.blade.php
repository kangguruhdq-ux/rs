@extends('layouts.portal')

@section('title', 'Edit Dokter - ' . $doctor->full_name)
@section('page-title', 'Edit Dokter Spesialis')

@section('content')
<div class="max-w-5xl mx-auto space-y-4">
    <div>
        <a href="{{ route('admin.doctors.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Dokter
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Compact Action Header --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/60">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Perbarui Profil Dokter: {{ $doctor->full_name }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi akun, spesialisasi, SIP, atau ganti foto profil dokter.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.doctors.index') }}" class="px-3.5 py-1.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-white transition-colors">
                    Batal
                </a>
                <button type="submit" form="doctor-edit-form" class="px-4 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="m-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <strong class="font-bold block mb-1">Gagal Menyimpan Perubahan:</strong>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="doctor-edit-form" method="POST" action="{{ route('admin.doctors.update', $doctor) }}" enctype="multipart/form-data" x-data="{ photoPreview: null, removePhoto: false, showPw: false }" class="p-4 sm:p-5 space-y-5">
            @csrf
            @method('PUT')

            <!-- Section 1: Akun Pengguna -->
            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-teal-700 bg-teal-50 px-3 py-1.5 rounded-lg mb-3 inline-block">1. Akun Portal Dokter</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Nama Lengkap & Gelar <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $doctor->full_name) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="username" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Username Login <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="username" name="username" value="{{ old('username', $doctor->user->username ?? '') }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="phone" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Nomor HP Pasien/WA <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $doctor->user->phone ?? '') }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Email Resmi <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $doctor->user->email ?? '') }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="password" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Ganti Password (Kosongkan jika tidak diubah)
                        </label>
                        <div class="relative">
                            <input :type="showPw ? 'text' : 'password'" id="password" name="password" minlength="8" placeholder="Kosongkan jika tetap" class="w-full pl-3 pr-10 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                            <button type="button" @click="showPw = !showPw" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition" tabindex="-1">
                                <svg x-show="!showPw" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPw" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Profil Medis -->
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-teal-700 bg-teal-50 px-3 py-1.5 rounded-lg mb-3 inline-block">2. Profil Medis & Lisensi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    <div>
                        <label for="clinic_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Poliklinik Penempatan <span class="text-red-500">*</span>
                        </label>
                        <select id="clinic_id" name="clinic_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                            @foreach($clinics as $c)
                                <option value="{{ $c->id }}" {{ old('clinic_id', $doctor->clinic_id) == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="specialization" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Spesialisasi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="specialization" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="license_number" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Nomor SIP <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="license_number" name="license_number" value="{{ old('license_number', $doctor->license_number) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Status Praktik <span class="text-red-500">*</span>
                        </label>
                        <select id="status" name="status" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                            <option value="ACTIVE" {{ old('status', $doctor->status) == 'ACTIVE' ? 'selected' : '' }}>ACTIVE (Aktif Praktik)</option>
                            <option value="ON_LEAVE" {{ old('status', $doctor->status) == 'ON_LEAVE' ? 'selected' : '' }}>ON_LEAVE (Cuti)</option>
                            <option value="INACTIVE" {{ old('status', $doctor->status) == 'INACTIVE' ? 'selected' : '' }}>INACTIVE (Non-Aktif)</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-4">
                        <label for="education" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Riwayat Pendidikan Kedokteran
                        </label>
                        <input type="text" id="education" name="education" value="{{ old('education', $doctor->education) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-2">
                        <label for="motto" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Motto / Prinsip Praktik Dokter
                        </label>
                        <input type="text" id="motto" name="motto" value="{{ old('motto', $doctor->motto) }}" placeholder="Cth: Kesembuhan dan kepuasan pasien adalah komitmen utama kami." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-2">
                        <label for="schedule_note" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Keterangan Jadwal Praktik
                        </label>
                        <input type="text" id="schedule_note" name="schedule_note" value="{{ old('schedule_note', $doctor->schedule_note ?: 'Jadwal sewaktu - waktu berubah. Info lebih lanjut silahkan hubungi bagian Pendaftaran.') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-4">
                        <label for="biography" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Biografi Singkat Dokter
                        </label>
                        <textarea id="biography" name="biography" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('biography', $doctor->biography) }}</textarea>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-4 pt-1">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Foto Profil Dokter
                        </label>
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden relative shrink-0 shadow-2xs">
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!photoPreview">
                                    <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->full_name }}" class="w-full h-full object-cover">
                                </template>
                            </div>
                            <div class="flex-1 space-y-1.5">
                                <input type="file" id="photo" name="photo" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; removePhoto = false; }; reader.readAsDataURL(file); }" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                                <p class="text-[10px] text-slate-400">Pilih foto baru untuk mengganti. Format: JPG, PNG, WEBP (maks. 2MB).</p>
                                @if($doctor->photo)
                                    <div>
                                        <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                                            <input type="checkbox" name="remove_photo" value="1" x-model="removePhoto" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                            <span>Hapus foto dan kembali ke default</span>
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('admin.doctors.index') }}" class="px-3.5 py-1.5 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
