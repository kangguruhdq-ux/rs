@extends('layouts.portal')

@section('title', 'Admin Dashboard')
@section('page-title', 'Pusat Kendali Administrasi')

@section('content')
<div class="space-y-6">
    <!-- Header Summary -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Dashboard Operasional Rumah Sakit</h2>
            <p class="text-xs text-slate-500 mt-0.5">Monitoring metrik riil fasilitas, kunjungan pasien, keuangan, dan ketersediaan farmasi.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Sistem Online
            </span>
            <span class="text-xs font-mono text-slate-500">{{ now()->isoFormat('dddd, D MMMM Y - HH:mm') }} WIB</span>
        </div>
    </div>

    <!-- 8 Real Database Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Pasien Terdaftar</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ number_format($metrics['total_patients']) }}</div>
            <a href="{{ route('admin.patients.index') }}" class="text-[11px] text-teal-600 hover:underline mt-1 inline-block">Lihat Master Pasien &rarr;</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Janji Temu Hari Ini</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ number_format($metrics['today_appointments']) }}</div>
            <span class="text-[11px] text-amber-600 font-semibold block mt-1">{{ $metrics['today_queues_waiting'] }} antrean menunggu</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Rawat Inap Aktif</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ number_format($metrics['active_admissions']) }}</div>
            <a href="{{ route('admin.inpatient.index') }}" class="text-[11px] text-teal-600 hover:underline mt-1 inline-block">Keterisian Tempat Tidur &rarr;</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Piutang Tagihan Terbuka</span>
            <div class="text-2xl font-black font-mono text-amber-600">Rp {{ number_format($metrics['unpaid_invoices_amount'], 0, ',', '.') }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">{{ $metrics['unpaid_invoices_count'] }} tagihan belum lunas</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Dokter Spesialis Aktif</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ number_format($metrics['doctors_count']) }}</div>
            <a href="{{ route('admin.doctors.index') }}" class="text-[11px] text-teal-600 hover:underline mt-1 inline-block">Kelola Jadwal & Dokter &rarr;</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Resep Menunggu Farmasi</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ number_format($metrics['pending_prescriptions']) }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">Antrean dispensing instalasi farmasi</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Pemeriksaan Lab Pending</span>
            <div class="text-2xl font-black font-mono text-slate-900">{{ number_format($metrics['pending_lab_orders']) }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">Spesimen dalam proses analisis</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Peringatan Stok Obat Menipis</span>
            <div class="text-2xl font-black font-mono {{ $metrics['low_stock_medicines'] > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                {{ number_format($metrics['low_stock_medicines']) }}
            </div>
            <span class="text-[11px] text-slate-500 block mt-1">Obat di bawah batas minimum</span>
        </div>
    </div>

    <!-- 2 Column Section: Clinics & Recent Appointments -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Clinics Today Count -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Beban Pelayanan Poliklinik Hari Ini
                    </h3>
                    <a href="{{ route('admin.clinics.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Kelola Poli &rarr;</a>
                </div>

                <div class="space-y-3">
                    @foreach($clinics as $c)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-slate-900 block">{{ $c->name }}</span>
                                <span class="text-slate-400 font-mono">{{ $c->code }} &bull; {{ $c->location ?? 'Gedung Utama' }}</span>
                            </div>
                            <div class="text-right">
                                <span class="font-mono font-bold text-sm text-teal-800 bg-teal-50 border border-teal-200 px-2.5 py-0.5 rounded">
                                    {{ $c->today_count }} Pasien
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Appointments -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Janji Temu Terkini
                    </h3>
                    <a href="{{ route('admin.appointments.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Semua Janji &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse($recentAppointments as $app)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                            <div>
                                <div class="font-bold text-slate-900">{{ $app->patient->full_name }}</div>
                                <div class="text-slate-500 font-mono">{{ $app->clinic->name }} &bull; {{ substr($app->appointment_time, 0, 5) }} WIB</div>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-200 text-slate-700">
                                    {{ $app->status_label }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic py-4 text-center">Belum ada transaksi janji temu.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
