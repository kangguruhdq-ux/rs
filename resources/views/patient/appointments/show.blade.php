@extends('layouts.portal')

@section('title', 'Detail Janji Temu #' . $appointment->booking_code)
@section('page-title', 'Detail Janji Temu')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ cancelModalOpen: false }">
    <!-- Breadcrumb / Back -->
    <div>
        <a href="{{ route('patient.appointments.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Janji Temu
        </a>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <!-- Header Banner -->
        <div class="p-6 sm:p-8 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-mono font-bold bg-teal-500/20 text-teal-300 border border-teal-500/40 mb-2">
                    KODE BOOKING: {{ $appointment->booking_code }}
                </span>
                <h2 class="text-2xl font-bold">{{ $appointment->clinic->name }}</h2>
                <p class="text-xs text-slate-300 mt-1">
                    Lokasi: {{ $appointment->clinic->floor_location ?? 'Gedung Rawat Jalan' }}
                </p>
            </div>

            <!-- Big Queue Number Badge -->
            <div class="bg-white/10 backdrop-blur-xs p-4 rounded-xl border border-white/10 text-center shrink-0 min-w-36">
                <span class="text-[11px] uppercase tracking-wider text-slate-300 block font-medium">Nomor Antrean</span>
                <span class="text-3xl font-black text-teal-300 font-mono">{{ $appointment->queue_number }}</span>
                <span class="text-[10px] text-slate-300 block mt-0.5 uppercase tracking-wide">
                    {{ $appointment->status_label }}
                </span>
            </div>
        </div>

        <!-- Appointment Info Body -->
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Dokter Spesialis</span>
                    <p class="text-sm font-bold text-slate-900">{{ $appointment->doctor->full_name }}</p>
                    <p class="text-xs text-teal-600 font-medium">{{ $appointment->doctor->specialization }}</p>
                </div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Tanggal & Sesi Konsultasi</span>
                    <p class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($appointment->appointment_date)->isoFormat('dddd, D MMMM Y') }}</p>
                    <p class="text-xs font-mono text-slate-600 font-semibold">{{ substr($appointment->appointment_time, 0, 5) }} WIB</p>
                </div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Penjamin / Pembayaran</span>
                    <p class="text-sm font-bold text-slate-900">{{ $appointment->payment_type }}</p>
                    @if($appointment->insurance_card_number)
                        <p class="text-xs font-mono text-slate-500">No: {{ $appointment->insurance_card_number }}</p>
                    @endif
                </div>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Keluhan Medis yang Disampaikan</span>
                <p class="text-sm text-slate-700 bg-slate-50 p-4 rounded-xl border border-slate-100 leading-relaxed">
                    {{ $appointment->chief_complaint }}
                </p>
            </div>

            @if($appointment->notes)
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Catatan Tambahan Pasien</span>
                    <p class="text-xs text-slate-600 italic">{{ $appointment->notes }}</p>
                </div>
            @endif

            <!-- Invoice Link (if exists) -->
            @if($appointment->invoice)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-900 block">Kuitansi / Tagihan Pelayanan</span>
                        <span class="text-xs text-slate-500 font-mono">{{ $appointment->invoice->invoice_number }} &bull; Total: Rp {{ number_format($appointment->invoice->total_amount, 0, ',', '.') }} ({{ $appointment->invoice->status }})</span>
                    </div>
                    <a href="{{ route('patient.invoices.show', $appointment->invoice) }}" class="px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-100">
                        Lihat Tagihan
                    </a>
                </div>
            @endif

            <!-- Actions Bar -->
            <div class="border-t border-slate-100 pt-6 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <a href="{{ route('patient.appointments.pdf', $appointment) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition-colors shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Unduh Tiket PDF
                    </a>

                    @if($appointment->status === \App\Models\Appointment::STATUS_CONFIRMED && $appointment->appointment_date == date('Y-m-d'))
                        <form method="POST" action="{{ route('patient.appointments.check-in', $appointment) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Check-In Sekarang
                            </button>
                        </form>
                    @endif
                </div>

                @if(in_array($appointment->status, [\App\Models\Appointment::STATUS_CONFIRMED, \App\Models\Appointment::STATUS_CHECKED_IN]))
                    <button type="button" @click="cancelModalOpen = true" class="px-4 py-2 rounded-lg border border-red-200 hover:bg-red-50 text-red-600 font-semibold text-xs transition-colors">
                        Batalkan Janji Temu
                    </button>
                @endif

                @if(in_array($appointment->status, [\App\Models\Appointment::STATUS_CANCELLED, \App\Models\Appointment::STATUS_COMPLETED, \App\Models\Appointment::STATUS_NO_SHOW, \App\Models\Appointment::STATUS_REJECTED]))
                    <form method="POST" action="{{ route('patient.appointments.destroy', $appointment) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus janji temu ini dari riwayat akun Anda?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs transition-colors">
                            Hapus dari Riwayat
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Status History Audit Timeline -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-6 flex items-center gap-2">
            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Riwayat Status Perubahan
        </h3>

        <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
            @foreach($appointment->statusHistories as $history)
                <div class="relative flex items-start gap-4">
                    <span class="absolute -left-6 top-1.5 w-4 h-4 rounded-full border-2 border-white bg-teal-600"></span>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-900">
                                {{ $history->from_status ? $history->from_status . ' → ' : '' }}{{ $history->to_status }}
                            </span>
                            <span class="text-[11px] text-slate-400">
                                {{ $history->created_at->format('d/m/Y H:i') }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 mt-0.5">
                            {{ $history->notes ?? 'Perubahan status sistem' }}
                            @if($history->changedBy)
                                &bull; <span class="text-slate-400">oleh {{ $history->changedBy->name }}</span>
                            @endif
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Cancel Modal -->
    <div x-show="cancelModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="cancelModalOpen = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <h3 class="text-base font-bold text-slate-900 mb-2">Batalkan Janji Temu?</h3>
            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                Slot waktu dan nomor antrean Anda akan dilepaskan untuk pasien lain. Tindakan pembatalan ini tidak dapat diurungkan.
            </p>

            <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}" class="space-y-4">
                @csrf
                <div>
                    <label for="cancellation_reason" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Alasan Pembatalan <span class="text-red-500">*</span>
                    </label>
                    <textarea id="cancellation_reason" name="cancellation_reason" rows="3" required placeholder="Cth: Terjadi perubahan agenda mendesak..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-red-500 outline-hidden"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="cancelModalOpen = false" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-50">
                        Kembali
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold transition-colors">
                        Ya, Batalkan Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
