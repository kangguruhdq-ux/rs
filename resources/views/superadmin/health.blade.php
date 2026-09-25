@extends('layouts.portal')

@section('title', 'Kesehatan Sistem & Telemetri')
@section('page-title', 'Status Sistem & Telemetri')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header Banner -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            @if($dbStatus && $publicStorageWritable && $privateStorageWritable && $failedJobs === 0)
                <div class="w-12 h-12 rounded-xl bg-emerald-100 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        Semua Subsistem Beroperasi Normal
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                            100% Sehat
                        </span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Basis data, media penyimpanan berkas privat, dan worker beroperasi sesuai SLA.</p>
                </div>
            @else
                <div class="w-12 h-12 rounded-xl bg-amber-100 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        Perhatian: Ada Komponen Perlu Diteliti
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                            Degradasi Terdeteksi
                        </span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Periksa log kegagalan job atau hak akses folder penyimpanan di bawah.</p>
                </div>
            @endif
        </div>

        <div class="flex items-center gap-2 self-start md:self-auto">
            <a href="{{ route('superadmin.health.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Muat Ulang Metrik
            </a>
            <a href="{{ route('superadmin.audit.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 rounded-lg transition-colors">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Audit Trail
            </a>
        </div>
    </div>

    <!-- Telemetry Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Database Health -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                    </div>
                    <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Basis Data MySQL</span>
                </div>
                @if($dbStatus)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Terhubung
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                        Terputus
                    </span>
                @endif
            </div>

            <div class="space-y-3 pt-2 border-t border-slate-100">
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Koneksi Driver:</span>
                    <span class="font-mono font-bold text-slate-800">{{ $systemInfo['db_connection'] }}</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Latensi Kueri (SELECT 1):</span>
                    <span class="font-mono font-bold {{ $dbLatency > 100 ? 'text-amber-600' : 'text-emerald-700' }}">{{ $dbLatency }} ms</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Integritas Transaksi:</span>
                    <span class="font-bold text-slate-700">ACID (InnoDB)</span>
                </div>
            </div>
        </div>

        <!-- Storage Health -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    </div>
                    <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Penyimpanan Berkas</span>
                </div>
                @if($publicStorageWritable && $privateStorageWritable)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Writable
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                        Read-Only Error
                    </span>
                @endif
            </div>

            <div class="space-y-3 pt-2 border-t border-slate-100">
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Public Disk (Asset):</span>
                    <span class="font-bold {{ $publicStorageWritable ? 'text-emerald-700' : 'text-red-600' }}">
                        {{ $publicStorageWritable ? 'Dapat Ditulis (OK)' : 'Izin Akses Ditolak' }}
                    </span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Private Disk (Medis/PDF):</span>
                    <span class="font-bold {{ $privateStorageWritable ? 'text-emerald-700' : 'text-red-600' }}">
                        {{ $privateStorageWritable ? 'Aman & Terisolasi (OK)' : 'Gagal Tulis' }}
                    </span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Protokol Keamanan:</span>
                    <span class="font-mono text-slate-700">RBAC Stream Auth</span>
                </div>
            </div>
        </div>

        <!-- Queue & Workers -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Antrean Pekerjaan</span>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-slate-100 text-slate-700">
                    {{ $systemInfo['queue_driver'] }}
                </span>
            </div>

            <div class="space-y-3 pt-2 border-t border-slate-100">
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Antrean Menunggu:</span>
                    <span class="font-mono font-bold text-slate-800">{{ $pendingJobs }} jobs</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Pekerjaan Gagal (Failed):</span>
                    <span class="font-mono font-bold {{ $failedJobs > 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $failedJobs }} jobs</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Driver Cache:</span>
                    <span class="font-mono font-bold text-slate-800">{{ $systemInfo['cache_driver'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Runtime Environment & Specs -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900">Spesifikasi Runtime & Konfigurasi Lingkungan</h3>
            <p class="text-xs text-slate-500 mt-0.5">Informasi lingkungan server PHP dan framework yang sedang aktif.</p>
        </div>

        <div class="p-6">
            <dl class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <dt class="text-xs text-slate-400 font-bold uppercase tracking-wider">Versi PHP</dt>
                    <dd class="mt-1 font-mono font-bold text-slate-800 text-sm">{{ $systemInfo['php_version'] }}</dd>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <dt class="text-xs text-slate-400 font-bold uppercase tracking-wider">Versi Laravel</dt>
                    <dd class="mt-1 font-mono font-bold text-slate-800 text-sm">{{ $systemInfo['laravel_version'] }}</dd>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <dt class="text-xs text-slate-400 font-bold uppercase tracking-wider">Environment</dt>
                    <dd class="mt-1 font-mono font-bold text-slate-800 text-sm uppercase">{{ $systemInfo['app_env'] }}</dd>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <dt class="text-xs text-slate-400 font-bold uppercase tracking-wider">Debug Mode</dt>
                    <dd class="mt-1 font-mono font-bold {{ $systemInfo['app_debug'] ? 'text-amber-600' : 'text-emerald-700' }} text-sm">
                        {{ $systemInfo['app_debug'] ? 'AKTIF (True)' : 'NONAKTIF (False)' }}
                    </dd>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <dt class="text-xs text-slate-400 font-bold uppercase tracking-wider">Zona Waktu (Timezone)</dt>
                    <dd class="mt-1 font-mono font-bold text-slate-800 text-sm">{{ $systemInfo['timezone'] }}</dd>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 sm:col-span-2 md:col-span-3">
                    <dt class="text-xs text-slate-400 font-bold uppercase tracking-wider">Waktu Server Saat Ini</dt>
                    <dd class="mt-1 font-mono font-bold text-slate-800 text-sm">{{ $systemInfo['current_time'] }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
