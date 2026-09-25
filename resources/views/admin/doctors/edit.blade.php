@extends('layouts.portal')

@section('title', 'Edit Dokter - ' . $doctor->full_name)
@section('page-title', 'Edit Dokter Spesialis')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.doctors.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Dokter
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-900">Perbarui Profil Dokter: {{ $doctor->full_name }}</h2>
        </div>

        @if($errors->any())
            <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <strong class="font-bold block mb-1">Gagal Menyimpan Perubahan:</strong>
                <ul class="list-disc pl-5 space-y-1 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}" enctype="multipart/form-data" x-data="{ photoPreview: null, removePhoto: false }" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Akun Pengguna -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Informasi Akun Portal</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Lengkap & Gelar <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $doctor->full_name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="username" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Username Login <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="username" name="username" value="{{ old('username', $doctor->user->username ?? '') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Email Resmi <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $doctor->user->email ?? '') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Ganti Password (Kosongkan jika tetap)
                        </label>
                        <input type="password" id="password" name="password" minlength="8" placeholder="Kosongkan jika tidak diubah" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nomor HP / WhatsApp <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $doctor->user->phone ?? '') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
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
                            @foreach($clinics as $c)
                                <option value="{{ $c->id }}" {{ old('clinic_id', $doctor->clinic_id) == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="specialization" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Spesialisasi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="specialization" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="license_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nomor SIP <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="license_number" name="license_number" value="{{ old('license_number', $doctor->license_number) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Status Praktik <span class="text-red-500">*</span>
                        </label>
                        <select id="status" name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                            <option value="ACTIVE" {{ old('status', $doctor->status) == 'ACTIVE' ? 'selected' : '' }}>ACTIVE (Aktif Praktik)</option>
                            <option value="ON_LEAVE" {{ old('status', $doctor->status) == 'ON_LEAVE' ? 'selected' : '' }}>ON_LEAVE (Cuti)</option>
                            <option value="INACTIVE" {{ old('status', $doctor->status) == 'INACTIVE' ? 'selected' : '' }}>INACTIVE (Non-Aktif)</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="education" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Riwayat Pendidikan Kedokteran
                        </label>
                        <input type="text" id="education" name="education" value="{{ old('education', $doctor->education) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="biography" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Biografi Singkat Dokter
                        </label>
                        <textarea id="biography" name="biography" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('biography', $doctor->biography) }}</textarea>
                    </div>

                    <div class="sm:col-span-2 pt-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Foto Profil Dokter
                        </label>
                        <div class="flex items-center gap-5">
                            <div class="w-24 h-24 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden relative shrink-0 shadow-2xs">
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!photoPreview">
                                    <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->full_name }}" class="w-full h-full object-cover">
                                </template>
                            </div>
                            <div class="flex-1 space-y-2">
                                <input type="file" id="photo" name="photo" accept="image/*" @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; removePhoto = false; }; reader.readAsDataURL(file); }" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                                <p class="text-[11px] text-slate-400">Pilih foto baru untuk mengganti. Format: JPG, PNG, WEBP (maks. 2MB).</p>
                                @if($doctor->photo)
                                    <div class="pt-1">
                                        <label class="inline-flex items-center gap-2 text-xs text-rose-600 cursor-pointer">
                                            <input type="checkbox" name="remove_photo" value="1" x-model="removePhoto" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                            <span>Hapus foto saat ini dan kembali ke foto default</span>
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.doctors.index') }}" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
