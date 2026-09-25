@extends('layouts.portal')

@section('title', 'Daftar Janji Temu Dokter')
@section('page-title', 'Janji Temu Pasien')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Janji Temu Konsultasi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola daftar reservasi pasien rawat jalan poliklinik Anda.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('doctor.appointments.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="w-full sm:w-48">
                <input type="date" name="date" value="{{ request('date') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <div class="w-full sm:w-48">
                <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Status</option>
                    <option value="CONFIRMED" {{ request('status') == 'CONFIRMED' ? 'selected' : '' }}>CONFIRMED</option>
                    <option value="CHECKED_IN" {{ request('status') == 'CHECKED_IN' ? 'selected' : '' }}>CHECKED_IN</option>
                    <option value="IN_CONSULTATION" {{ request('status') == 'IN_CONSULTATION' ? 'selected' : '' }}>IN_CONSULTATION</option>
                    <option value="COMPLETED" {{ request('status') == 'COMPLETED' ? 'selected' : '' }}>COMPLETED</option>
                    <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Filter
            </button>

            @if(request('date') || request('status'))
                <a href="{{ route('doctor.appointments.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Appointments Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($appointments->isEmpty())
            <div class="p-12 text-center text-slate-500 text-xs">
                Tidak ada data janji temu yang sesuai dengan filter pencarian.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">No. Antrean</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Jadwal Sesi</th>
                            <th class="px-6 py-4">Keluhan Utama</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($appointments as $app)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-sm bg-slate-100 text-slate-800 px-2.5 py-1 rounded-md">
                                        #{{ $app->queue_number }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $app->patient->full_name }}</div>
                                    <div class="text-xs font-mono text-slate-400">RM: {{ $app->patient->medical_record_number }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($app->appointment_date)->isoFormat('D MMMM Y') }}</div>
                                    <div class="text-xs font-mono text-slate-500">{{ substr($app->appointment_time, 0, 5) }} WIB</div>
                                </td>
                                <td class="px-6 py-4 max-w-xs truncate text-xs text-slate-700">
                                    {{ $app->chief_complaint }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @php
                                        $badgeColor = match($app->status) {
                                            'CONFIRMED' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'CHECKED_IN' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'IN_CONSULTATION' => 'bg-purple-50 text-purple-700 border-purple-200',
                                            'COMPLETED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'CANCELLED' => 'bg-red-50 text-red-700 border-red-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeColor }}">
                                        {{ $app->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2">
                                        @if(in_array($app->status, ['CHECKED_IN', 'IN_CONSULTATION']))
                                            <a href="{{ route('doctor.appointments.consult', $app) }}" class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-semibold transition-colors">
                                                Periksa
                                            </a>
                                        @endif
                                        <a href="{{ route('doctor.appointments.show', $app) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                            Rincian
                                        </a>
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
