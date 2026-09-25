@extends('layouts.portal')

@section('title', 'Audit Log Sistem')
@section('page-title', 'Jejak Audit Keamanan (Audit Trail)')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Jejak Audit Aktivitas & Keamanan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Catatan audit log permanen (append-only) untuk seluruh mutasi data sensitif, rekam medis, keuangan, dan otorisasi pengguna.</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-mono font-bold bg-purple-50 text-purple-700 border border-purple-200">
            IMMUTABLE LOGS
        </span>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('superadmin.audit.index') }}" class="flex items-center gap-3">
            <div class="flex-1">
                <input type="text" name="action" value="{{ request('action') }}" placeholder="Cari tipe aksi (cth: LOGIN, AMENDMENT, DISPENSE)..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden font-mono">
            </div>
            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Filter
            </button>
            @if(request('action'))
                <a href="{{ route('superadmin.audit.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($logs->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada data log yang tercatat.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Waktu (WIB)</th>
                            <th class="px-6 py-4">Pengguna (Aktor)</th>
                            <th class="px-6 py-4">Tindakan / Aksi</th>
                            <th class="px-6 py-4">Objek / Modul</th>
                            <th class="px-6 py-4">Perubahan Nilai (Diff)</th>
                            <th class="px-6 py-4 text-right">Alamat IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-mono">
                        @foreach($logs as $log)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-slate-500">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <strong class="text-slate-900 font-sans font-bold block">{{ $log->user->name ?? 'Sistem Otomatis' }}</strong>
                                    <span class="text-slate-400 text-[11px]">{{ $log->user->username ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-2 py-0.5 rounded font-bold text-xs bg-slate-100 text-slate-800">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-700">
                                    {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id ?? '-' }}
                                </td>
                                <td class="px-6 py-4 max-w-xs truncate text-[11px] text-slate-500" title="{{ json_encode(['old' => $log->old_values, 'new' => $log->new_values]) }}">
                                    @if($log->new_values)
                                        {{ Str::limit(json_encode($log->new_values), 60) }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-slate-400">
                                    {{ $log->ip_address ?? '127.0.0.1' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
