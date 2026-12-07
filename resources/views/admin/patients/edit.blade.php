@extends('layouts.portal')

@section('title', 'Edit Pasien - ' . $patient->full_name)
@section('page-title', 'Edit Biodata Pasien')

@section('content')
<div class="max-w-5xl mx-auto space-y-4">
    <div>
        <a href="{{ route('admin.patients.show', $patient) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Profil Pasien
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Compact Action Header --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/60">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Perbarui Biodata: {{ $patient->full_name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Nomor Rekam Medis (RM) bersifat permanen.</p>
                </div>
                <span class="font-mono font-bold text-xs bg-slate-200 text-slate-800 px-2.5 py-1 rounded-lg shrink-0">
                    RM: {{ $patient->medical_record_number }}
                </span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.patients.show', $patient) }}" class="px-3.5 py-1.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-white transition-colors">
                    Batal
                </a>
                <button type="submit" form="patient-edit-form" class="px-4 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="m-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <strong class="font-bold block mb-1">Gagal Menyimpan:</strong>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="patient-edit-form" method="POST" action="{{ route('admin.patients.update', $patient) }}" class="p-4 sm:p-5 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nama Lengkap Pasien <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $patient->full_name) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="nik" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        NIK (16 Digit) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik', $patient->nik) }}" required maxlength="16" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="date_of_birth" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Tanggal Lahir <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="gender" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Jenis Kelamin <span class="text-red-500">*</span>
                    </label>
                    <select id="gender" name="gender" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="L" {{ old('gender', $patient->gender) == 'L' || old('gender', $patient->gender) == 'M' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $patient->gender) == 'P' || old('gender', $patient->gender) == 'F' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div>
                    <label for="blood_type" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Golongan Darah
                    </label>
                    <select id="blood_type" name="blood_type" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih --</option>
                        <option value="A" {{ old('blood_type', $patient->blood_type) == 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('blood_type', $patient->blood_type) == 'B' ? 'selected' : '' }}>B</option>
                        <option value="AB" {{ old('blood_type', $patient->blood_type) == 'AB' ? 'selected' : '' }}>AB</option>
                        <option value="O" {{ old('blood_type', $patient->blood_type) == 'O' ? 'selected' : '' }}>O</option>
                    </select>
                </div>

                <div>
                    <label for="phone" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nomor HP Pasien <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $patient->phone) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Email Akun <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $patient->user->email ?? '') }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <label for="address" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Alamat KTP / Domisili <span class="text-red-500">*</span>
                    </label>
                    <textarea id="address" name="address" rows="2" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('address', $patient->address) }}</textarea>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('admin.patients.show', $patient) }}" class="px-3.5 py-1.5 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors">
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
