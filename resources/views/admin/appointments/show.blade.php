@extends('layouts.portal')

@section('title', 'Detail Janji Temu #' . $appointment->booking_code)
@section('page-title', 'Detail Janji Temu')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ cancelModal: false }">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.appointments.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Janji Temu
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.appointments.pdf', $appointment) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                PDF Tiket
            </a>
            @if($appointment->status === 'CONFIRMED')
                <form method="POST" action="{{ route('admin.appointments.check-in', $appointment) }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-lg text-xs transition-colors shadow-xs">
                        Check-In Pasien
                    </button>
                </form>
            @endif
            @if(in_array($appointment->status, ['CONFIRMED', 'CHECKED_IN']))
                <button type="button" @click="cancelModal = true" class="px-3.5 py-1.5 border border-red-300 hover:bg-red-50 text-red-700 font-bold rounded-lg text-xs transition-colors">
                    Batalkan
                </button>
            @endif
            <form method="POST" action="{{ route('admin.appointments.destroy', $appointment) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus janji temu {{ $appointment->booking_code }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-1.5 border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-lg text-xs transition-colors">
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Appointment Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-mono font-bold text-teal-300 bg-teal-500/20 border border-teal-500/40 px-2.5 py-1 rounded inline-block mb-1">
                    {{ $appointment->booking_code }}
                </span>
                <h2 class="text-2xl font-bold">{{ $appointment->patient->full_name }}</h2>
                <div class="text-xs text-slate-300 font-mono mt-1">
                    No. RM: {{ $appointment->patient->medical_record_number }} &bull; NIK: {{ $appointment->patient->nik }}
                </div>
            </div>

            <div class="text-left sm:text-right">
                <span class="text-xs uppercase text-slate-400 block font-medium">Nomor Antrean</span>
                <span class="text-3xl font-black font-mono text-teal-300">#{{ $appointment->queue_number }}</span>
                <span class="text-[11px] uppercase tracking-wider block text-slate-300 mt-0.5">{{ $appointment->status_label }}</span>
            </div>
        </div>

        <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-3 gap-6 text-xs">
            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Poliklinik Tujuan</span>
                <p class="text-sm font-bold text-slate-900">{{ $appointment->clinic->name }}</p>
                <p class="text-slate-500">{{ $appointment->clinic->floor_location ?? 'Gedung Utama' }}</p>
            </div>

            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Dokter Spesialis</span>
                <p class="text-sm font-bold text-slate-900">{{ $appointment->doctor->full_name }}</p>
                <p class="text-teal-600 font-medium">{{ $appointment->doctor->specialization }}</p>
            </div>

            <div>
                <span class="text-slate-400 uppercase font-bold block mb-1">Jadwal Sesi</span>
                <p class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($appointment->appointment_date)->isoFormat('D MMMM Y') }}</p>
                <p class="text-slate-600 font-mono font-bold">{{ substr($appointment->appointment_time, 0, 5) }} WIB</p>
            </div>

            <div class="sm:col-span-3">
                <span class="text-slate-400 uppercase font-bold block mb-1">Keluhan Utama</span>
                <p class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-slate-800 text-sm leading-relaxed">
                    {{ $appointment->chief_complaint }}
                </p>
            </div>
        </div>
    </div>

    <!-- Status History Audit -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-4">Riwayat Perubahan Status</h3>
        <div class="space-y-3">
            @foreach($appointment->statusHistories as $h)
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                    <div>
                        <span class="font-bold text-slate-900">{{ $h->to_status }}</span>
                        <span class="text-slate-500 block mt-0.5">{{ $h->notes ?? '-' }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-slate-400 font-mono block">{{ $h->created_at->format('d/m/Y H:i') }}</span>
                        <span class="text-slate-500">Oleh: {{ $h->changedBy->name ?? 'Sistem' }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Cancellation Modal -->
    <div x-show="cancelModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="cancelModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <h3 class="text-base font-bold text-slate-900 mb-2">Batalkan Janji Temu?</h3>
            <form method="POST" action="{{ route('admin.appointments.cancel', $appointment) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Alasan Pembatalan <span class="text-red-500">*</span></label>
                    <textarea name="cancellation_reason" rows="3" required placeholder="Alasan pembatalan..." class="w-full p-2 border border-slate-300 rounded-lg text-xs outline-hidden focus:ring-2 focus:ring-red-500"></textarea>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="cancelModal = false" class="px-3 py-1.5 border border-slate-300 rounded-lg text-xs font-semibold">Tutup</button>
                    <button type="submit" class="px-4 py-1.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg text-xs">Ya, Batalkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
