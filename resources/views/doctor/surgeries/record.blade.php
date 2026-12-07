@extends('layouts.portal')

@section('title', 'Laporan Operasi Digital')
@section('page-title', 'Pencatatan Laporan Operasi (Operative Report)')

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
            <h2 class="text-xl font-black text-slate-900 mt-1">Laporan Operasi & Dokumentasi Pembedahan</h2>
            <p class="text-xs text-slate-500">Pasien: <span class="font-bold text-slate-700">{{ $surgery->patient->full_name }}</span> &bull; Operator: {{ $surgery->doctor->user->name ?? 'Dokter' }}</p>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800 space-y-1">
            <div class="font-bold">Mohon lengkapi isian laporan:</div>
            @foreach($errors->all() as $err)
                <div>&bull; {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <form action="{{ route('doctor.surgeries.record.store', $surgery) }}" method="POST" class="space-y-6 text-xs">
            @csrf

            <!-- 1. Waktu Pelaksanaan Aktual -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Waktu Mulai Tindakan Operasi *</label>
                    <input type="datetime-local" name="actual_start_time" value="{{ old('actual_start_time', $surgery->record?->actual_start_time ? $surgery->record->actual_start_time->format('Y-m-d\TH:i') : ($surgery->scheduled_start_time ? $surgery->scheduled_start_time->format('Y-m-d\TH:i') : date('Y-m-d\TH:i'))) }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Waktu Selesai Tindakan Operasi *</label>
                    <input type="datetime-local" name="actual_end_time" value="{{ old('actual_end_time', $surgery->record?->actual_end_time ? $surgery->record->actual_end_time->format('Y-m-d\TH:i') : date('Y-m-d\TH:i')) }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <!-- 2. Tindakan yang Dilakukan -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tindakan / Prosedur yang Dilakukan *</label>
                <input type="text" name="procedure_performed" value="{{ old('procedure_performed', $surgery->record?->procedure_performed ?? $surgery->procedure_name) }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-bold focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- 3. Temuan Intra-Operasi -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Temuan Intra-Operatif</label>
                <textarea name="findings" rows="3" placeholder="Deskripsikan jaringan, cairan, atau organ yang ditemukan selama operasi..." class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-purple-500">{{ old('findings', $surgery->record?->findings) }}</textarea>
            </div>

            <!-- 4. Uraian Langkah Operasi -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Uraian / Langkah-langkah Operasi (Procedure Notes)</label>
                <textarea name="procedure_notes" rows="6" placeholder="1. Pasien diposisikan supine di bawah GA...
2. Dilakukan insisi kulit dan preparasi...
3. Identifikasi dan ligasi pembuluh darah...
4. Penutupan luka operasi lapis demi lapis..." class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono leading-relaxed focus:ring-2 focus:ring-purple-500">{{ old('procedure_notes', $surgery->record?->procedure_notes) }}</textarea>
            </div>

            <!-- 5. Komplikasi, Darah, Spesimen -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah Perdarahan (mL) *</label>
                    <input type="number" name="estimated_blood_loss_ml" value="{{ old('estimated_blood_loss_ml', $surgery->record?->estimated_blood_loss_ml ?? 50) }}" min="0" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Spesimen Dikirim ke PA</label>
                    <input type="text" name="specimen_info" value="{{ old('specimen_info', $surgery->record?->specimen_info) }}" placeholder="Contoh: Jaringan appendix, tumor gaster..." class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pemasangan Drain / Implant</label>
                    <input type="text" name="drain_info" value="{{ old('drain_info', $surgery->record?->drain_info) }}" placeholder="Contoh: Redon drain subfascia..." class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Komplikasi Intra-Operasi (Jika Ada)</label>
                <input type="text" name="complications" value="{{ old('complications', $surgery->record?->complications) }}" placeholder="Contoh: Tidak ada komplikasi intra-bedah..." class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5">
            </div>

            <!-- 6. Instruksi Pasca-Bedah -->
            <div class="p-4 bg-purple-50/70 border border-purple-200 rounded-xl space-y-2">
                <label class="block text-xs font-bold text-purple-900">Instruksi Medis Pasca-Bedah (Post-Op Orders)</label>
                <textarea name="post_op_instructions" rows="3" placeholder="1. Puasa s/d bising usus positif (+)...
2. Infus RL 20 tpm...
3. Analgetik IV sesuai advis anestesi...
4. Awasi tanda vital dan perdarahan per drain tiap 30 menit..." class="w-full text-xs rounded-xl border border-purple-200 px-3.5 py-2.5 focus:ring-2 focus:ring-purple-500">{{ old('post_op_instructions', $surgery->record?->post_op_instructions) }}</textarea>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <span class="text-[11px] text-slate-400">Menyimpan laporan operasi akan memindahkan status pasien ke ruang pemulihan PACU.</span>
                <div class="flex items-center gap-3">
                    <a href="{{ route('doctor.surgeries.show', $surgery) }}" class="px-5 py-2 text-slate-600 hover:bg-slate-100 rounded-xl">Batal</a>
                    <button type="submit" class="px-6 py-2.5 text-white bg-purple-600 hover:bg-purple-700 font-semibold rounded-xl shadow-xs transition">
                        Simpan Laporan Operasi &rarr;
                    </button>
                </div>
            </div>
        </form>
    </div>

</div>
@endsection
