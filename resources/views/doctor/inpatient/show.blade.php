@extends('layouts.portal')

@section('title', 'Klinis Rawat Inap ' . $admission->patient->full_name)
@section('page-title', 'Workstation Rawat Inap & Visite Dokter')

@section('content')
<div class="space-y-6" x-data="{ dischargeModalOpen: false, activeTab: 'visite' }">

    <!-- Header & Action Ribbon -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('doctor.inpatient.index') }}" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">&larr; Kembali</a>
                <span class="text-slate-300">|</span>
                <span class="font-mono font-bold text-slate-800 text-xs">{{ $admission->admission_number }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $admission->status === 'ACTIVE' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                    {{ $admission->status === 'ACTIVE' ? 'Aktif Rawat Inap' : 'Sudah Pulang' }}
                </span>
            </div>
            <h2 class="text-xl font-black text-slate-900 mt-2">{{ $admission->patient->full_name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                No. RM: <span class="font-mono font-bold text-slate-700">{{ $admission->patient->patient_number }}</span> &bull; 
                {{ $admission->bed->room->ward->name ?? '-' }} (Kamar {{ $admission->bed->room->room_number ?? '-' }}, Bed {{ $admission->bed->bed_number ?? '-' }}) &bull; 
                Kelas: <span class="font-bold text-teal-700">{{ $admission->bed->room->room_class ?? '-' }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('doctor.surgeries.create', ['patient_id' => $admission->patient_id, 'admission_id' => $admission->id]) }}" class="px-3.5 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-xl shadow-xs transition inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Rencana Operasi
            </a>

            @if($admission->status === 'ACTIVE')
                <button @click="dischargeModalOpen = true" type="button" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                    Pulangkan Pasien (Discharge)
                </button>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800 space-y-1">
            <div class="font-bold">Mohon periksa data:</div>
            @foreach($errors->all() as $err)
                <div>&bull; {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <!-- Inpatient Overview & Vital Signs Quick Banner -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs text-xs">
            <span class="text-[10px] text-slate-400 block font-bold uppercase">Tanggal Masuk</span>
            <span class="text-sm font-black font-mono text-slate-900 mt-1 block">{{ $admission->admission_date->format('d/m/Y H:i') }}</span>
            <span class="text-[11px] text-slate-500">Lama Rawat: {{ max(1, (int) $admission->admission_date->diffInDays(now())) }} hari</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs text-xs">
            <span class="text-[10px] text-slate-400 block font-bold uppercase">Dokter DPJP</span>
            <span class="text-sm font-bold text-slate-900 mt-1 block truncate">{{ $admission->doctor->user->name ?? 'DPJP' }}</span>
            <span class="text-[11px] text-teal-600 font-semibold">{{ $admission->doctor->specialization ?? 'Spesialis' }}</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs text-xs">
            <span class="text-[10px] text-slate-400 block font-bold uppercase">Asal Masuk / Penjamin</span>
            <span class="text-sm font-bold text-slate-900 mt-1 block">{{ $admission->admission_source }}</span>
            <span class="text-[11px] text-slate-500 font-medium">{{ $admission->insurance_type ?? 'UMUM' }}</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs text-xs">
            <span class="text-[10px] text-slate-400 block font-bold uppercase">Diagnosis Masuk</span>
            <span class="text-xs font-semibold text-slate-800 mt-1 block line-clamp-2">{{ $admission->diagnosis_initial }}</span>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-2 border-b border-slate-200 text-xs font-semibold">
        <button @click="activeTab = 'visite'" :class="activeTab === 'visite' ? 'border-teal-600 text-teal-700 border-b-2 font-bold' : 'text-slate-500 hover:text-slate-700'" class="pb-3 px-4 transition">
            Visite Dokter (SOAP)
        </button>
        <button @click="activeTab = 'nursing'" :class="activeTab === 'nursing' ? 'border-teal-600 text-teal-700 border-b-2 font-bold' : 'text-slate-500 hover:text-slate-700'" class="pb-3 px-4 transition">
            Observasi TTV & Perawat ({{ $admission->nursingRecords->count() }})
        </button>
        <button @click="activeTab = 'meds'" :class="activeTab === 'meds' ? 'border-teal-600 text-teal-700 border-b-2 font-bold' : 'text-slate-500 hover:text-slate-700'" class="pb-3 px-4 transition">
            Pemberian Obat ({{ $admission->inpatientMedications->count() }})
        </button>
        <button @click="activeTab = 'surgeries'" :class="activeTab === 'surgeries' ? 'border-teal-600 text-teal-700 border-b-2 font-bold' : 'text-slate-500 hover:text-slate-700'" class="pb-3 px-4 transition">
            Tindakan Bedah ({{ $admission->surgeries->count() }})
        </button>
        <button @click="activeTab = 'timeline'" :class="activeTab === 'timeline' ? 'border-teal-600 text-teal-700 border-b-2 font-bold' : 'text-slate-500 hover:text-slate-700'" class="pb-3 px-4 transition">
            Garis Waktu Perawatan (Timeline)
        </button>
    </div>

    <!-- TAB 1: VISITE DOKTER (SOAP) -->
    <div x-show="activeTab === 'visite'" class="space-y-6">

        @if($admission->status === 'ACTIVE')
            <!-- Form Input Visite SOAP -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <div class="border-b border-slate-100 pb-3 mb-5">
                    <h3 class="text-sm font-bold text-slate-900">Catatan Perkembangan Pasien Terintegrasi (CPPT / Visite SOAP)</h3>
                    <p class="text-xs text-slate-500">Catat perkembangan harian pasien rawat inap sesuai kaidah rekam medis SOAP.</p>
                </div>

                <form action="{{ route('doctor.inpatient.visit.store', $admission) }}" method="POST" class="space-y-5 text-xs">
                    @csrf

                    <!-- TTV Saat Visite -->
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100">
                        <span class="block text-[11px] font-bold text-slate-700 uppercase mb-2">Tanda Vital Saat Visite (TTV)</span>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                            <div>
                                <label class="block text-[10px] text-slate-500 font-semibold mb-1">Tekanan Darah</label>
                                <input type="text" name="vital_signs[blood_pressure]" placeholder="120/80" class="w-full text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-500 font-semibold mb-1">Nadi (x/m)</label>
                                <input type="number" name="vital_signs[heart_rate]" placeholder="80" class="w-full text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-500 font-semibold mb-1">Suhu (°C)</label>
                                <input type="number" step="0.1" name="vital_signs[temperature]" placeholder="36.5" class="w-full text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-500 font-semibold mb-1">RR (x/m)</label>
                                <input type="number" name="vital_signs[respiratory_rate]" placeholder="18" class="w-full text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 font-mono">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-500 font-semibold mb-1">SpO2 (%)</label>
                                <input type="number" name="vital_signs[oxygen_saturation]" placeholder="98" class="w-full text-xs rounded-lg border border-slate-200 px-2.5 py-1.5 font-mono">
                            </div>
                        </div>
                    </div>

                    <!-- S & O -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Subjective (Keluhan / Anamnesis) *</label>
                            <textarea name="subjective" rows="3" placeholder="Keluhan pasien hari ini, rasa nyeri, mual, mobilitas..." required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">{{ old('subjective') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Objective (Pemeriksaan Fisik & Penunjang) *</label>
                            <textarea name="objective" rows="3" placeholder="Hasil pemeriksaan fisik, luka operasi, bising usus, laboratorium..." required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">{{ old('objective') }}</textarea>
                        </div>
                    </div>

                    <!-- A & P -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Assessment (Analisis / Diagnosis Perkembangan) *</label>
                            <textarea name="assessment" rows="3" placeholder="Diagnosis kerja hari ini, perbaikan klinis..." required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">{{ old('assessment') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Plan (Rencana Pengobatan & Tindakan) *</label>
                            <textarea name="plan" rows="3" placeholder="Rencana terapi, diet, mobilisasi, rencana discharge..." required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">{{ old('plan') }}</textarea>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Instruksi Medis untuk Perawat (Doctor Orders)</label>
                        <textarea name="orders" rows="2" placeholder="Instruksi injeksi obat, ganti balut, rawat luka, jadwal kontrol..." class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">{{ old('orders') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                        <button type="submit" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-xl shadow-xs transition">
                            Simpan Catatan Visite Dokter &rarr;
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <!-- Daftar Riwayat Visite Dokter Sebelumnya -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3">Riwayat Kunjungan Visite Dokter Terdata</h3>

            @forelse($admission->doctorVisits as $visit)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs space-y-2.5">
                    <div class="flex items-center justify-between border-b border-slate-200/60 pb-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                            <span class="font-bold text-slate-900">{{ $visit->doctor->user->name ?? 'Dokter' }}</span>
                            <span class="text-slate-400">({{ $visit->doctor->specialization ?? '-' }})</span>
                        </div>
                        <span class="font-mono text-[11px] text-slate-500">{{ $visit->visit_datetime->format('d/m/Y H:i') }} WIB</span>
                    </div>

                    @if($visit->vital_signs)
                        <div class="flex flex-wrap gap-3 font-mono text-[11px] text-slate-600 bg-white p-2 rounded-lg border border-slate-200/50">
                            @if(!empty($visit->vital_signs['blood_pressure'])) <span>TD: <b>{{ $visit->vital_signs['blood_pressure'] }}</b> mmHg</span> @endif
                            @if(!empty($visit->vital_signs['heart_rate'])) <span>HR: <b>{{ $visit->vital_signs['heart_rate'] }}</b> x/m</span> @endif
                            @if(!empty($visit->vital_signs['temperature'])) <span>Suhu: <b>{{ $visit->vital_signs['temperature'] }}</b> °C</span> @endif
                            @if(!empty($visit->vital_signs['respiratory_rate'])) <span>RR: <b>{{ $visit->vital_signs['respiratory_rate'] }}</b> x/m</span> @endif
                            @if(!empty($visit->vital_signs['oxygen_saturation'])) <span>SpO2: <b>{{ $visit->vital_signs['oxygen_saturation'] }}</b> %</span> @endif
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-slate-700">
                        <div>
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">S (Subjective)</span>
                            <p class="mt-0.5">{{ $visit->subjective }}</p>
                        </div>
                        <div>
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">O (Objective)</span>
                            <p class="mt-0.5">{{ $visit->objective }}</p>
                        </div>
                        <div>
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">A (Assessment)</span>
                            <p class="mt-0.5 font-semibold text-slate-800">{{ $visit->assessment }}</p>
                        </div>
                        <div>
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">P (Plan)</span>
                            <p class="mt-0.5">{{ $visit->plan }}</p>
                        </div>
                    </div>

                    @if($visit->orders)
                        <div class="p-2.5 bg-teal-50/70 border border-teal-200 rounded-lg">
                            <span class="text-[10px] font-bold text-teal-800 uppercase block">Instruksi Medis:</span>
                            <p class="text-teal-900 font-medium mt-0.5">{{ $visit->orders }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-8 text-xs text-slate-400">Belum ada catatan visite dokter untuk admisi ini.</div>
            @endforelse
        </div>
    </div>

    <!-- TAB 2: NURSING RECORDS & TTV -->
    <div x-show="activeTab === 'nursing'" class="space-y-6" style="display: none;">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Observasi Tanda Vital (TTV) & Catatan Perawat</h3>
                <span class="text-xs text-slate-400 font-mono">{{ $admission->nursingRecords->count() }} Observasi</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                            <th class="py-3 px-4">Waktu & Shift</th>
                            <th class="py-3 px-3">TD (mmHg)</th>
                            <th class="py-3 px-3">HR</th>
                            <th class="py-3 px-3">Suhu</th>
                            <th class="py-3 px-3">RR</th>
                            <th class="py-3 px-3">SpO2</th>
                            <th class="py-3 px-3">Nyeri</th>
                            <th class="py-3 px-4">Asuhan Keperawatan</th>
                            <th class="py-3 px-3">Perawat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($admission->nursingRecords as $nr)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-4 font-mono">
                                    <span class="font-bold text-slate-800 block">{{ $nr->record_datetime->format('d/m H:i') }}</span>
                                    <span class="text-[10px] text-slate-400">Shift {{ $nr->shift }}</span>
                                </td>
                                <td class="py-3 px-3 font-mono font-semibold">{{ $nr->systolic && $nr->diastolic ? $nr->systolic . '/' . $nr->diastolic : '-' }}</td>
                                <td class="py-3 px-3 font-mono">{{ $nr->heart_rate ? $nr->heart_rate . 'x' : '-' }}</td>
                                <td class="py-3 px-3 font-mono">{{ $nr->temperature ? $nr->temperature . '°C' : '-' }}</td>
                                <td class="py-3 px-3 font-mono">{{ $nr->respiratory_rate ? $nr->respiratory_rate . 'x' : '-' }}</td>
                                <td class="py-3 px-3 font-mono">{{ $nr->oxygen_saturation ? $nr->oxygen_saturation . '%' : '-' }}</td>
                                <td class="py-3 px-3 font-mono font-semibold {{ ($nr->pain_scale ?? 0) >= 5 ? 'text-rose-600' : 'text-slate-700' }}">{{ $nr->pain_scale ?? 0 }}/10</td>
                                <td class="py-3 px-4 text-slate-700 max-w-xs truncate">{{ $nr->nursing_assessment ?? '-' }}</td>
                                <td class="py-3 px-3 text-slate-600 font-medium">{{ $nr->nurse->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-8 text-center text-slate-400">Belum ada observasi perawat tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 3: INPATIENT MEDICATIONS -->
    <div x-show="activeTab === 'meds'" class="space-y-6" style="display: none;">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Catatan Pemberian Obat Rawat Inap (Medication Administration Record)</h3>
                <span class="text-xs text-slate-400 font-mono">{{ $admission->inpatientMedications->count() }} Catatan</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold">
                            <th class="py-3 px-4">Waktu Diberikan</th>
                            <th class="py-3 px-4">Nama Obat</th>
                            <th class="py-3 px-3">Dosis Diberikan</th>
                            <th class="py-3 px-3">Rute</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-4">Petugas / Perawat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($admission->inpatientMedications as $med)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-4 font-mono font-medium text-slate-800">{{ $med->administered_at->format('d/m/Y H:i') }} WIB</td>
                                <td class="py-3 px-4 font-bold text-slate-900">{{ $med->medicine->name }}</td>
                                <td class="py-3 px-3 font-mono font-semibold text-teal-700">{{ $med->dose_given }}</td>
                                <td class="py-3 px-3 font-semibold text-slate-600">{{ $med->route }}</td>
                                <td class="py-3 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $med->status === 'GIVEN' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $med->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-slate-600">{{ $med->nurse->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">Belum ada riwayat pemberian obat rawat inap.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 4: SURGERIES -->
    <div x-show="activeTab === 'surgeries'" class="space-y-6" style="display: none;">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Tindakan Bedah Selama Rawat Inap</h3>
                <a href="{{ route('doctor.surgeries.create', ['patient_id' => $admission->patient_id, 'admission_id' => $admission->id]) }}" class="text-xs font-semibold text-purple-600 hover:underline">+ Rencana Operasi Baru</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($admission->surgeries as $surg)
                    <div class="p-4 flex items-center justify-between text-xs hover:bg-slate-50 transition">
                        <div>
                            <div class="font-bold text-slate-900 text-sm">{{ $surg->procedure_name }}</div>
                            <div class="text-slate-500 text-[11px] mt-0.5">
                                {{ $surg->surgery_number }} &bull; Dokter: {{ $surg->doctor->user->name ?? '-' }} &bull; Kamar: {{ $surg->operatingRoom->name ?? 'Belum ditentukan' }}
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $surg->status === 'COMPLETED' ? 'bg-emerald-100 text-emerald-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ $surg->status }}
                            </span>
                            <a href="{{ route('doctor.surgeries.show', $surg) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">
                                Buka Rekam Operasi &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400">Tidak ada tindakan bedah terkait admisi ini.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- TAB 5: PATIENT TIMELINE -->
    <div x-show="activeTab === 'timeline'" class="space-y-6" style="display: none;">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3 mb-5">Garis Waktu Perawatan Pasien (Unified Timeline)</h3>

            <div class="relative border-l-2 border-slate-200 ml-4 space-y-6">
                @forelse($timeline as $event)
                    <div class="relative pl-6">
                        <div class="absolute -left-2.5 top-1.5 w-5 h-5 rounded-full bg-white border-2 border-teal-600 flex items-center justify-center">
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">{{ $event['title'] }}</span>
                            <span class="font-mono text-[10px] text-slate-400">{{ $event['timestamp']->format('d M Y - H:i') }}</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-0.5">{{ $event['description'] }}</p>
                        <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded bg-slate-100 text-slate-700">
                            {{ $event['category'] }}
                        </span>
                    </div>
                @empty
                    <div class="text-xs text-slate-400">Belum ada riwayat timeline tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- DISCHARGE MODAL (RESUME MEDIS PULANG) -->
    <div x-show="dischargeModalOpen" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4" style="display: none;" x-cloak>
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4" @click.away="dischargeModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Pemulangan Pasien Rawat Inap</h3>
                    <p class="text-xs text-slate-500">Pengisian Resume Medis Pemulangan (Discharge Planning)</p>
                </div>
                <button @click="dischargeModalOpen = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>

            <form action="{{ route('doctor.inpatient.discharge', $admission) }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal & Waktu Pemulangan *</label>
                    <input type="datetime-local" name="discharge_date" value="{{ date('Y-m-d\TH:i') }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Keadaan / Kondisi Keluar RS *</label>
                    <select name="discharge_condition" required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 font-bold">
                        <option value="IMPROVED" selected>Membaik (Improved)</option>
                        <option value="HEALED">Sembuh Total (Healed)</option>
                        <option value="UNRESOLVED">Belum Sembuh (Unresolved)</option>
                        <option value="REFERRED">Dirujuk ke RS Lain (Referred)</option>
                        <option value="AGAINST_MEDICAL_ADVICE">Pulang Paksa / APS</option>
                        <option value="DECEASED">Meninggal Dunia</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Diagnosis Akhir Pemulangan (Discharge Diagnosis) *</label>
                    <textarea name="diagnosis_discharge" rows="2" placeholder="Diagnosis akhir, status pasca-operasi..." required class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">{{ old('diagnosis_discharge', $admission->diagnosis_initial) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Instruksi Perawatan di Rumah / Edukasi Pasien</label>
                    <textarea name="home_instructions" rows="3" placeholder="Aturan minum obat di rumah, batasan diet, perawatan luka, tanda bahaya..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">{{ old('home_instructions') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Kontrol Ulang</label>
                        <input type="date" name="follow_up_date" min="{{ date('Y-m-d') }}" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Dokter Kontrol</label>
                        <select name="follow_up_doctor_id" class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2">
                            @foreach($doctors as $d)
                                <option value="{{ $d->id }}" {{ $admission->doctor_id === $d->id ? 'selected' : '' }}>{{ $d->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button @click="dischargeModalOpen = false" type="button" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-white bg-rose-600 hover:bg-rose-700 font-semibold rounded-xl shadow-xs">
                        Konfirmasi Pulangkan & Terbitkan Tagihan &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
