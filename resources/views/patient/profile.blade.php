@extends('layouts.portal')

@section('title', 'Profil Pasien')
@section('page-title', 'Pengaturan Profil Pasien')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Data Diri & Rekam Medis Pasien</h2>
                <p class="text-xs text-slate-500 mt-1">Pastikan data kontak dan kontak darurat Anda selalu akurat demi keselamatan medis.</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs text-slate-400 block font-medium">Nomor Rekam Medis (RM)</span>
                <span class="font-mono font-bold text-slate-900 text-sm bg-slate-100 px-2 py-0.5 rounded">{{ $patient->medical_record_number }}</span>
            </div>
        </div>

        @if(session('success'))
            <div class="m-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <strong class="font-bold block mb-1">Terdapat kesalahan data:</strong>
                <ul class="list-disc pl-5 space-y-1 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('patient.profile.update') }}" class="p-6 sm:p-8 space-y-8">
            @csrf
            @method('PUT')

            <!-- Data Pasien Inti (Readonly Identitas Dasar) -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Identitas Dasar (Sesuai KTP)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                    <div>
                        <span class="text-slate-400 block font-medium">NIK (KTP)</span>
                        <span class="font-mono font-bold text-slate-800 text-sm">{{ $patient->nik }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-medium">Tanggal Lahir</span>
                        <span class="font-bold text-slate-800 text-sm">{{ \Carbon\Carbon::parse($patient->date_of_birth)->isoFormat('D MMMM Y') }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-medium">Golongan Darah</span>
                        <span class="font-bold text-slate-800 text-sm">{{ $patient->blood_type ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Kontak & Alamat -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Informasi Kontak & Domisili</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Alamat Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nomor Telepon / HP <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $patient->phone) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="whatsapp" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nomor WhatsApp
                        </label>
                        <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $patient->whatsapp) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="address" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Alamat Domisili Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea id="address" name="address" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('address', $patient->address) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Kontak Darurat & Alergi -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Kontak Darurat & Riwayat Alergi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label for="emergency_contact_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nama Kontak Darurat
                        </label>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}" placeholder="Cth: Siti (Istri)" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="emergency_contact_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            No. HP Kontak Darurat
                        </label>
                        <input type="tel" id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}" placeholder="08123456789" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="emergency_contact_relation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Hubungan Keluarga
                        </label>
                        <input type="text" id="emergency_contact_relation" name="emergency_contact_relation" value="{{ old('emergency_contact_relation', $patient->emergency_contact_relation) }}" placeholder="Cth: Pasangan, Orang Tua, Anak" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div class="sm:col-span-3">
                        <label for="allergy_notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Riwayat Alergi Obat / Makanan
                        </label>
                        <textarea id="allergy_notes" name="allergy_notes" rows="2" placeholder="Cth: Alergi Penisilin, Seafood..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('allergy_notes', $patient->allergy_notes) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Ganti Password -->
            <div class="pt-6 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Ganti Password (Kosongkan jika tidak diubah)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label for="current_password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Password Saat Ini
                        </label>
                        <input type="password" id="current_password" name="current_password" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="new_password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Password Baru
                        </label>
                        <input type="password" id="new_password" name="new_password" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 outline-hidden">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="px-8 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm transition-colors shadow-xs">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
