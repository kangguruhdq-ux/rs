@extends('layouts.portal')

@section('title', 'Ruang Konsultasi Medis - ' . $appointment->patient->full_name)
@section('page-title', 'Workstation Konsultasi Pasien')

@section('content')
<div class="space-y-6" x-data="consultationWorkstation({{ Js::from($medicines) }})">
    <!-- Patient Context Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-teal-50 border border-teal-100 text-teal-700 flex items-center justify-center font-bold text-xl shrink-0">
                {{ mb_substr($appointment->patient->full_name, 0, 2) }}
            </div>
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-bold text-slate-900">{{ $appointment->patient->full_name }}</h2>
                    <span class="px-2 py-0.5 rounded text-xs font-mono font-bold bg-slate-100 text-slate-700">
                        {{ $appointment->patient->medical_record_number }}
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 mt-1">
                    <span>Usia: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($appointment->patient->date_of_birth)->age }} Tahun</strong></span>
                    <span>&bull;</span>
                    <span>Golongan Darah: <strong class="text-slate-800">{{ $appointment->patient->blood_type ?? '-' }}</strong></span>
                    <span>&bull;</span>
                    <span>Penjamin: <strong class="text-slate-800">{{ $appointment->payment_type }}</strong></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <div class="bg-teal-50 border border-teal-200 px-4 py-2 rounded-xl text-center">
                <span class="text-[10px] uppercase font-bold text-teal-700 block">Antrean</span>
                <span class="text-xl font-black font-mono text-teal-900">#{{ $appointment->queue_number }}</span>
            </div>
            <button type="button" @click="showHistory = !showHistory" class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span x-text="showHistory ? 'Tutup Riwayat RM' : 'Lihat Riwayat RM'"></span>
            </button>
        </div>
    </div>

    <!-- Allergy Warning -->
    @if($appointment->patient->allergy_notes)
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs flex items-center gap-3">
            <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div>
                <strong>PERHATIAN ALERGI PASIEN:</strong> {{ $appointment->patient->allergy_notes }}
            </div>
        </div>
    @endif

    <!-- History Drawer / Accordion -->
    <div x-show="showHistory" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4" style="display: none;">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">5 Kunjungan Terakhir Pasien</h3>
        @if($patientHistory->isNotEmpty())
            <div class="space-y-3">
                @foreach($patientHistory as $h)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($h->visit_date)->isoFormat('D MMMM Y') }} &bull; dr. {{ $h->doctor->full_name }}</span>
                            <span class="font-mono text-slate-500">{{ $h->record_number }}</span>
                        </div>
                        <p class="font-semibold text-teal-700">Diagnosis: {{ $h->diagnosis }}</p>
                        @if($h->treatment)
                            <p class="text-slate-600 mt-1">Terapi: {{ $h->treatment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Pasien baru, belum memiliki riwayat rekam medis terdahulu.</p>
        @endif
    </div>

    <!-- Error Alerts -->
    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <strong class="font-bold block mb-1">Terjadi kesalahan validasi:</strong>
            <ul class="list-disc pl-5 space-y-1 text-xs">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Clinical Form -->
    <form method="POST" action="{{ route('doctor.appointments.consult.store', $appointment) }}" class="space-y-6">
        @csrf

        <!-- 1. Tanda-Tanda Vital (Vitals) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                1. Tanda-Tanda Vital (Vital Signs)
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Tekanan Darah (TD)</label>
                    <div class="relative">
                        <input type="text" name="vital_signs[blood_pressure]" value="{{ old('vital_signs.blood_pressure', '120/80') }}" placeholder="120/80" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                        <span class="absolute right-2.5 top-2 text-[10px] text-slate-400 font-mono">mmHg</span>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Detak Jantung (HR)</label>
                    <div class="relative">
                        <input type="number" name="vital_signs[heart_rate]" value="{{ old('vital_signs.heart_rate', 78) }}" placeholder="78" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                        <span class="absolute right-2.5 top-2 text-[10px] text-slate-400 font-mono">bpm</span>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Suhu Badan (T)</label>
                    <div class="relative">
                        <input type="number" step="0.1" name="vital_signs[temperature]" value="{{ old('vital_signs.temperature', 36.6) }}" placeholder="36.5" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                        <span class="absolute right-2.5 top-2 text-[10px] text-slate-400 font-mono">&deg;C</span>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Laju Napas (RR)</label>
                    <div class="relative">
                        <input type="number" name="vital_signs[respiratory_rate]" value="{{ old('vital_signs.respiratory_rate', 18) }}" placeholder="18" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                        <span class="absolute right-2.5 top-2 text-[10px] text-slate-400 font-mono">x/mnt</span>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Berat Badan (BB)</label>
                    <div class="relative">
                        <input type="number" step="0.1" name="vital_signs[weight]" value="{{ old('vital_signs.weight', 62) }}" placeholder="60" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                        <span class="absolute right-2.5 top-2 text-[10px] text-slate-400 font-mono">kg</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Pemeriksaan Medis SOAP -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                2. Anamnesis, Pemeriksaan Fisik & Diagnosis
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="chief_complaint" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Keluhan Utama Pasien <span class="text-red-500">*</span>
                    </label>
                    <textarea id="chief_complaint" name="chief_complaint" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('chief_complaint', $appointment->chief_complaint) }}</textarea>
                </div>

                <div>
                    <label for="physical_examination" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Pemeriksaan Fisik
                    </label>
                    <textarea id="physical_examination" name="physical_examination" rows="3" placeholder="Kepala, Leher, Thorax, Abdomen, Ekstremitas..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('physical_examination') }}</textarea>
                </div>

                <div class="relative">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="diagnosis" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                            Diagnosis Kerja / Utama (ICD-10) <span class="text-red-500">*</span>
                        </label>
                        <span class="text-[10px] text-teal-700 font-semibold bg-teal-50 px-2 py-0.5 rounded border border-teal-200">ICD-10 Terpadu</span>
                    </div>
                    <div class="relative">
                        <input type="text" id="diagnosis" name="diagnosis" x-model="icdQuery" @input.debounce.250ms="searchIcd()" @focus="if(icdSuggestions.length) icdOpen = true" required placeholder="Ketik kode ICD-10 atau nama diagnosis (cth: I10, Hipertensi, Tipes, Gastritis)..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        <div x-show="icdLoading" class="absolute right-3 top-2.5">
                            <svg class="animate-spin h-4 w-4 text-teal-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        </div>
                    </div>

                    <!-- Dropdown Suggestions -->
                    <div x-show="icdOpen && icdSuggestions.length > 0" @click.away="icdOpen = false" x-cloak class="absolute z-30 left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-white border border-slate-200 rounded-xl shadow-xl divide-y divide-slate-100">
                        <template x-for="item in icdSuggestions" :key="item.code">
                            <button type="button" @click="selectIcd(item)" class="w-full text-left p-3 hover:bg-teal-50 transition-colors flex items-center justify-between group">
                                <div>
                                    <span class="font-mono font-bold text-teal-700 text-xs px-2 py-0.5 rounded bg-teal-50 border border-teal-200" x-text="'[' + item.code + ']'"></span>
                                    <span class="font-bold text-slate-800 text-xs ml-1.5" x-text="item.indo"></span>
                                    <div class="text-[10px] text-slate-400 mt-0.5 italic" x-text="item.name"></div>
                                </div>
                                <span class="text-[10px] font-semibold text-slate-400 group-hover:text-teal-600 uppercase" x-text="item.category"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <label for="treatment" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Rencana Terapi & Tindakan
                    </label>
                    <input type="text" id="treatment" name="treatment" value="{{ old('treatment') }}" placeholder="Cth: Terapi farmakologis oral, diet rendah garam..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Catatan Dokter / Edukasi Pasien
                    </label>
                    <input type="text" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Cth: Istirahat cukup, hindari makanan pedas..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="follow_up_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Jadwal Kontrol Ulang (Opsional)
                    </label>
                    <input type="date" id="follow_up_date" name="follow_up_date" value="{{ old('follow_up_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>
            </div>
        </div>

        <!-- 3. Resep Obat Elektronik -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    3. Resep Obat Elektronik (e-Prescribing)
                </h3>
                <button type="button" @click="addPrescription()" class="px-3 py-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700 font-bold text-xs border border-teal-200 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Obat
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600" x-show="prescriptions.length > 0">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="p-3">Nama Obat</th>
                            <th class="p-3">Dosis</th>
                            <th class="p-3">Frekuensi</th>
                            <th class="p-3">Durasi</th>
                            <th class="p-3">Instruksi</th>
                            <th class="p-3 text-center">Jumlah</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(rx, index) in prescriptions" :key="index">
                            <tr>
                                <td class="p-2 min-w-48">
                                    <select :name="`prescriptions[${index}][medicine_id]`" x-model="rx.medicine_id" required class="w-full p-2 border border-slate-300 rounded-lg text-xs outline-hidden focus:ring-2 focus:ring-teal-500">
                                        <option value="">-- Pilih Obat --</option>
                                        <template x-for="m in medicines" :key="m.id">
                                            <option :value="m.id" x-text="m.name + ' (' + m.stock + ' ' + m.unit + ')'"></option>
                                        </template>
                                    </select>
                                </td>
                                <td class="p-2 w-28">
                                    <input type="text" :name="`prescriptions[${index}][dosage]`" x-model="rx.dosage" required placeholder="500 mg" class="w-full p-2 border border-slate-300 rounded-lg text-xs outline-hidden focus:ring-2 focus:ring-teal-500">
                                </td>
                                <td class="p-2 w-32">
                                    <input type="text" :name="`prescriptions[${index}][frequency]`" x-model="rx.frequency" required placeholder="3x1 hari" class="w-full p-2 border border-slate-300 rounded-lg text-xs outline-hidden focus:ring-2 focus:ring-teal-500">
                                </td>
                                <td class="p-2 w-28">
                                    <input type="text" :name="`prescriptions[${index}][duration]`" x-model="rx.duration" required placeholder="5 hari" class="w-full p-2 border border-slate-300 rounded-lg text-xs outline-hidden focus:ring-2 focus:ring-teal-500">
                                </td>
                                <td class="p-2">
                                    <input type="text" :name="`prescriptions[${index}][instruction]`" x-model="rx.instruction" placeholder="Sesudah makan" class="w-full p-2 border border-slate-300 rounded-lg text-xs outline-hidden focus:ring-2 focus:ring-teal-500">
                                </td>
                                <td class="p-2 w-20">
                                    <input type="number" :name="`prescriptions[${index}][quantity]`" x-model="rx.quantity" min="1" required class="w-full p-2 border border-slate-300 rounded-lg text-xs text-center font-mono outline-hidden focus:ring-2 focus:ring-teal-500">
                                </td>
                                <td class="p-2 text-right">
                                    <button type="button" @click="removePrescription(index)" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <p x-show="prescriptions.length === 0" class="text-xs text-slate-400 italic py-2">
                Tidak ada resep obat yang ditambahkan (opsional jika tidak memerlukan farmakoterapi).
            </p>
        </div>

        <!-- 4. Permintaan Uji Laboratorium (Cito/Rutin) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                4. Permintaan Pemeriksaan Laboratorium (Opsional)
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 text-xs">
                @php
                    $labOptions = [
                        'Darah Lengkap / CBC',
                        'Gula Darah Sewaktu (GDS)',
                        'Glukosa Puasa & 2 Jam PP',
                        'Profil Lipid Lengkap',
                        'Fungsi Ginjal (Ureum/Kreatinin)',
                        'Fungsi Hati (SGOT/SGPT)',
                        'Asam Urat Darah',
                        'Urin Rutin Lengkap'
                    ];
                @endphp
                @foreach($labOptions as $opt)
                    <label class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="checkbox" name="lab_tests[]" value="{{ $opt }}" class="rounded text-teal-600 focus:ring-teal-500">
                        <span class="text-slate-800 font-medium">{{ $opt }}</span>
                    </label>
                @endforeach
            </div>

            <div>
                <label for="lab_notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Catatan Khusus Pengujian Lab
                </label>
                <input type="text" id="lab_notes" name="lab_notes" value="{{ old('lab_notes') }}" placeholder="Cth: Cito, pasien sedang mengonsumsi antikoagulan..." class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>
        </div>

        <!-- 5. Permintaan Pemeriksaan Radiologi (Opsional) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                5. Permintaan Pemeriksaan Radiologi & Imaging (Opsional)
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Pilih Pemeriksaan Radiologi
                    </label>
                    <select name="radiology_exam" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        <option value="">-- Tidak Memerlukan Radiologi --</option>
                        <option value="Rontgen Thorax PA / AP">Rontgen Thorax PA / AP (Rp 150.000)</option>
                        <option value="Rontgen Ekstremitas (Tulang/Sendi)">Rontgen Ekstremitas Tulang / Sendi (Rp 175.000)</option>
                        <option value="Rontgen Abdomen 3 Posisi">Rontgen Abdomen 3 Posisi (Rp 220.000)</option>
                        <option value="CT-Scan Kepala Non-Kontras">CT-Scan Kepala Non-Kontras (Rp 950.000)</option>
                        <option value="CT-Scan Abdomen dengan Kontras">CT-Scan Abdomen dengan Kontras (Rp 1.450.000)</option>
                        <option value="USG Abdomen Upper / Lower">USG Abdomen Upper / Lower (Rp 280.000)</option>
                        <option value="USG Doppler Vaskular">USG Doppler Vaskular (Rp 450.000)</option>
                        <option value="MRI Brain / Lumbal">MRI Brain / Lumbal (Rp 2.100.000)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Prioritas Tindakan
                    </label>
                    <select name="radiology_priority" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                        <option value="ROUTINE">ROUTINE (Reguler)</option>
                        <option value="URGENT">URGENT (Cepat)</option>
                        <option value="STAT">STAT (CITO Emergensi)</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="radiology_notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Indikasi Khusus / Catatan untuk Petugas Radiologi
                </label>
                <input type="text" id="radiology_notes" name="radiology_notes" value="{{ old('radiology_notes') }}" placeholder="Cth: Evaluasi efusi pleura dextra, curiga fraktur os radius..." class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>
        </div>

        <!-- Submit Bar -->
        <div class="bg-slate-900 text-white p-6 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <strong class="block text-sm font-bold">Simpan Rekam Medis & Selesaikan Konsultasi</strong>
                <span class="text-xs text-slate-400">Status antrean akan otomatis ditandai SELESAI dan resep diteruskan ke instalasi farmasi.</span>
            </div>
            <button type="submit" class="px-8 py-3 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-black text-sm transition-colors shadow-md">
                Simpan & Akhiri Konsultasi &rarr;
            </button>
        </div>
    </form>
