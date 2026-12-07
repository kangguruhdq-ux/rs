@extends('layouts.portal')

@section('title', 'Monitoring PACU ' . $surgery->surgery_number)
@section('page-title', 'Ruang Pemulihan Pasca Anestesi (PACU)')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('staff.nurse.surgeries.index') }}" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">&larr; Kembali</a>
                <span class="text-slate-300">|</span>
                <span class="font-mono font-bold text-slate-800 text-xs">{{ $surgery->surgery_number }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                    @if($surgery->status === 'COMPLETED') bg-emerald-100 text-emerald-800
                    @elseif($surgery->status === 'RECOVERY') bg-amber-100 text-amber-800 animate-pulse
                    @else bg-purple-100 text-purple-800 @endif">
                    {{ $surgery->status }}
                </span>
            </div>
            <h2 class="text-xl font-black text-slate-900 mt-2">{{ $surgery->procedure_name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pasien: <span class="font-bold text-slate-700">{{ $surgery->patient->full_name }}</span> ({{ $surgery->patient->patient_number }}) &bull; Operator: {{ $surgery->doctor->user->name ?? '-' }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800 space-y-1">
            <div class="font-bold">Periksa data PACU:</div>
            @foreach($errors->all() as $err)
                <div>&bull; {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="border-b border-slate-100 pb-3 mb-5">
            <h3 class="text-sm font-bold text-slate-900">Formulir Monitoring Pasca-Anestesi & Aldrete Score (PACU)</h3>
            <p class="text-xs text-slate-500">Evaluasi pemulihan kesadaran, kestabilan tanda vital, dan kriteria pemindahan pasien ke bangsal/ICU.</p>
        </div>

        <form action="{{ route('staff.nurse.surgeries.recovery.store', $surgery) }}" method="POST" class="space-y-5 text-xs">
            @csrf

            <!-- 1. Skor Aldrete & Status Pemulihan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Pemulihan (Recovery Status) *</label>
                    <select name="recovery_status" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-bold focus:ring-2 focus:ring-teal-500">
                        <option value="IN_PACU" {{ old('recovery_status', $surgery->recovery?->recovery_status) === 'IN_PACU' ? 'selected' : '' }}>IN PACU (Dalam Observasi Ruang Pulih)</option>
                        <option value="STABLE" {{ old('recovery_status', $surgery->recovery?->recovery_status) === 'STABLE' ? 'selected' : '' }}>STABLE (Kondisi Stabil)</option>
                        <option value="TRANSFERRED_TO_WARD" {{ old('recovery_status', $surgery->recovery?->recovery_status) === 'TRANSFERRED_TO_WARD' ? 'selected' : '' }}>TRANSFERRED TO WARD (Pindah ke Bangsal Rawat Inap)</option>
                        <option value="TRANSFERRED_TO_ICU" {{ old('recovery_status', $surgery->recovery?->recovery_status) === 'TRANSFERRED_TO_ICU' ? 'selected' : '' }}>TRANSFERRED TO ICU (Perlu Perawatan Intensif)</option>
                        <option value="DISCHARGED" {{ old('recovery_status', $surgery->recovery?->recovery_status) === 'DISCHARGED' ? 'selected' : '' }}>DISCHARGED (Pasien Pulang / One Day Care)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Skor Aldrete (0 - 10) *</label>
                    <input type="number" name="aldrete_score" value="{{ old('aldrete_score', $surgery->recovery?->aldrete_score ?? 8) }}" min="0" max="10" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono font-bold focus:ring-2 focus:ring-teal-500">
                    <span class="text-[10px] text-slate-400 mt-1 block">Pasien layak dipindahkan ke bangsal jika Skor Aldrete &ge; 8.</span>
                </div>
            </div>

            <!-- 2. Tanda Vital Saat di PACU -->
            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100">
                <span class="block text-[11px] font-bold text-slate-700 uppercase mb-2">Tanda Vital Saat di PACU</span>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">Tekanan Darah</label>
                        <input type="text" name="vital_signs[blood_pressure]" value="{{ old('vital_signs.blood_pressure', $surgery->recovery?->vital_signs['blood_pressure'] ?? '') }}" placeholder="120/80" class="w-full text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">HR (Nadi)</label>
                        <input type="number" name="vital_signs[heart_rate]" value="{{ old('vital_signs.heart_rate', $surgery->recovery?->vital_signs['heart_rate'] ?? '') }}" placeholder="80" class="w-full text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">RR (Pernapasan)</label>
                        <input type="number" name="vital_signs[respiratory_rate]" value="{{ old('vital_signs.respiratory_rate', $surgery->recovery?->vital_signs['respiratory_rate'] ?? '') }}" placeholder="18" class="w-full text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] text-slate-500 font-semibold mb-1">SpO2 (%)</label>
                        <input type="number" name="vital_signs[oxygen_saturation]" value="{{ old('vital_signs.oxygen_saturation', $surgery->recovery?->vital_signs['oxygen_saturation'] ?? '') }}" placeholder="98" class="w-full text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 font-mono">
                    </div>
                </div>
            </div>

            <!-- 3. Status Fisiologis -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Kesadaran</label>
                    <select name="consciousness_level" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                        <option value="Sadar Penuh (Compos Mentis)" {{ old('consciousness_level', $surgery->recovery?->consciousness_level) === 'Sadar Penuh (Compos Mentis)' ? 'selected' : '' }}>Sadar Penuh (Compos Mentis)</option>
                        <option value="Bangun Bila Dipanggil" {{ old('consciousness_level', $surgery->recovery?->consciousness_level) === 'Bangun Bila Dipanggil' ? 'selected' : '' }}>Bangun Bila Dipanggil</option>
                        <option value="Belum Respon" {{ old('consciousness_level', $surgery->recovery?->consciousness_level) === 'Belum Respon' ? 'selected' : '' }}>Belum Respon</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pernapasan</label>
                    <input type="text" name="respiration_status" value="{{ old('respiration_status', $surgery->recovery?->respiration_status ?? 'Dapat bernapas dalam dan batuk') }}" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Sirkulasi</label>
                    <input type="text" name="circulation_status" value="{{ old('circulation_status', $surgery->recovery?->circulation_status ?? 'Tekanan darah stabil (+/- 20% preop)') }}" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                </div>
            </div>

            <!-- 4. Kriteria Keluar & Pemindahan -->
            <div class="p-3.5 bg-teal-50/60 border border-teal-200 rounded-xl space-y-3">
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="discharge_criteria_met" id="discharge_criteria_met" value="1" {{ old('discharge_criteria_met', $surgery->recovery?->discharge_criteria_met) ? 'checked' : '' }} class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                    <label for="discharge_criteria_met" class="font-bold text-teal-900">Kriteria Pemindahan PACU Terpenuhi (Discharge Criteria Met)</label>
                </div>

                @if($activeAdmissions->isNotEmpty())
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Tautkan ke Rawat Inap Aktif Pasien</label>
                        <select name="transferred_to_admission_id" class="w-full text-xs rounded-lg border border-slate-200 px-3 py-2">
                            <option value="">-- Tidak Ditautkan --</option>
                            @foreach($activeAdmissions as $adm)
                                <option value="{{ $adm->id }}" {{ old('transferred_to_admission_id', $surgery->recovery?->transferred_to_admission_id ?? $surgery->admission_id) == $adm->id ? 'selected' : '' }}>
                                    {{ $adm->admission_number }} - {{ $adm->bed->room->ward->name }} (Bed {{ $adm->bed->bed_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Monitoring Perawat PACU</label>
                <textarea name="post_op_monitoring_notes" rows="3" placeholder="Observasi drainase, mual/muntah, infus lancar, skala nyeri..." class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">{{ old('post_op_monitoring_notes', $surgery->recovery?->post_op_monitoring_notes) }}</textarea>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <span class="text-[11px] text-slate-400">Memindahkan pasien ke bangsal akan menandai status operasi sebagai SELESAI (COMPLETED).</span>
                <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-xl shadow-xs transition">
                    Simpan Monitoring Pemulihan &rarr;
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
