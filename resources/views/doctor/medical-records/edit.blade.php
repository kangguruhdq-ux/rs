@extends('layouts.portal')

@section('title', 'Amendemen Rekam Medis #' . $record->record_number)
@section('page-title', 'Formulir Amendemen Rekam Medis')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('doctor.medical-records.show', $record) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Batalkan & Kembali ke Resume
        </a>
    </div>

    <!-- Legal Warning Banner -->
    <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <div class="space-y-1">
            <strong class="font-bold block text-sm">Peringatan Kepatuhan Hukum Rekam Medis Elektronik (RME):</strong>
            <p class="leading-relaxed">
                Sesuai Permenkes RME, rekam medis yang telah diverifikasi bersifat permanen dan tidak dapat dihapus. Perubahan hanya diperkenankan melalui mekanisme <em>amendment</em> berjenjang. Salinan versi lama akan tetap diabadikan dalam sistem audit rumah sakit beserta nama dokter dan stempel waktu.
            </p>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <strong class="font-bold block mb-1">Gagal Menyimpan Amendemen:</strong>
            <ul class="list-disc pl-5 space-y-1 text-xs">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('doctor.medical-records.update', $record) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Mandatory Amendment Reason -->
        <div class="bg-white rounded-2xl border-2 border-amber-300 p-6 sm:p-8 shadow-xs">
            <label for="amendment_reason" class="block text-xs font-bold uppercase tracking-wider text-amber-900 mb-1.5">
                Alasan Resmi Amendemen / Ralat Medis <span class="text-red-500">*</span>
            </label>
            <textarea id="amendment_reason" name="amendment_reason" rows="2" required minlength="5" maxlength="500" placeholder="Jelaskan secara medis alasan koreksi/ralat ini (Cth: Terdapat ralat hasil penulisan tekanan darah setelah kalibrasi alat)..." class="w-full px-3.5 py-2.5 rounded-xl border border-amber-300 text-xs focus:ring-2 focus:ring-amber-500 outline-hidden">{{ old('amendment_reason') }}</textarea>
            <p class="text-[11px] text-amber-700 mt-1">Wajib diisi minimal 5 karakter untuk catatan audit integritas rekam medis.</p>
        </div>

        <!-- Vital Signs -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Tanda-Tanda Vital</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Tekanan Darah</label>
                    <input type="text" name="vital_signs[blood_pressure]" value="{{ old('vital_signs.blood_pressure', ($record->systolic_bp && $record->diastolic_bp ? "{$record->systolic_bp}/{$record->diastolic_bp}" : '')) }}" placeholder="120/80" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Detak Jantung</label>
                    <input type="number" name="vital_signs[heart_rate]" value="{{ old('vital_signs.heart_rate', $record->heart_rate) }}" placeholder="78" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Suhu Badan</label>
                    <input type="number" step="0.1" name="vital_signs[temperature]" value="{{ old('vital_signs.temperature', $record->temperature) }}" placeholder="36.5" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Laju Napas</label>
                    <input type="number" name="vital_signs[respiratory_rate]" value="{{ old('vital_signs.respiratory_rate', $record->respiratory_rate) }}" placeholder="18" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Berat Badan</label>
                    <input type="number" step="0.1" name="vital_signs[weight]" value="{{ old('vital_signs.weight', $record->weight) }}" placeholder="60" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                </div>
            </div>
        </div>

        <!-- Clinical Assessment -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Pemeriksaan Klinis</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="chief_complaint" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Keluhan Utama <span class="text-red-500">*</span>
                    </label>
                    <textarea id="chief_complaint" name="chief_complaint" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('chief_complaint', $record->subjective ?? $record->chief_complaint) }}</textarea>
                </div>

                <div>
                    <label for="physical_examination" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Pemeriksaan Fisik
                    </label>
                    <textarea id="physical_examination" name="physical_examination" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('physical_examination', $record->objective ?? $record->physical_examination) }}</textarea>
                </div>

                <div>
                    <label for="diagnosis" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Diagnosis Utama / Kerja <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="diagnosis" name="diagnosis" value="{{ old('diagnosis', $record->diagnosis) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="treatment" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Rencana Terapi
                    </label>
                    <input type="text" id="treatment" name="treatment" value="{{ old('treatment', $record->plan ?? $record->treatment) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Catatan Dokter
                    </label>
                    <input type="text" id="notes" name="notes" value="{{ old('notes', $record->notes) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="follow_up_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Jadwal Kontrol Ulang
                    </label>
                    <input type="date" id="follow_up_date" name="follow_up_date" value="{{ old('follow_up_date', $record->follow_up_date) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between pt-4">
            <a href="{{ route('doctor.medical-records.show', $record) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                Batal
            </a>
            <button type="submit" class="px-8 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-black text-sm transition-colors shadow-xs">
                Simpan Amendemen Rekam Medis
            </button>
        </div>
    </form>
</div>
@endsection
