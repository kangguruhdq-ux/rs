@extends('layouts.portal')

@section('title', 'Pesan Pengunjung & Pengaduan')
@section('page-title', 'Kelola Pesan Pengunjung')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Pesan Masuk & Aspirasi Pengunjung</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pantau dan tindak lanjuti kritik, saran, pertanyaan layanan, dan pengaduan dari masyarakat melalui form kontak website.</p>
        </div>
    </div>

    @if(isset($stats))
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-400 block uppercase tracking-wider">Total Pesan</span>
            <span class="text-2xl font-extrabold text-slate-900 font-mono mt-1 block">{{ number_format($stats['total']) }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-amber-600 block uppercase tracking-wider">Pesan Baru (Belum Dibaca)</span>
            <span class="text-2xl font-extrabold text-amber-700 font-mono mt-1 block">{{ number_format($stats['new']) }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-emerald-600 block uppercase tracking-wider">Sudah Ditindaklanjuti</span>
            <span class="text-2xl font-extrabold text-emerald-700 font-mono mt-1 block">{{ number_format($stats['replied']) }}</span>
        </div>
    </div>
    @endif

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.contact-messages.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-56">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pengirim, email, atau isi pesan..." class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <div class="w-full sm:w-44">
                <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Status</option>
                    <option value="NEW" {{ request('status') === 'NEW' ? 'selected' : '' }}>Pesan Baru</option>
                    <option value="READ" {{ request('status') === 'READ' ? 'selected' : '' }}>Sudah Dibaca</option>
                    <option value="REPLIED" {{ request('status') === 'REPLIED' ? 'selected' : '' }}>Terbalas</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl transition-colors">
                Filter
            </button>

            @if(request('search') || request('status'))
                <a href="{{ route('admin.contact-messages.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-xl transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Messages Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($messages->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada pesan pengunjung yang ditemukan.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Pengirim</th>
                            <th class="px-6 py-4">Subjek & Pesan</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($messages as $msg)
                            <tr class="hover:bg-slate-50/70 transition-colors {{ $msg->status === 'NEW' ? 'bg-teal-50/20 font-semibold' : '' }}">
                                <td class="px-6 py-4 text-xs whitespace-nowrap text-slate-500 font-mono">
                                    {{ $msg->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $msg->name }}</div>
                                    <div class="text-slate-400">{{ $msg->email }}</div>
                                    @if($msg->phone)
                                        <div class="text-[11px] text-teal-700 font-mono">{{ $msg->phone }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 max-w-sm">
                                    <div class="font-bold text-slate-900 text-xs truncate">{{ $msg->subject }}</div>
                                    <div class="text-xs text-slate-500 line-clamp-1 mt-0.5 font-normal">{{ $msg->message }}</div>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @php
                                        $badge = match($msg->status) {
                                            'NEW' => 'bg-amber-100 text-amber-800 border-amber-200',
                                            'READ' => 'bg-slate-100 text-slate-700 border-slate-200',
                                            'REPLIED' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badge }}">
                                        {{ $msg->status === 'NEW' ? 'Pesan Baru' : ($msg->status === 'REPLIED' ? 'Terbalas' : 'Dibaca') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.contact-messages.show', $msg) }}" class="px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 hover:bg-teal-100 text-teal-700 font-semibold text-xs transition-colors">
                                            Buka Pesan
                                        </a>
                                        <form method="POST" action="{{ route('admin.contact-messages.destroy', $msg) }}" onsubmit="return confirm('Hapus pesan dari {{ $msg->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs transition-colors">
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
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
