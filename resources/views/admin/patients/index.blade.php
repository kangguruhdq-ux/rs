@extends('layouts.portal')

@section('title', 'Master Pasien')
@section('page-title', 'Master Data Pasien')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Arsip Pasien Terdaftar</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola identitas pasien, nomor rekam medis unik (RM), riwayat kunjungan, dan data penjamin.</p>
        </div>
        <a href="{{ route('admin.patients.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Daftarkan Pasien Baru
        </a>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.patients.index') }}" class="flex items-center gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pasien, No. RM, NIK, atau nomor telepon..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>
            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.patients.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Patients Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($patients->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada data pasien yang sesuai dengan kata kunci pencarian.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">No. RM</th>
                            <th class="px-6 py-4">Nama Pasien</th>
                            <th class="px-6 py-4">NIK</th>
                            <th class="px-6 py-4">Gender & Usia</th>
                            <th class="px-6 py-4">Kontak / Telepon</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($patients as $p)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs bg-teal-50 text-teal-800 border border-teal-200 px-2 py-0.5 rounded">
                                        {{ $p->medical_record_number }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $p->full_name }}</div>
                                    <div class="text-[11px] text-slate-400">Gol. Darah: {{ $p->blood_type ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-slate-600">
                                    {{ $p->nik }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    {{ $p->gender === 'M' ? 'Laki-laki' : 'Perempuan' }},
                                    {{ \Carbon\Carbon::parse($p->date_of_birth)->age }} th
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div>{{ $p->phone }}</div>
                                    <div class="text-slate-400">{{ $p->user->email ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.patients.show', $p) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                            Profil & RM
                                        </a>
                                        <a href="{{ route('admin.patients.edit', $p) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.patients.destroy', $p) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pasien {{ $p->full_name }} (RM: {{ $p->medical_record_number }})?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold transition-colors">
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
                {{ $patients->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
