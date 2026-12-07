@extends('layouts.portal')

@section('title', 'Tindakan Operasi ' . $surgery->surgery_number)
@section('page-title', 'Workstation Bedah & Rekam Operasi')

@section('content')
<div class="space-y-6">

    <!-- Header & Action Status -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('doctor.surgeries.index') }}" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">&larr; Kembali</a>
                <span class="text-slate-300">|</span>
                <span class="font-mono font-bold text-slate-800 text-sm">{{ $surgery->surgery_number }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                    @if($surgery->status === 'COMPLETED') bg-emerald-100 text-emerald-800
                    @elseif($surgery->status === 'IN_PROGRESS') bg-rose-100 text-rose-800 animate-pulse
                    @elseif($surgery->status === 'RECOVERY') bg-amber-100 text-amber-800
                    @elseif($surgery->status === 'READY') bg-teal-100 text-teal-800
                    @elseif($surgery->status === 'SCHEDULED') bg-purple-100 text-purple-800
                    @elseif($surgery->status === 'CANCELLED') bg-slate-100 text-slate-700
                    @else bg-blue-100 text-blue-800 @endif">
                    {{ $surgery->status }}
                </span>
            </div>
            <h2 class="text-xl font-black text-slate-900 mt-2">{{ $surgery->procedure_name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pasien: <span class="font-bold text-slate-700">{{ $surgery->patient->full_name }}</span> ({{ $surgery->patient->patient_number }}) &bull; Umur: {{ $surgery->patient->date_of_birth ? $surgery->patient->date_of_birth->age . ' th' : '-' }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if(in_array($surgery->status, ['REQUESTED', 'PRE_OP', 'SCHEDULED']))
                <a href="{{ route('doctor.surgeries.preop', $surgery) }}" class="px-3.5 py-2 bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200 text-xs font-semibold rounded-xl transition">
                    Checklist Pre-Op
                </a>
                <a href="{{ route('doctor.surgeries.consent', $surgery) }}" class="px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold rounded-xl transition">
                    Informed Consent
                </a>
            @endif

            @if(in_array($surgery->status, ['SCHEDULED', 'READY']))
                <form action="{{ route('doctor.surgeries.start', $surgery) }}" method="POST" onsubmit="return confirm('Mulai tindakan operasi sekarang?');" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                        Mulai Operasi &rarr;
                    </button>
                </form>
            @endif

            @if(in_array($surgery->status, ['IN_PROGRESS', 'RECOVERY', 'COMPLETED']))
                <a href="{{ route('doctor.surgeries.record', $surgery) }}" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                    {{ $surgery->record ? 'Lihat / Edit Laporan Operasi' : 'Isi Laporan Operasi' }}
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <!-- Workflow Progress Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <div class="grid grid-cols-2 md:grid-cols-6 gap-2 text-center text-xs">
            <div class="p-2 rounded-xl {{ in_array($surgery->status, ['REQUESTED', 'PRE_OP', 'SCHEDULED', 'READY', 'IN_PROGRESS', 'RECOVERY', 'COMPLETED']) ? 'bg-teal-50 text-teal-800 font-bold border border-teal-200' : 'bg-slate-50 text-slate-400' }}">
                1. Usulan (Requested)
            </div>
            <div class="p-2 rounded-xl {{ in_array($surgery->status, ['PRE_OP', 'SCHEDULED', 'READY', 'IN_PROGRESS', 'RECOVERY', 'COMPLETED']) ? 'bg-teal-50 text-teal-800 font-bold border border-teal-200' : 'bg-slate-50 text-slate-400' }}">
                2. Asesmen Pra-Bedah
            </div>
            <div class="p-2 rounded-xl {{ in_array($surgery->status, ['SCHEDULED', 'READY', 'IN_PROGRESS', 'RECOVERY', 'COMPLETED']) ? 'bg-teal-50 text-teal-800 font-bold border border-teal-200' : 'bg-slate-50 text-slate-400' }}">
                3. Terjadwal di OK
            </div>
            <div class="p-2 rounded-xl {{ in_array($surgery->status, ['IN_PROGRESS', 'RECOVERY', 'COMPLETED']) ? 'bg-rose-50 text-rose-800 font-bold border border-rose-200' : 'bg-slate-50 text-slate-400' }}">
                4. Tindakan Operasi
            </div>
            <div class="p-2 rounded-xl {{ in_array($surgery->status, ['RECOVERY', 'COMPLETED']) ? 'bg-amber-50 text-amber-800 font-bold border border-amber-200' : 'bg-slate-50 text-slate-400' }}">
                5. Pemulihan PACU
            </div>
            <div class="p-2 rounded-xl {{ $surgery->status === 'COMPLETED' ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200' : 'bg-slate-50 text-slate-400' }}">
                6. Selesai
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Clinical Specs & Patient Info -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3 text-xs">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Klinis & Diagnostik</h3>

                <div>
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Diagnosis Utama</span>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $surgery->diagnosis }}</p>
                </div>

                @if($surgery->indication)
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Indikasi Operasi</span>
                        <p class="text-slate-600 mt-0.5">{{ $surgery->indication }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Kategori</span>
                        <span class="font-semibold text-slate-700">{{ $surgery->procedure_category }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Prioritas</span>
                        <span class="font-semibold {{ $surgery->priority === 'EMERGENCY' ? 'text-rose-600' : 'text-slate-700' }}">{{ $surgery->priority }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Rencana Anestesi</span>
                        <span class="font-semibold text-slate-700">{{ $surgery->anesthesia_type }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Estimasi Waktu</span>
                        <span class="font-mono text-slate-700">{{ $surgery->estimated_duration_minutes }} menit</span>
                    </div>
                </div>
            </div>

            <!-- Pre-Op Verification Status Card -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs text-xs space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h3 class="text-sm font-bold text-slate-900">Status Kelayakan Pra-Bedah</h3>
                    <a href="{{ route('doctor.surgeries.preop', $surgery) }}" class="text-[11px] font-semibold text-teal-600 hover:underline">Edit Checklist &rarr;</a>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Status Kesiapan:</span>
                        <span class="font-bold {{ $surgery->preop?->readiness_status === 'CLEARED' ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $surgery->preop?->readiness_status ?? 'NOT_READY' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Puasa Dikonfirmasi:</span>
                        <span class="font-medium {{ $surgery->preop?->is_fasting_confirmed ? 'text-emerald-600' : 'text-slate-400' }}">
                            {{ $surgery->preop?->is_fasting_confirmed ? 'Ya (' . $surgery->preop->fasting_hours . ' jam)' : 'Belum' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Site Marking Selesai:</span>
                        <span class="font-medium {{ $surgery->preop?->is_surgical_site_marked ? 'text-emerald-600' : 'text-slate-400' }}">
                            {{ $surgery->preop?->is_surgical_site_marked ? 'Sudah Ditandai' : 'Belum' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Informed Consent:</span>
                        <span class="font-medium {{ $surgery->consent?->consent_status === 'ACCEPTED' ? 'text-emerald-600' : 'text-slate-400' }}">
                            {{ $surgery->consent?->consent_status ?? 'PENDING' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Cancel Surgery Section if not yet in progress -->
            @if(in_array($surgery->status, ['REQUESTED', 'PRE_OP', 'SCHEDULED', 'READY']))
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs text-xs space-y-3">
                    <h3 class="text-sm font-bold text-rose-700">Batalkan Rencana Operasi</h3>
                    <p class="text-slate-500 text-[11px]">Jika kondisi pasien tidak memungkinkan atau atas permintaan medis.</p>
                    <form action="{{ route('doctor.surgeries.cancel', $surgery) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan operasi ini?');">
                        @csrf
                        <input type="text" name="cancellation_reason" placeholder="Alasan pembatalan operasi..." required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 mb-2">
                        <button type="submit" class="w-full py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-semibold rounded-xl text-xs transition">
                            Konfirmasi Batalkan Operasi
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Right: Operative Record & Post-Op Recovery -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Operative Record Section (Laporan Operasi) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Laporan Operasi (Operative Report)</h3>
                        <p class="text-xs text-slate-500">Dokumentasi resmi prosedur tindakan yang dilakukan oleh dokter bedah.</p>
                    </div>
                    @if($surgery->record)
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                            Terdokumentasi
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-600">
                            Belum Ada Laporan
                        </span>
                    @endif
                </div>

                @if($surgery->record)
                    <div class="space-y-4 text-xs">
                        <div class="grid grid-cols-2 gap-4 p-3 bg-slate-50 rounded-xl">
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">Waktu Mulai Aktual</span>
                                <span class="font-mono font-bold text-slate-800">{{ $surgery->record->actual_start_time->format('d/m/Y H:i') }} WIB</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">Waktu Selesai Aktual</span>
                                <span class="font-mono font-bold text-slate-800">{{ $surgery->record->actual_end_time->format('d/m/Y H:i') }} WIB</span>
                            </div>
                        </div>

                        <div>
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Tindakan yang Dilakukan</span>
                            <p class="font-bold text-slate-900 mt-1">{{ $surgery->record->procedure_performed }}</p>
                        </div>

                        @if($surgery->record->findings)
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">Temuan Intra-Operatif</span>
                                <p class="text-slate-700 mt-1 whitespace-pre-line">{{ $surgery->record->findings }}</p>
                            </div>
                        @endif

                        @if($surgery->record->procedure_notes)
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">Uraian / Langkah Pembedahan</span>
                                <p class="text-slate-700 mt-1 whitespace-pre-line bg-slate-50 p-3 rounded-xl border border-slate-100 font-mono text-[11px]">{{ $surgery->record->procedure_notes }}</p>
                            </div>
                        @endif

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">Perdarahan (Blood Loss)</span>
                                <span class="font-mono font-bold text-slate-800">{{ $surgery->record->estimated_blood_loss_ml }} mL</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">Spesimen PA</span>
                                <span class="font-medium text-slate-700">{{ $surgery->record->specimen_info ?? 'Tidak ada' }}</span>
                            </div>
                        </div>

                        @if($surgery->record->post_op_instructions)
                            <div class="p-3 bg-amber-50/70 border border-amber-200 rounded-xl">
                                <span class="text-amber-800 block text-[10px] font-bold uppercase">Instruksi Pasca-Bedah Dokter</span>
                                <p class="text-amber-900 font-medium mt-1">{{ $surgery->record->post_op_instructions }}</p>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-xs text-slate-400">Laporan operasi belum diisi. Jika operasi telah dimulai/selesai, klik tombol di bawah untuk membuat laporan operasi.</p>
                        @if(in_array($surgery->status, ['IN_PROGRESS', 'RECOVERY']))
                            <a href="{{ route('doctor.surgeries.record', $surgery) }}" class="inline-flex items-center gap-2 px-4 py-2 mt-3 bg-purple-600 hover:bg-purple-700 text-white font-semibold text-xs rounded-xl shadow-xs transition">
                                Isi Laporan Operasi Sekarang &rarr;
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <!-- PACU Post-Operative Recovery Monitoring -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Monitoring Pemulihan (PACU / Ruang Pulih)</h3>
                        <p class="text-xs text-slate-500">Skor Aldrete, kestabilan tanda vital, dan pemindahan ke rawat inap.</p>
                    </div>
                    @if($surgery->recovery)
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-teal-100 text-teal-800">
                            {{ $surgery->recovery->recovery_status }}
                        </span>
                    @endif
                </div>

                @if($surgery->recovery)
                    <div class="space-y-4 text-xs">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div class="p-3 bg-slate-50 rounded-xl text-center">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">Aldrete Score</span>
                                <span class="text-xl font-black font-mono {{ ($surgery->recovery->aldrete_score ?? 0) >= 8 ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $surgery->recovery->aldrete_score ?? '-' }}/10
                                </span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl text-center">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">Kesadaran</span>
                                <span class="text-xs font-bold text-slate-800 block mt-1">
                                    {{ $surgery->recovery->consciousness_level ?? '-' }}
                                </span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl text-center">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">Respirasi</span>
                                <span class="text-xs font-bold text-slate-800 block mt-1">
                                    {{ $surgery->recovery->respiration_status ?? '-' }}
                                </span>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl text-center">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">Kriteria Keluar PACU</span>
                                <span class="text-xs font-bold {{ $surgery->recovery->discharge_criteria_met ? 'text-emerald-600' : 'text-slate-400' }} block mt-1">
                                    {{ $surgery->recovery->discharge_criteria_met ? 'Terpenuhi' : 'Observasi' }}
                                </span>
                            </div>
                        </div>

                        @if($surgery->recovery->post_op_monitoring_notes)
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">Catatan Monitoring Perawat PACU</span>
                                <p class="text-slate-700 mt-1">{{ $surgery->recovery->post_op_monitoring_notes }}</p>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center py-6 text-xs text-slate-400">
                        Pasien belum masuk ruang pemulihan PACU.
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
