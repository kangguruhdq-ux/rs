@extends('layouts.portal')

@section('title', 'Riwayat Janji Temu')
@section('page-title', 'Janji Temu Konsultasi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Daftar Janji Temu Saya</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola reservasi konsultasi, unduh tiket pendaftaran, atau lakukan check-in mandiri.</p>
        </div>
        <a href="{{ route('patient.appointments.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Janji Temu Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($appointments->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1">Belum Ada Janji Temu</h3>
                <p class="text-xs text-slate-500 mb-4">Anda belum pernah menjadwalkan konsultasi dokter melalui portal ini.</p>
                <a href="{{ route('patient.appointments.create') }}" class="inline-block px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-semibold">
                    Daftar Sekarang
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Kode Booking</th>
                            <th class="px-6 py-4">Poli & Dokter</th>
                            <th class="px-6 py-4">Jadwal Praktik</th>
                            <th class="px-6 py-4 text-center">No. Antrean</th>
                            <th class="px-6 py-4">Penjamin</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($appointments as $app)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs text-slate-900 bg-slate-100 px-2 py-1 rounded">
                                        {{ $app->booking_code }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $app->clinic->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $app->doctor->full_name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($app->appointment_date)->isoFormat('D MMMM Y') }}</div>
                                    <div class="text-xs font-mono text-slate-500">{{ substr($app->appointment_time, 0, 5) }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="font-mono font-extrabold text-sm px-2.5 py-1 rounded-md bg-teal-50 text-teal-800 border border-teal-200">
                                        {{ $app->queue_number }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-700">
                                        {{ $app->payment_type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @php
                                        $badgeColor = match($app->status) {
                                            \App\Models\Appointment::STATUS_CONFIRMED => 'bg-blue-50 text-blue-700 border-blue-200',
                                            \App\Models\Appointment::STATUS_CHECKED_IN => 'bg-amber-50 text-amber-700 border-amber-200',
                                            \App\Models\Appointment::STATUS_IN_CONSULTATION => 'bg-purple-50 text-purple-700 border-purple-200',
                                            \App\Models\Appointment::STATUS_COMPLETED => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            \App\Models\Appointment::STATUS_CANCELLED => 'bg-red-50 text-red-700 border-red-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeColor }}">
                                        {{ $app->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('patient.appointments.show', $app) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                            Rincian
                                        </a>
                                        <a href="{{ route('patient.appointments.pdf', $app) }}" title="Download Tiket PDF" class="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </a>
                                        @if(in_array($app->status, ['CANCELLED', 'COMPLETED', 'NO_SHOW', 'REJECTED']))
                                            <form method="POST" action="{{ route('patient.appointments.destroy', $app) }}" onsubmit="return confirm('Hapus janji temu ini dari riwayat Anda?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold transition-colors" title="Hapus dari Riwayat">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
