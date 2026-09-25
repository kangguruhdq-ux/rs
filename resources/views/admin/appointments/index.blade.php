@extends('layouts.portal')

@section('title', 'Manajemen Janji Temu')
@section('page-title', 'Janji Temu Seluruh Poliklinik')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Seluruh Janji Temu Pasien</h2>
            <p class="text-xs text-slate-500 mt-0.5">Monitoring pemesanan konsultasi, filter poliklinik, status antrean, dan pembatalan resmi.</p>
        </div>
        <a href="{{ route('admin.appointments.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Janji Temu Baru
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.appointments.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking, nama pasien, no antrean..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <div class="w-full sm:w-44">
                <select name="clinic_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Poli</option>
                    @foreach($clinics as $c)
                        <option value="{{ $c->id }}" {{ request('clinic_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-full sm:w-44">
                <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Status</option>
                    <option value="CONFIRMED" {{ request('status') == 'CONFIRMED' ? 'selected' : '' }}>CONFIRMED</option>
                    <option value="CHECKED_IN" {{ request('status') == 'CHECKED_IN' ? 'selected' : '' }}>CHECKED_IN</option>
                    <option value="IN_CONSULTATION" {{ request('status') == 'IN_CONSULTATION' ? 'selected' : '' }}>IN_CONSULTATION</option>
                    <option value="COMPLETED" {{ request('status') == 'COMPLETED' ? 'selected' : '' }}>COMPLETED</option>
                    <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                </select>
            </div>

            <div class="w-full sm:w-36">
                <input type="date" name="date" value="{{ request('date') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Filter
            </button>

            @if(request('search') || request('clinic_id') || request('status') || request('date'))
                <a href="{{ route('admin.appointments.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($appointments->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada data janji temu yang cocok dengan filter pencarian.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Kode / Antrean</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Poli & Dokter</th>
                            <th class="px-6 py-4">Tanggal & Sesi</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($appointments as $app)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs bg-slate-100 text-slate-900 px-2 py-0.5 rounded block mb-0.5">
                                        {{ $app->booking_code }}
                                    </span>
                                    <span class="text-xs font-mono font-bold text-teal-800">
                                        Antrean: #{{ $app->queue_number }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $app->patient->full_name }}</div>
                                    <div class="text-xs font-mono text-slate-400">RM: {{ $app->patient->medical_record_number }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="font-semibold text-slate-800">{{ $app->clinic->name }}</div>
                                    <div class="text-slate-500">{{ $app->doctor->full_name }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    <div class="font-medium text-slate-900">{{ \Carbon\Carbon::parse($app->appointment_date)->format('d/m/Y') }}</div>
                                    <div class="font-mono text-slate-500">{{ substr($app->appointment_time, 0, 5) }} WIB</div>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @php
                                        $badgeColor = match($app->status) {
                                            'CONFIRMED' => 'bg-blue-50 text-blue-700',
                                            'CHECKED_IN' => 'bg-amber-50 text-amber-700',
                                            'IN_CONSULTATION' => 'bg-purple-50 text-purple-700',
                                            'COMPLETED' => 'bg-emerald-50 text-emerald-700',
                                            'CANCELLED' => 'bg-red-50 text-red-700',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                        {{ $app->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($app->status === 'CONFIRMED')
                                            <form method="POST" action="{{ route('admin.appointments.check-in', $app) }}">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-lg text-xs">
                                                    Check-In
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.appointments.show', $app) }}" class="px-2.5 py-1 border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold rounded-lg text-xs">
                                            Rincian
                                        </a>
                                        <form method="POST" action="{{ route('admin.appointments.destroy', $app) }}" onsubmit="return confirm('Hapus riwayat janji temu {{ $app->booking_code }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold rounded-lg text-xs transition-colors">
                                                Hapus
                                            </button>
                                        </form>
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
