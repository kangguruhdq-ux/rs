@extends('layouts.portal')

@section('title', 'Manajemen Billing & Kasir')
@section('page-title', 'Keuangan & Tagihan Medis')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Pusat Tagihan & Kasir Rumah Sakit</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola piutang pelayanan medis, pencatatan transaksi kasir, dan penerbitan kuitansi resmi.</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Tagihan Terbit</span>
            <div class="text-2xl font-black font-mono text-slate-900">Rp {{ number_format($stats['total_invoiced'], 0, ',', '.') }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">Akumulasi seluruh faktur</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Kas Masuk Terbayar</span>
            <div class="text-2xl font-black font-mono text-emerald-600">Rp {{ number_format($stats['total_paid'], 0, ',', '.') }}</div>
            <span class="text-[11px] text-slate-500 block mt-1">Pembayaran lunas terkonfirmasi</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Tagihan Belum Lunas</span>
            <div class="text-2xl font-black font-mono text-amber-600">{{ number_format($stats['unpaid_count']) }} Invoice</div>
            <span class="text-[11px] text-slate-500 block mt-1">Menunggu pelunasan kasir</span>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.billing.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-56">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor invoice, nama pasien, atau No. RM..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
            </div>

            <div class="w-full sm:w-44">
                <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                    <option value="">Semua Status</option>
                    <option value="ISSUED" {{ request('status') == 'ISSUED' ? 'selected' : '' }}>ISSUED (Belum Bayar)</option>
                    <option value="PARTIALLY_PAID" {{ request('status') == 'PARTIALLY_PAID' ? 'selected' : '' }}>PARTIALLY_PAID</option>
                    <option value="PAID" {{ request('status') == 'PAID' ? 'selected' : '' }}>PAID (Lunas)</option>
                    <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-lg transition-colors">
                Filter
            </button>

            @if(request('search') || request('status'))
                <a href="{{ route('admin.billing.index') }}" class="px-3 py-2 border border-slate-300 hover:bg-slate-50 text-slate-600 font-semibold text-xs rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Invoices Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($invoices->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                Tidak ada data tagihan yang sesuai dengan filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Nomor Invoice</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Tanggal Terbit</th>
                            <th class="px-6 py-4 text-right">Total Tagihan</th>
                            <th class="px-6 py-4 text-right">Sudah Dibayar</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($invoices as $inv)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-xs text-slate-900">
                                    {{ $inv->invoice_number }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $inv->patient->full_name }}</div>
                                    <div class="text-xs font-mono text-slate-400">RM: {{ $inv->patient->medical_record_number }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($inv->issue_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-right font-mono font-bold text-xs text-slate-900">
                                    Rp {{ number_format($inv->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right font-mono text-xs font-bold text-emerald-600">
                                    Rp {{ number_format($inv->paid_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @php
                                        $badgeColor = match($inv->status) {
                                            'PAID' => 'bg-emerald-50 text-emerald-700',
                                            'PARTIALLY_PAID' => 'bg-amber-50 text-amber-700',
                                            'ISSUED' => 'bg-blue-50 text-blue-700',
                                            'CANCELLED' => 'bg-red-50 text-red-700',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                        {{ $inv->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs">
                                    <a href="{{ route('admin.billing.show', $inv) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold transition-colors">
                                        Rincian & Bayar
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
