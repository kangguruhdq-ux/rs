@extends('layouts.portal')

@section('title', 'Buat Janji Temu')
@section('page-title', 'Pendaftaran Janji Temu Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-4" x-data="adminAppointmentBooking({{ Js::from($clinics) }})">
    <div>
        <a href="{{ route('admin.appointments.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Janji Temu
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Compact Action Header --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/60">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Reservasi Konsultasi Rawat Jalan (Admin)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Daftarkan konsultasi untuk pasien terdaftar pada jadwal dokter spesialis.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.appointments.index') }}" class="px-3.5 py-1.5 border border-slate-300 rounded-xl text-xs font-semibold text-slate-600 hover:bg-white transition-colors">
                    Batal
                </a>
                <button type="submit" form="appointment-form" class="px-4 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Reservasi
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="m-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                <strong class="font-bold block mb-1">Terjadi kesalahan input:</strong>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="appointment-form" method="POST" action="{{ route('admin.appointments.store') }}" class="p-4 sm:p-5 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div class="sm:col-span-2">
                    <label for="patient_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Pilih Pasien <span class="text-red-500">*</span>
                    </label>
                    <select id="patient_id" name="patient_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Pasien Terdaftar --</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}" {{ old('patient_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->full_name }} (RM: {{ $p->medical_record_number }}) - NIK: {{ $p->nik }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="clinic_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Poliklinik Tujuan <span class="text-red-500">*</span>
                    </label>
                    <select id="clinic_id" name="clinic_id" x-model="clinicId" @change="onClinicChange()" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="">-- Pilih Poliklinik --</option>
                        <template x-for="c in clinics" :key="c.id">
                            <option :value="c.id" x-text="c.name + ' (' + c.code + ')'"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <label for="doctor_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Dokter Spesialis <span class="text-red-500">*</span>
                    </label>
                    <select id="doctor_id" name="doctor_id" x-model="doctorId" :disabled="!clinicId" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white disabled:bg-slate-100">
                        <option value="">-- Pilih Dokter --</option>
                        <template x-for="d in availableDoctors" :key="d.id">
                            <option :value="d.id" x-text="d.full_name + ' - ' + d.specialization"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <label for="appointment_date" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Tanggal Konsultasi <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="appointment_date" name="appointment_date" value="{{ old('appointment_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label for="appointment_time" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Jam Sesi Konsultasi <span class="text-red-500">*</span>
                    </label>
                    <input type="time" id="appointment_time" name="appointment_time" value="{{ old('appointment_time', '09:00') }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="payment_type" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Jalur Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select id="payment_type" name="payment_type" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="MANDIRI">Mandiri / Umum</option>
                        <option value="BPJS">BPJS Kesehatan</option>
                        <option value="ASURANSI_SWASTA">Asuransi Swasta</option>
                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <label for="chief_complaint" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Keluhan Utama Pasien <span class="text-red-500">*</span>
                    </label>
                    <textarea id="chief_complaint" name="chief_complaint" rows="2" required placeholder="Keluhan medis yang dialami pasien..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">{{ old('chief_complaint') }}</textarea>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <a href="{{ route('admin.appointments.index') }}" class="px-3.5 py-1.5 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl transition-colors shadow-xs flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Reservasi & Antrean
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function adminAppointmentBooking(clinicsList) {
    return {
        clinics: clinicsList,
        clinicId: '',
        doctorId: '',
        availableDoctors: [],

        onClinicChange() {
            this.doctorId = '';
            const c = this.clinics.find(item => item.id == this.clinicId);
            this.availableDoctors = c ? c.doctors : [];
        }
    };
}
</script>
@endsection
