@extends('layouts.portal')

@section('title', 'Cadangan & Pemulihan Database')
@section('page-title', 'Cadangan & Integritas Basis Data')

@section('content')
<div class="space-y-6" x-data="{ backupModal: false }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Arsip Cadangan Database (Private Storage)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola berkas dump SQL terenkripsi, verifikasi integritas hash SHA-256, dan download cadangan.</p>
        </div>
        <button type="button" @click="backupModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
            Buat Cadangan Database Baru (Dump)
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <strong class="font-bold block mb-1">Gagal Operasi Backup:</strong>
            <ul class="list-disc pl-5 space-y-1 text-xs">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Backups Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($backups->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Belum ada arsip cadangan basis data yang dibuat.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Kode & Nama Berkas</th>
                            <th class="px-6 py-4">Ukuran</th>
                            <th class="px-6 py-4">Integritas Hash (SHA-256)</th>
                            <th class="px-6 py-4">Dibuat Oleh</th>
                            <th class="px-6 py-4">Waktu Pembuatan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-mono text-xs">
                        @foreach($backups as $b)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-900 block font-sans">{{ $b->backup_code }}</span>
                                    <span class="text-slate-400 text-[11px]">{{ $b->filename }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-700">
                                    {{ round($b->file_size / 1024, 1) }} KB
                                </td>
                                <td class="px-6 py-4 max-w-xs truncate text-[11px] text-slate-500 select-all" title="{{ $b->file_hash }}">
                                    {{ Str::limit($b->file_hash, 24) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-sans text-slate-800">
                                    {{ $b->createdBy->name ?? 'Super Admin' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-500">
                                    {{ $b->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-sans">
                                    <div class="flex items-center justify-end gap-2">
                                        <form method="POST" action="{{ route('superadmin.backup.verify', $b) }}">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-lg border border-teal-300 bg-teal-50 hover:bg-teal-100 text-teal-800 font-bold text-xs">
                                                Cek SHA-256
                                            </button>
                                        </form>
                                        <a href="{{ route('superadmin.backup.download', $b) }}" class="px-2.5 py-1 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs">
                                            Unduh
                                        </a>
                                        <form method="POST" action="{{ route('superadmin.backup.destroy', $b) }}" onsubmit="return confirm('Hapus permanen berkas cadangan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg border border-red-300 bg-red-50 hover:bg-red-100 text-red-700 font-bold text-xs">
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
                {{ $backups->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Create Backup -->
    <div x-show="backupModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="backupModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <h3 class="text-base font-bold text-slate-900 mb-1">Buat Dump Cadangan Basis Data</h3>
            <p class="text-xs text-slate-500 mb-4">Berkas akan disimpan dalam penyimpanan lokal privat terisolasi dan dihitung hash SHA-256 untuk pencegahan manipulasi.</p>

            <form method="POST" action="{{ route('superadmin.backup.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Catatan Tambahan Cadangan</label>
                    <input type="text" name="notes" placeholder="Cth: Backup sebelum pemeliharaan rutin..." class="w-full p-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="backupModal = false" class="px-3 py-1.5 border border-slate-300 rounded-lg text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-lg text-xs">Eksekusi Dump Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
