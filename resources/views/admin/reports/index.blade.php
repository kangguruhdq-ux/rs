@extends('layouts.portal')

@section('title', 'Laporan & Analitik Rumah Sakit')
@section('page-title', 'Laporan & Statistik Pelayanan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Laporan Eksekutif & Kinerja Layanan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Analisis tren kunjungan pasien, utilisasi poliklinik, dan rekonsiliasi keuangan berbasis data riil.</p>
        </div>
        <a href="{{ route('admin.reports.export.appointments', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Ekspor Data Kunjungan (.CSV)
        </a>
    </div>

    <!-- Date Range Picker -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-center gap-3">
            <span class="text-xs font-bold uppercase text-slate-500">Rentang Periode:</span>
            <div class="w-full sm:w-40">
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>
            <span class="text-xs text-slate-400">s/d</span>
            <div class="w-full sm:w-40">
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Terapkan Filter
            </button>
        </form>
    </div>

    <!-- Financial Revenue Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Pendapatan Terkumpul (Realisasi Kas)</span>
            <div class="text-3xl font-black font-mono text-emerald-600">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
            <span class="text-xs text-slate-500 mt-1 block">Pembayaran pasien & asuransi yang sah masuk</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Nilai Tagihan Terbit (Invoiced)</span>
            <div class="text-3xl font-black font-mono text-slate-900">Rp {{ number_format($invoiced, 0, ',', '.') }}</div>
            <span class="text-xs text-slate-500 mt-1 block">Akumulasi seluruh faktur periode ini</span>
        </div>
    </div>

    <!-- 2 Column Section: Status Breakdown & Clinic Volume -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Status Breakdown -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-4">Distribusi Status Janji Temu</h3>
            <div class="space-y-3">
                @php
                    $allStatuses = ['CONFIRMED', 'CHECKED_IN', 'IN_CONSULTATION', 'COMPLETED', 'CANCELLED'];
                @endphp
                @foreach($allStatuses as $st)
                    @php
                        $count = $statusCounts[$st] ?? 0;
                    @endphp
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-800">{{ $st }}</span>
                        <span class="font-mono font-bold text-slate-900 bg-white border border-slate-200 px-3 py-1 rounded-md">
                            {{ $count }} Pasien
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Clinic Utilization -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-4">Volume Kunjungan per Poliklinik</h3>
            <div class="space-y-3">
                @foreach($clinicStats as $cs)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-slate-900 block">{{ $cs->name }}</span>
                            <span class="text-slate-400 font-mono">{{ $cs->code }}</span>
                        </div>
                        <span class="font-mono font-bold text-teal-800 bg-teal-50 border border-teal-200 px-3 py-1 rounded-md">
                            {{ $cs->appointments_count }} Kunjungan
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
