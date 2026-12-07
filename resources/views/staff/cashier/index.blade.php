@extends('layouts.portal')

@section('title', 'Loket Kasir & Pembayaran')
@section('page_title', 'Kasir & Penerimaan Pembayaran')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Loket Kasir & Penerimaan Pasien</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola pelunasan invoice medis, pencatatan pembayaran multi-metode (Tunai/QRIS/Debit/BPJS), dan cetak kwitansi resmi.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.billing.index') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
                Rekap Keuangan Lengkap
            </a>
        </div>
    </div>

    {{-- Metrics Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-2xs">
            <div class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Penerimaan Hari Ini</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">Rp {{ number_format($counts['today_revenue'], 0, ',', '.') }}</div>
            <div class="text-[11px] text-emerald-600 mt-0.5">{{ $counts['today_transactions'] }} transaksi lunas</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-amber-100 shadow-2xs">
            <div class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Tagihan Belum Lunas</div>
            <div class="text-2xl font-black text-amber-700 mt-1">{{ $counts['unpaid'] }}</div>
            <div class="text-[11px] text-amber-600 mt-0.5">Menunggu pembayaran loket</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-blue-100 shadow-2xs">
            <div class="text-[11px] font-bold text-blue-600 uppercase tracking-wider">Total Piutang Berjalan</div>
            <div class="text-2xl font-black text-blue-700 mt-1">Rp {{ number_format($counts['total_receivable'], 0, ',', '.') }}</div>
            <div class="text-[11px] text-blue-500 mt-0.5">Dari tagihan terbit</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Invoice Selesai Lunas</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $counts['paid'] }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Dari {{ $counts['all'] }} total invoice</div>
        </div>
    </div>

    {{-- Filter Tabs & Search --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs space-y-3">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            {{-- Tabs --}}
            <div class="flex flex-wrap items-center gap-1.5">
                <a href="{{ route('staff.cashier.index', ['status' => 'UNPAID']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ $status === 'UNPAID' ? 'bg-teal-700 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    <span>Menunggu Pembayaran</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono {{ $status === 'UNPAID' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $counts['unpaid'] }}
                    </span>
                </a>
                <a href="{{ route('staff.cashier.index', ['status' => 'PAID']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ $status === 'PAID' ? 'bg-teal-700 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    <span>Sudah Lunas</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono {{ $status === 'PAID' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $counts['paid'] }}
                    </span>
                </a>
                <a href="{{ route('staff.cashier.index', ['status' => 'ALL']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ $status === 'ALL' ? 'bg-teal-700 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    <span>Semua Tagihan</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono {{ $status === 'ALL' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $counts['all'] }}
                    </span>
                </a>
            </div>

            {{-- Search Bar --}}
            <form method="GET" action="{{ route('staff.cashier.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Invoice, RM, nama..." class="w-full text-xs pl-8 pr-3 py-2 border border-slate-300 rounded-xl focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit" class="px-3 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('staff.cashier.index', ['status' => $status]) }}" class="px-2 py-2 text-xs text-rose-600 hover:bg-rose-50 rounded-xl transition">Reset</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Invoices Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
        @if($invoices->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <div class="text-slate-500 font-bold text-sm">Tidak ada tagihan yang ditemukan</div>
                <div class="text-xs text-slate-400 mt-1">Belum ada invoice yang sesuai dengan kriteria filter ini.</div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3.5">No. Invoice</th>
                            <th class="px-5 py-3.5">Pasien</th>
                            <th class="px-5 py-3.5">Tanggal Terbit</th>
                            <th class="px-5 py-3.5">Total Tagihan</th>
                            <th class="px-5 py-3.5">Sudah Dibayar</th>
                            <th class="px-5 py-3.5">Sisa Kurang</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($invoices as $inv)
                            @php
                                $remaining = max(0, $inv->total_amount - $inv->paid_amount);
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-4 whitespace-nowrap font-mono font-bold text-slate-900">
                                    {{ $inv->invoice_number }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-bold text-slate-900">{{ $inv->patient->full_name }}</div>
                                    <div class="text-[11px] font-mono text-slate-400">RM: {{ $inv->patient->patient_number }} &bull; NIK: {{ $inv->patient->nik }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-slate-500">
                                    {{ \Carbon\Carbon::parse($inv->issue_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap font-bold text-slate-900">
                                    Rp {{ number_format($inv->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap font-medium text-emerald-600">
                                    Rp {{ number_format($inv->paid_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap font-bold {{ $remaining > 0 ? 'text-amber-600' : 'text-slate-400' }}">
                                    Rp {{ number_format($remaining, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if($inv->status === 'PAID')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            LUNAS
                                        </span>
                                    @elseif($inv->status === 'PARTIALLY_PAID')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                            SEBAGIAN
                                        </span>
                                    @elseif($inv->status === 'CANCELLED')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            DIBATALKAN
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            BELUM LUNAS
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <a href="{{ route('staff.cashier.show', $inv) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl {{ $inv->status === 'PAID' ? 'bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold' : 'bg-teal-600 hover:bg-teal-700 text-white font-bold shadow-xs' }} text-xs transition">
                                        {{ $inv->status === 'PAID' ? 'Lihat Detail & Kwitansi' : 'Proses Kasir →' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
