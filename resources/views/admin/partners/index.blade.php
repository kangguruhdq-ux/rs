@extends('layouts.portal')

@section('title', 'Kelola Rekanan Asuransi & BPJS')
@section('page-title', 'Rekanan Asuransi & BPJS')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Mitra Asuransi & Korporasi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola data BPJS Kesehatan, BPJS Ketenagakerjaan, dan asuransi swasta rekanan rumah sakit.</p>
        </div>
        <a href="{{ route('admin.partners.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Mitra Baru
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Nama Mitra</th>
                        <th class="px-6 py-4">Jenis Penjamin</th>
                        <th class="px-6 py-4">Sistem Klaim</th>
                        <th class="px-6 py-4">Hotline / Kontak</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($partners as $p)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900 text-xs">{{ $p->name }}</div>
                                <div class="text-[11px] text-slate-400 line-clamp-1">{{ $p->description ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs">
                                @php
                                    $tColor = match($p->type) {
                                        'BPJS' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'ASURANSI' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        default => 'bg-purple-50 text-purple-700 border-purple-200',
                                    };
                                @endphp
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $tColor }}">
                                    {{ $p->type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-slate-800">
                                {{ $p->claim_system }}
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-slate-600">
                                {{ $p->contact_number ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $p->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $p->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.partners.edit', $p) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.partners.destroy', $p) }}" onsubmit="return confirm('Hapus mitra {{ $p->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400 text-xs">
                                Belum ada data mitra asuransi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $partners->links() }}
        </div>
    </div>
</div>
@endsection
