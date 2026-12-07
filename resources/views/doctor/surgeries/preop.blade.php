@extends('layouts.portal')

@section('title', 'Asesmen & Checklist Pra-Bedah')
@section('page-title', 'Checklist Keselamatan Pasien Pra-Operasi')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('doctor.surgeries.show', $surgery) }}" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">&larr; Workstation Operasi</a>
                <span class="text-slate-300">|</span>
                <span class="font-mono font-bold text-slate-800 text-xs">{{ $surgery->surgery_number }}</span>
            </div>
            <h2 class="text-xl font-black text-slate-900 mt-1">Checklist & Asesmen Pra-Bedah (Pre-Op Safety)</h2>
            <p class="text-xs text-slate-500">Pasien: <span class="font-bold text-slate-700">{{ $surgery->patient->full_name }}</span> &bull; Prosedur: {{ $surgery->procedure_name }}</p>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800 space-y-1">
            @foreach($errors->all() as $err)
                <div>&bull; {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <form action="{{ route('doctor.surgeries.preop.store', $surgery) }}" method="POST" class="space-y-6 text-xs">
            @csrf

            <!-- 1. Riwayat & Alergi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Riwayat Alergi (Obat/Latex/Makanan)</label>
                    <textarea name="allergies" rows="2" placeholder="Tulis alergi obat, makanan, atau bahan anestesi..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">{{ old('allergies', $surgery->preop?->allergies) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pengobatan yang Sedang Dikonsumsi</label>
                    <textarea name="current_medication" rows="2" placeholder="Pengencer darah, antihipertensi, antidiabetes..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">{{ old('current_medication', $surgery->preop?->current_medication) }}</textarea>
                </div>
            </div>

            <!-- 2. Pemeriksaan Penunjang -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pemeriksaan Fisik Khusus / Airway</label>
                    <textarea name="relevant_examination" rows="2" placeholder="Mallampati score, leher pendek, gigi goyang..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">{{ old('relevant_examination', $surgery->preop?->relevant_examination) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ringkasan Hasil Laboratorium</label>
                    <textarea name="lab_results_summary" rows="2" placeholder="Hb, Leukosit, Trombosit, PT/APTT, SGOT/SGPT..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">{{ old('lab_results_summary', $surgery->preop?->lab_results_summary) }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ringkasan Hasil Radiologi / EKG</label>
                    <textarea name="radiology_results_summary" rows="2" placeholder="Rontgen Thorax, CT-Scan, USG, EKG sinus..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">{{ old('radiology_results_summary', $surgery->preop?->radiology_results_summary) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Asesmen & Rekomendasi Anestesi</label>
                    <textarea name="anesthesia_assessment" rows="2" placeholder="ASA score I/II/III/IV, toleransi tindakan bedah..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">{{ old('anesthesia_assessment', $surgery->preop?->anesthesia_assessment) }}</textarea>
                </div>
            </div>

            <!-- 3. WHO Surgical Safety Checklist Elements -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 space-y-3">
                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Verifikasi Keselamatan Bedah Pasien (Surgical Checklist)</h4>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200">
                        <input type="checkbox" name="is_fasting_confirmed" id="is_fasting_confirmed" value="1" {{ old('is_fasting_confirmed', $surgery->preop?->is_fasting_confirmed) ? 'checked' : '' }} class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        <label for="is_fasting_confirmed" class="font-medium text-slate-700">Puasa Pasien Telah Dikonfirmasi</label>
                    </div>

                    <div class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200">
                        <label class="text-slate-600 shrink-0 font-medium">Lama Puasa:</label>
                        <input type="number" name="fasting_hours" value="{{ old('fasting_hours', $surgery->preop?->fasting_hours ?? 8) }}" min="0" max="48" class="w-20 text-xs rounded border border-slate-200 px-2 py-1 font-mono">
                        <span class="text-slate-500">Jam</span>
                    </div>

                    <div class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200">
                        <input type="checkbox" name="is_surgical_site_marked" id="is_surgical_site_marked" value="1" {{ old('is_surgical_site_marked', $surgery->preop?->is_surgical_site_marked) ? 'checked' : '' }} class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        <label for="is_surgical_site_marked" class="font-medium text-slate-700">Penandaan Lokasi Operasi (Site Marking)</label>
                    </div>

                    <div class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200">
                        <input type="checkbox" name="is_consent_verified" id="is_consent_verified" value="1" {{ old('is_consent_verified', $surgery->preop?->is_consent_verified) ? 'checked' : '' }} class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        <label for="is_consent_verified" class="font-medium text-slate-700">Persetujuan Tindakan (Consent) Terverifikasi</label>
                    </div>

                    <div class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200">
                        <input type="checkbox" name="is_blood_prepared" id="is_blood_prepared" value="1" {{ old('is_blood_prepared', $surgery->preop?->is_blood_prepared) ? 'checked' : '' }} class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        <label for="is_blood_prepared" class="font-medium text-slate-700">Kesiapan Darah Transfusi</label>
                    </div>

                    <div class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200">
                        <label class="text-slate-600 shrink-0 font-medium">Golongan & Crossmatch:</label>
                        <input type="text" name="blood_type_and_crossmatch" value="{{ old('blood_type_and_crossmatch', $surgery->preop?->blood_type_and_crossmatch) }}" placeholder="Contoh: Gol O+ (2 Labu PRC)" class="w-full text-xs rounded border border-slate-200 px-2 py-1">
                    </div>
                </div>
            </div>

            <!-- 4. Status Kelayakan Bedah (Clearance) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Kesiapan Operasi *</label>
                    <select name="readiness_status" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-bold focus:ring-2 focus:ring-teal-500">
                        <option value="NOT_READY" {{ old('readiness_status', $surgery->preop?->readiness_status) === 'NOT_READY' ? 'selected' : '' }}>NOT READY (Belum Siap)</option>
                        <option value="PENDING_CLEARANCE" {{ old('readiness_status', $surgery->preop?->readiness_status) === 'PENDING_CLEARANCE' ? 'selected' : '' }}>PENDING CLEARANCE (Menunggu Hasil Lab/Radiologi)</option>
                        <option value="READY" {{ old('readiness_status', $surgery->preop?->readiness_status) === 'READY' ? 'selected' : '' }}>READY (Siap Pelaksanaan)</option>
                        <option value="CLEARED" {{ old('readiness_status', $surgery->preop?->readiness_status) === 'CLEARED' ? 'selected' : '' }}>CLEARED (Disetujui Layak Bedah & Anestesi)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan Pra-Bedah</label>
                    <textarea name="preop_notes" rows="2" placeholder="Instruksi tambahan premedikasi atau persiapan kamar..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">{{ old('preop_notes', $surgery->preop?->preop_notes) }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('doctor.surgeries.show', $surgery) }}" class="px-5 py-2 text-slate-600 hover:bg-slate-100 rounded-xl">Batal</a>
                <button type="submit" class="px-6 py-2.5 text-white bg-teal-600 hover:bg-teal-700 font-semibold rounded-xl shadow-xs transition">
                    Simpan Asesmen Pra-Bedah &rarr;
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
