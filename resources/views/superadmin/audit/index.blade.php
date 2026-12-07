@extends('layouts.portal')

@section('title', 'Audit Log Sistem')
@section('page-title', 'Jejak Audit Keamanan (Audit Trail)')

@section('content')
<div class="space-y-6" x-data="{ clearModal: false }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Jejak Audit Aktivitas & Keamanan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Catatan audit log permanen (append-only) untuk seluruh mutasi data sensitif, rekam medis, keuangan, dan otorisasi pengguna.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route(request()->routeIs('admin.*') ? 'admin.audit.export' : 'superadmin.audit.export', request()->all()) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-xl transition-colors shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
            <button @click="clearModal = true" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 rounded-xl transition-colors">
                <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Bersihkan Log
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ url()->current() }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-56">
                <input type="text" name="action" value="{{ request('action') }}" placeholder="Cari tipe aksi (cth: LOGIN, USER_UPDATED, DISPENSE)..." class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden font-mono">
            </div>
            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl transition-colors">
                Filter
            </button>
            @if(request('action'))
                <a href="{{ url()->current() }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-xl transition-colors">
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
                                    @if($log->user)
                                        <div class="font-sans font-bold text-slate-800">{{ $log->user->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $log->user->username }} ({{ $log->user->role }})</div>
                                    @else
                                        <span class="text-slate-400 italic">Sistem / Anonim</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-1 rounded-md text-[10px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-600 font-sans">
                                    @if($log->auditable_type)
                                        <span class="text-xs">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 max-w-xs truncate">
                                    @if($log->new_values || $log->old_values)
                                        <details class="cursor-pointer">
                                            <summary class="text-teal-600 hover:text-teal-700 text-[11px] font-sans font-semibold">Lihat Payload JSON</summary>
                                            <div class="mt-2 p-2 bg-slate-900 text-slate-200 rounded-lg text-[10px] overflow-x-auto max-h-40">
                                                @if($log->old_values)
                                                    <div class="text-amber-400 font-bold mb-1">Old:</div>
                                                    <pre>{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                @endif
                                                @if($log->new_values)
                                                    <div class="text-emerald-400 font-bold mt-2 mb-1">New:</div>
                                                    <pre>{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                @endif
                                            </div>
                                        </details>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap text-slate-400 text-[11px]">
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

    <!-- Modal Pembersihan Log Audit -->
    <div x-show="clearModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 text-left shadow-2xl space-y-4" @click.away="clearModal = false">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Bersihkan Jejak Audit</h3>
                    <p class="text-xs text-slate-500">Pilih opsi pembersihan riwayat catatan log sistem.</p>
                </div>
            </div>

            <form method="POST" action="{{ route(request()->routeIs('admin.*') ? 'admin.audit.clear' : 'superadmin.audit.clear') }}" class="space-y-4">
                @csrf
                <div class="space-y-2">
                    <label class="flex items-start gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="radio" name="mode" value="older_30" checked class="mt-0.5 text-teal-600 focus:ring-teal-500">
                        <div>
                            <span class="text-xs font-bold text-slate-800 block">Hapus log lebih lama dari 30 hari</span>
                            <span class="text-[11px] text-slate-400 block">Membersihkan riwayat log yang berusia lebih dari 1 bulan lalu (Direkomendasikan).</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="radio" name="mode" value="older_7" class="mt-0.5 text-teal-600 focus:ring-teal-500">
                        <div>
                            <span class="text-xs font-bold text-slate-800 block">Hapus log lebih lama dari 7 hari</span>
                            <span class="text-[11px] text-slate-400 block">Menyimpan hanya log aktivitas seminggu terakhir.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3 rounded-xl border border-red-200 hover:bg-red-50/50 cursor-pointer">
                        <input type="radio" name="mode" value="all" class="mt-0.5 text-red-600 focus:ring-red-500">
                        <div>
                            <span class="text-xs font-bold text-red-700 block">Hapus Seluruh Log Audit (Truncate)</span>
                            <span class="text-[11px] text-red-500 block">Peringatan: Seluruh riwayat audit akan dihapus tanpa sisa kecuali catatan audit pembersihan ini.</span>
                        </div>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="clearModal = false" class="px-4 py-2 border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold shadow-xs transition-colors">
                        Konfirmasi & Bersihkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