</div>

<script>
function consultationWorkstation(medicinesList) {
    return {
        showHistory: false,
        medicines: medicinesList,
        prescriptions: [],
        icdQuery: '{{ old('diagnosis', '') }}',
        icdSuggestions: [],
        icdOpen: false,
        icdLoading: false,

        async searchIcd() {
            if (!this.icdQuery || this.icdQuery.length < 2) {
                this.icdSuggestions = [];
                this.icdOpen = false;
                return;
            }
            this.icdLoading = true;
            try {
                const res = await fetch('/api/icd10/search?q=' + encodeURIComponent(this.icdQuery));
                if (res.ok) {
                    this.icdSuggestions = await res.json();
                    this.icdOpen = this.icdSuggestions.length > 0;
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.icdLoading = false;
            }
        },

        selectIcd(item) {
            this.icdQuery = '[' + item.code + '] ' + item.indo;
            this.icdOpen = false;
            this.icdSuggestions = [];
        },

        addPrescription() {
            this.prescriptions.push({
                medicine_id: '',
                dosage: '1 tablet',
                frequency: '3x1 hari',
                duration: '5 hari',
                instruction: 'Sesudah makan',
                quantity: 10
            });
        },

        removePrescription(index) {
            this.prescriptions.splice(index, 1);
        }
    };
}
</script>
@endsection
