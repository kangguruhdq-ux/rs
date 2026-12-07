@extends('layouts.portal')

@section('title', 'Buat Rencana Operasi Baru')
@section('page-title', 'Pemesanan Kamar Bedah & Rencana Operasi')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('doctor.surgeries.index') }}" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">&larr; Kembali</a>
                <span class="text-slate-300">|</span>
                <span class="text-xs font-bold uppercase tracking-wider text-teal-600">Dokter Spesialis Operator</span>
            </div>
            <h2 class="text-xl font-black text-slate-900 mt-1">Formulir Rencana Tindakan Operasi</h2>
            <p class="text-xs text-slate-500">Isi indikasi klinis, diagnosis, usulan tanggal bedah, dan kebutuhan anestesi.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-800 space-y-1">
            <div class="font-bold">Mohon perbaiki isian formulir:</div>
            @foreach($errors->all() as $err)
                <div>&bull; {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <form action="{{ route('doctor.surgeries.store') }}" method="POST" class="space-y-6">
            @csrf

            @if($appointment)
                <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
            @endif

            @if($admission)
                <input type="hidden" name="admission_id" value="{{ $admission->id }}">
            @endif

            <!-- 1. Pasien Selection -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pasien yang Akan Dioperasi *</label>
                @if($selectedPatient)
                    <input type="hidden" name="patient_id" value="{{ $selectedPatient->id }}">
                    <div class="p-3.5 rounded-xl bg-teal-50 border border-teal-200 flex items-center justify-between">
                        <div>
                            <span class="font-bold text-slate-900 text-sm">{{ $selectedPatient->full_name }}</span>
                            <span class="text-xs text-slate-500 block">No. RM: {{ $selectedPatient->patient_number }} &bull; NIK: {{ $selectedPatient->nik ?? '-' }}</span>
                        </div>
                        <span class="text-[11px] font-semibold text-teal-700 bg-white px-2.5 py-1 rounded-lg border border-teal-200">Terpilih</span>
                    </div>
                @else
                    <select name="patient_id" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">
                        <option value="">-- Cari / Pilih Pasien --</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}" {{ old('patient_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->full_name }} ({{ $p->patient_number }}) - NIK: {{ $p->nik ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            <!-- 2. Detail Tindakan Operasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Prosedur / Tindakan Operasi *</label>
                    <input type="text" name="procedure_name" value="{{ old('procedure_name') }}" placeholder="Contoh: Appendectomy Laparoscopy, Herniotomy, Sectio Caesarea..." required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori Tindakan *</label>
                    <select name="procedure_category" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">
                        <option value="MINOR">Kecil (Minor)</option>
                        <option value="MEDIUM">Sedang (Medium)</option>
                        <option value="MAJOR" selected>Besar (Major)</option>
                        <option value="SPECIAL">Khusus (Special)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tingkat Prioritas *</label>
                    <select name="priority" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">
                        <option value="ELECTIVE">Elektif (Terjadwal Biasa)</option>
                        <option value="URGENT">Mendesak (Urgent)</option>
                        <option value="EMERGENCY">Darurat (Emergency / Cito)</option>
                    </select>
                </div>
            </div>

            <!-- 3. Diagnosis & Indikasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Diagnosis Pre-Operatif *</label>
                    <textarea name="diagnosis" rows="3" placeholder="Contoh: Appendicitis Akuta Perforata..." required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">{{ old('diagnosis') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Indikasi Medis Tindakan</label>
                    <textarea name="indication" rows="3" placeholder="Contoh: Nyeri perut kanan bawah hebat, leukositosis 16.000..." class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">{{ old('indication') }}</textarea>
                </div>
            </div>

            <!-- 4. Waktu & Anestesi -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Usulan Tanggal Operasi *</label>
                    <input type="date" name="proposed_date" value="{{ old('proposed_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Rencana Anestesi *</label>
                    <select name="anesthesia_type" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">
                        <option value="GENERAL">General Anesthesia (GA)</option>
                        <option value="SPINAL">Spinal / Subarachnoid (SAB)</option>
                        <option value="EPIDURAL">Epidural</option>
                        <option value="REGIONAL">Regional Block</option>
                        <option value="LOCAL">Local Anesthesia</option>
                        <option value="SEDATION">Sedation</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Estimasi Durasi (Menit) *</label>
                    <input type="number" name="estimated_duration_minutes" value="{{ old('estimated_duration_minutes', 60) }}" min="15" max="720" required class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <!-- 5. Data Penanggung Jawab Persetujuan (Informed Consent) -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 space-y-3">
                <h4 class="text-xs font-bold text-slate-800">Inisialisasi Persetujuan Tindakan Medis (Informed Consent)</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Pemberi Persetujuan</label>
                        <input type="text" name="consenting_person_name" value="{{ old('consenting_person_name', $selectedPatient->full_name ?? '') }}" placeholder="Nama pasien atau keluarga" class="w-full text-xs rounded-lg border border-slate-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Hubungan dengan Pasien</label>
                        <select name="consenting_person_relation" class="w-full text-xs rounded-lg border border-slate-200 px-3 py-2">
                            <option value="Diri Sendiri">Diri Sendiri</option>
                            <option value="Suami">Suami</option>
                            <option value="Istri">Istri</option>
                            <option value="Orang Tua">Orang Tua</option>
                            <option value="Anak">Anak</option>
                            <option value="Keluarga">Keluarga</option>
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Khusus Operasi</label>
                <textarea name="notes" rows="2" placeholder="Catatan khusus untuk tim bedah, persiapan darah, atau alat khusus..." class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 focus:ring-2 focus:ring-teal-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('doctor.surgeries.index') }}" class="px-5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-xl shadow-xs transition">
                    Simpan Rencana Operasi &rarr;
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
