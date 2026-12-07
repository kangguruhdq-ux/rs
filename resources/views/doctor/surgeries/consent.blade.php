@extends('layouts.portal')

@section('title', 'Persetujuan Tindakan Medis (Informed Consent)')
@section('page-title', 'Persetujuan Tindakan Kedokteran (Informed Consent)')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('doctor.surgeries.show', $surgery) }}" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">&larr; Kembali</a>
                <span class="text-slate-300">|</span>
                <span class="font-mono font-bold text-slate-800 text-xs">{{ $surgery->surgery_number }}</span>
            </div>
            <h2 class="text-xl font-black text-slate-900 mt-1">Formulir Persetujuan Tindakan Bedah</h2>
            <p class="text-xs text-slate-500">Pasien: <span class="font-bold text-slate-700">{{ $surgery->patient->full_name }}</span> &bull; Tindakan: {{ $surgery->procedure_name }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <form action="{{ route('doctor.surgeries.consent.store', $surgery) }}" method="POST" class="space-y-5 text-xs">
            @csrf

            <!-- Informed Consent Statements -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 space-y-2.5">
                <h4 class="font-bold text-slate-800">Edukasi & Penjelasan Medis</h4>
                <div class="flex items-start gap-2">
                    <input type="checkbox" name="risks_explained" id="risks_explained" value="1" {{ old('risks_explained', $surgery->consent?->risks_explained ?? true) ? 'checked' : '' }} class="mt-0.5 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                    <label for="risks_explained" class="text-slate-700">Telah dijelaskan secara lengkap mengenai indikasi, tata cara tindakan, risiko pembedahan, dan komplikasi potensial.</label>
                </div>
                <div class="flex items-start gap-2">
                    <input type="checkbox" name="alternatives_explained" id="alternatives_explained" value="1" {{ old('alternatives_explained', $surgery->consent?->alternatives_explained ?? true) ? 'checked' : '' }} class="mt-0.5 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                    <label for="alternatives_explained" class="text-slate-700">Telah dijelaskan mengenai alternatif terapi atau tindakan medis lain beserta konsekuensinya.</label>
                </div>
            </div>

            <!-- Identitas Pemberi Persetujuan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pemberi Persetujuan *</label>
                    <input type="text" name="consenting_person_name" value="{{ old('consenting_person_name', $surgery->consent?->consenting_person_name ?? $surgery->patient->full_name) }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Hubungan dengan Pasien *</label>
                    <select name="consenting_person_relation" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5">
                        <option value="Diri Sendiri" {{ old('consenting_person_relation', $surgery->consent?->consenting_person_relation) === 'Diri Sendiri' ? 'selected' : '' }}>Diri Sendiri</option>
                        <option value="Suami" {{ old('consenting_person_relation', $surgery->consent?->consenting_person_relation) === 'Suami' ? 'selected' : '' }}>Suami</option>
                        <option value="Istri" {{ old('consenting_person_relation', $surgery->consent?->consenting_person_relation) === 'Istri' ? 'selected' : '' }}>Istri</option>
                        <option value="Orang Tua" {{ old('consenting_person_relation', $surgery->consent?->consenting_person_relation) === 'Orang Tua' ? 'selected' : '' }}>Orang Tua</option>
                        <option value="Anak" {{ old('consenting_person_relation', $surgery->consent?->consenting_person_relation) === 'Anak' ? 'selected' : '' }}>Anak</option>
                        <option value="Keluarga / Wali" {{ old('consenting_person_relation', $surgery->consent?->consenting_person_relation) === 'Keluarga / Wali' ? 'selected' : '' }}>Keluarga / Wali</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">NIK / No. KTP Pemberi Persetujuan</label>
                    <input type="text" name="consenting_person_id_number" value="{{ old('consenting_person_id_number', $surgery->consent?->consenting_person_id_number ?? $surgery->patient->nik) }}" class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Waktu Persetujuan Diberikan *</label>
                    <input type="datetime-local" name="consent_datetime" value="{{ old('consent_datetime', $surgery->consent?->consent_datetime ? $surgery->consent->consent_datetime->format('Y-m-d\TH:i') : date('Y-m-d\TH:i')) }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono">
                </div>
            </div>

            <!-- Saksi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Saksi (Keluarga / Petugas RS)</label>
                    <input type="text" name="witness_name" value="{{ old('witness_name', $surgery->consent?->witness_name) }}" placeholder="Nama saksi" class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Hubungan Saksi</label>
                    <input type="text" name="witness_relation" value="{{ old('witness_relation', $surgery->consent?->witness_relation) }}" placeholder="Contoh: Keluarga / Perawat Ruangan" class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5">
                </div>
            </div>

            <!-- Keputusan Persetujuan -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keputusan Persetujuan Tindakan *</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="consent_status" value="ACCEPTED" {{ old('consent_status', $surgery->consent?->consent_status ?? 'ACCEPTED') === 'ACCEPTED' ? 'checked' : '' }} class="text-teal-600 focus:ring-teal-500">
                        <div>
                            <span class="font-bold text-slate-900 block">SETUJU (Accepted)</span>
                            <span class="text-[11px] text-slate-500">Memberikan izin penuh untuk tindakan operasi</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="consent_status" value="DECLINED" {{ old('consent_status', $surgery->consent?->consent_status) === 'DECLINED' ? 'checked' : '' }} class="text-rose-600 focus:ring-rose-500">
                        <div>
                            <span class="font-bold text-rose-700 block">MENOLAK (Declined)</span>
                            <span class="text-[11px] text-slate-500">Menolak pelaksanaan tindakan operasi</span>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                <textarea name="notes" rows="2" placeholder="Catatan persetujuan khusus atau permintaan keluarga..." class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5">{{ old('notes', $surgery->consent?->notes) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('doctor.surgeries.show', $surgery) }}" class="px-5 py-2 text-slate-600 hover:bg-slate-100 rounded-xl">Batal</a>
                <button type="submit" class="px-6 py-2.5 text-white bg-teal-600 hover:bg-teal-700 font-semibold rounded-xl shadow-xs transition">
                    Simpan Persetujuan Tindakan &rarr;
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
