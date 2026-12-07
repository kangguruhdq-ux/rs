@extends('layouts.portal')

@section('title', 'Pendaftaran Janji Temu Dokter')
@section('page-title', 'Daftar Janji Temu Rawat Jalan')

@section('content')
<div class="max-w-4xl mx-auto" x-data="appointmentBooking({
    clinics: {{ Js::from($clinics) }},
    initialClinicId: '{{ old('clinic_id', request('clinic_id')) }}',
    initialDoctorId: '{{ old('doctor_id', request('doctor_id')) }}',
    initialDate: '{{ old('appointment_date', date('Y-m-d')) }}',
    initialTime: '{{ old('appointment_time') }}'
})">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-900">Formulir Reservasi Janji Temu</h2>
            <p class="text-xs text-slate-500 mt-1">Pilih poliklinik, dokter spesialis, tanggal kedatangan, dan jam sesi konsultasi yang tersedia.</p>
        </div>

        @if($errors->any())
            <div class="m-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <div class="font-bold mb-1">Gagal Menyimpan Pendaftaran:</div>
                <ul class="list-disc pl-5 space-y-1 text-xs">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('patient.appointments.store') }}" class="p-6 sm:p-8 space-y-6">
            @csrf

            <!-- 1. Poliklinik -->
            <div>
                <label for="clinic_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    1. Pilih Poliklinik <span class="text-red-500">*</span>
                </label>
                <select id="clinic_id" name="clinic_id" x-model="clinicId" @change="onClinicChange()" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden bg-white">
                    <option value="">-- Pilih Poliklinik Spesialis --</option>
                    <template x-for="c in clinics" :key="c.id">
                        <option :value="c.id" x-text="c.name + ' (' + c.code + ')'"></option>
                    </template>
                </select>
            </div>

            <!-- 2. Dokter Spesialis -->
            <div>
                <label for="doctor_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    2. Pilih Dokter Spesialis <span class="text-red-500">*</span>
                </label>
                <select id="doctor_id" name="doctor_id" x-model="doctorId" @change="fetchSlots()" :disabled="!clinicId" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden bg-white disabled:bg-slate-100 disabled:text-slate-400">
                    <option value="">-- Pilih Dokter Spesialis --</option>
                    <template x-for="doc in availableDoctors" :key="doc.id">
                        <option :value="doc.id" x-text="doc.full_name + ' - ' + doc.specialization"></option>
                    </template>
                </select>
                <p x-show="clinicId && availableDoctors.length === 0" class="text-xs text-amber-600 mt-1.5">
                    Tidak ada dokter aktif di poliklinik ini saat ini.
                </p>
            </div>

            <!-- 3. Tanggal Kunjungan -->
            <div>
                <label for="appointment_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    3. Tanggal Konsultasi <span class="text-red-500">*</span>
                </label>
                <input type="date" id="appointment_date" name="appointment_date" x-model="date" @change="fetchSlots()" min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d', strtotime('+30 days')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                <p class="text-[11px] text-slate-400 mt-1">Pemesanan online dapat dilakukan hingga 30 hari ke depan.</p>
            </div>

            <!-- 4. Slot Waktu & Kuota Realtime -->
            <div class="border-t border-b border-slate-100 py-6">
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        4. Pilih Sesi Jam Konsultasi <span class="text-red-500">*</span>
                    </label>
                    <template x-if="quotaData">
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full" :class="quotaData.quota_reached ? 'bg-red-100 text-red-700' : 'bg-teal-50 text-teal-700 border border-teal-200'">
                            Sisa Kuota: <strong x-text="quotaData.quota_remaining"></strong> dari <span x-text="quotaData.quota"></span>
                        </span>
                    </template>
                </div>

                <!-- Loading State -->
                <div x-show="loadingSlots" class="py-8 text-center text-slate-400 text-xs">
                    <svg class="w-6 h-6 animate-spin mx-auto text-teal-600 mb-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                    Memeriksa jadwal & ketersediaan kuota dokter...
                </div>

                <!-- Error / No Schedule Message -->
                <div x-show="!loadingSlots && slotError" class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs mb-3 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span x-text="slotError"></span>
                </div>

                <!-- Alternative Dates Recommendation Box -->
                <div x-show="!loadingSlots && alternativeDates.length > 0" class="mb-4 p-4 rounded-2xl bg-teal-50/70 border border-teal-200 shadow-2xs">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-teal-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xs font-bold text-teal-900 uppercase tracking-wider">Rekomendasi Tanggal Praktik Tersedia</h4>
                            <p class="text-[11px] text-teal-700 mt-0.5">Dokter memiliki kuota yang masih tersedia pada jadwal berikut. Klik tanggal di bawah untuk memilih langsung:</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3">
                                <template x-for="alt in alternativeDates" :key="alt.date">
                                    <button type="button" @click="selectAlternativeDate(alt.date)" class="flex items-center justify-between p-3 rounded-xl bg-white border border-teal-200 hover:border-teal-500 hover:bg-teal-50 transition-all text-left shadow-2xs group cursor-pointer">
                                        <div>
                                            <span class="block text-xs font-bold text-slate-800 group-hover:text-teal-700" x-text="alt.formatted_date"></span>
                                            <span class="block text-[11px] text-slate-500 font-mono" x-text="alt.time"></span>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                Sisa <span class="ml-1" x-text="alt.quota_remaining"></span>
                                            </span>
                                            <span class="block text-[10px] text-teal-600 font-semibold mt-0.5 group-hover:underline">Pilih Tanggal &rarr;</span>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slots Grid -->
                <div x-show="!loadingSlots && slots.length > 0" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-2.5">
                    <template x-for="s in slots" :key="s.time">
                        <button type="button" 
                                @click="selectSlot(s)" 
                                :disabled="!s.is_available"
                                :class="{
                                    'bg-teal-600 text-white font-bold border-teal-600 ring-2 ring-teal-500': selectedTime === s.time,
                                    'bg-slate-50 text-slate-700 hover:bg-teal-50 hover:border-teal-300 border-slate-200': s.is_available && selectedTime !== s.time,
                                    'bg-slate-100 text-slate-400 cursor-not-allowed border-slate-200 line-through': !s.is_available
                                }"
                                class="py-2.5 px-3 rounded-xl border text-xs font-mono font-medium transition-all text-center">
                            <span x-text="s.time"></span>
                        </button>
                    </template>
                </div>

                <!-- Hidden Input for selected time -->
                <input type="hidden" name="appointment_time" :value="selectedTime" required>
                <p x-show="selectedTime" class="text-xs text-teal-700 font-semibold mt-3 flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Sesi terpilih: <span class="font-mono font-bold" x-text="selectedTime + ' WIB'"></span>
                </p>
            </div>

            <!-- 5. Tipe Pembayaran -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    5. Jalur Penjaminan / Pembayaran <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" x-data="{ paymentType: '{{ old('payment_type', 'MANDIRI') }}' }">
                    <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-colors" :class="paymentType === 'MANDIRI' ? 'border-teal-600 bg-teal-50/50' : 'border-slate-200 hover:bg-slate-50'">
                        <input type="radio" name="payment_type" value="MANDIRI" x-model="paymentType" class="text-teal-600 focus:ring-teal-500">
                        <div>
                            <span class="block text-xs font-bold text-slate-900">Mandiri / Umum</span>
                            <span class="block text-[11px] text-slate-500">Pembayaran pribadi</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-colors" :class="paymentType === 'BPJS' ? 'border-teal-600 bg-teal-50/50' : 'border-slate-200 hover:bg-slate-50'">
                        <input type="radio" name="payment_type" value="BPJS" x-model="paymentType" class="text-teal-600 focus:ring-teal-500">
                        <div>
                            <span class="block text-xs font-bold text-slate-900">BPJS Kesehatan</span>
                            <span class="block text-[11px] text-slate-500">Jaminan pemerintah</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-colors" :class="paymentType === 'ASURANSI_SWASTA' ? 'border-teal-600 bg-teal-50/50' : 'border-slate-200 hover:bg-slate-50'">
                        <input type="radio" name="payment_type" value="ASURANSI_SWASTA" x-model="paymentType" class="text-teal-600 focus:ring-teal-500">
                        <div>
                            <span class="block text-xs font-bold text-slate-900">Asuransi Swasta</span>
                            <span class="block text-[11px] text-slate-500">Klaim asuransi rekanan</span>
                        </div>
                    </label>

                    <!-- Insurance Number Input (if BPJS or Asuransi Swasta) -->
                    <div x-show="paymentType === 'BPJS' || paymentType === 'ASURANSI_SWASTA'" class="sm:col-span-3 pt-2">
                        <label for="insurance_card_number" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nomor Kartu Kepesertaan / Polis <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="insurance_card_number" name="insurance_card_number" value="{{ old('insurance_card_number') }}" placeholder="Masukkan 13 digit nomor kartu" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
                    </div>
                </div>
            </div>

            <!-- 6. Keluhan Utama -->
            <div>
                <label for="chief_complaint" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    6. Keluhan Medis Utama <span class="text-red-500">*</span>
                </label>
                <textarea id="chief_complaint" name="chief_complaint" rows="3" required placeholder="Jelaskan keluhan medis atau gejala yang Anda alami secara singkat (cth: Demam tinggi 3 hari, nyeri ulu hati)..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">{{ old('chief_complaint') }}</textarea>
                <p class="text-[11px] text-slate-400 mt-1">Minimal 5 karakter. Informasi ini penting untuk anamnesis awal oleh dokter.</p>
            </div>

            <!-- Catatan Tambahan (Opsional) -->
            <div>
                <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Catatan Tambahan (Opsional)
                </label>
                <input type="text" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Cth: Butuh kursi roda saat tiba" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-hidden">
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('patient.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700">
                    Batal & Kembali
                </a>
                <button type="submit" :disabled="!selectedTime" class="px-8 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold text-sm transition-colors shadow-xs">
                    Konfirmasi Reservasi & Dapatkan Antrean
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function appointmentBooking(config) {
    return {
        clinics: config.clinics,
        clinicId: config.initialClinicId || '',
        doctorId: config.initialDoctorId || '',
        date: config.initialDate || '',
        selectedTime: config.initialTime || '',
        availableDoctors: [],
        slots: [],
        alternativeDates: [],
        quotaData: null,
        loadingSlots: false,
        slotError: '',

        init() {
            if (this.clinicId) {
                this.updateDoctors();
            }
            if (this.clinicId && this.doctorId && this.date) {
                this.fetchSlots();
            }
        },

        onClinicChange() {
            this.doctorId = '';
            this.slots = [];
            this.alternativeDates = [];
            this.selectedTime = '';
            this.quotaData = null;
            this.updateDoctors();
        },

        updateDoctors() {
            const clinic = this.clinics.find(c => c.id == this.clinicId);
            this.availableDoctors = clinic ? clinic.doctors : [];
        },

        selectSlot(slot) {
            if (slot.is_available) {
                this.selectedTime = slot.time;
            }
        },

        selectAlternativeDate(newDate) {
            this.date = newDate;
            this.selectedTime = '';
            this.fetchSlots();
        },

        async fetchSlots() {
            if (!this.clinicId || !this.doctorId || !this.date) {
                this.slots = [];
                this.alternativeDates = [];
                this.quotaData = null;
                return;
            }

            this.loadingSlots = true;
            this.slotError = '';
            this.slots = [];
            this.alternativeDates = [];
            this.quotaData = null;
            this.selectedTime = '';

            try {
                const url = `{{ route('patient.appointments.available-slots') }}?doctor_id=${this.doctorId}&clinic_id=${this.clinicId}&date=${this.date}`;
                const res = await fetch(url, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();

                if (data.success) {
                    this.slots = data.slots;
                    this.quotaData = {
                        quota: data.quota,
                        booked_count: data.booked_count,
                        quota_remaining: data.quota_remaining,
                        quota_reached: data.quota_reached
                    };
                    this.alternativeDates = data.alternative_dates || [];
                    if (data.quota_reached) {
                        this.slotError = 'Mohon maaf, kuota pendaftaran dokter pada tanggal ini telah penuh. Silakan pilih tanggal rekomendasi berikut:';
                    }
                } else {
                    this.slotError = data.message || 'Tidak ada slot waktu tersedia pada tanggal tersebut.';
                    this.alternativeDates = data.alternative_dates || [];
                }
            } catch (err) {
                this.slotError = 'Terjadi kesalahan saat memuat jadwal dokter. Silakan coba kembali.';
            } finally {
                this.loadingSlots = false;
            }
        }
    };
}
</script>
@endsection
