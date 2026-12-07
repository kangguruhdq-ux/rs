@extends('layouts.portal')

@section('title', 'Master Data Poliklinik')
@section('page-title', 'Master Data Poliklinik')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Poliklinik Rawat Jalan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola departemen poliklinik, alokasi dokter spesialis, dan kode antrean.</p>
        </div>
        <a href="{{ route('admin.clinics.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Poliklinik Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Kode / Prefix</th>
                        <th class="px-6 py-4">Nama Poliklinik</th>
                        <th class="px-6 py-4">Lokasi Gedung</th>
                        <th class="px-6 py-4 text-center">Durasi Konsul</th>
                        <th class="px-6 py-4 text-center">Jumlah Dokter</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($clinics as $c)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono font-bold text-xs bg-slate-100 text-slate-800 px-2 py-1 rounded">
                                    {{ $c->code }} ({{ $c->queue_prefix }})
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $c->name }}</div>
                                <div class="text-xs text-slate-400 line-clamp-1">{{ $c->description ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                {{ $c->location ?? ($c->floor_location ?? 'Gedung Utama') }}
                            </td>
                            <td class="px-6 py-4 text-center font-mono text-xs">
                                {{ $c->consultation_duration ?? 20 }} Menit
                            </td>
                            <td class="px-6 py-4 text-center font-mono font-bold">
                                {{ $c->doctors_count }} Dokter
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $c->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $c->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.clinics.edit', $c) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.clinics.destroy', $c) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Poliklinik {{ $c->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold transition-colors">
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
            {{ $clinics->links() }}
        </div>
    </div>
</div>
@endsection
