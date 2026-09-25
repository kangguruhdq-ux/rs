@extends('layouts.portal')

@section('title', 'Tagihan & Kuitansi Pasien')
@section('page-title', 'Tagihan & Pembayaran')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Daftar Tagihan & Pembayaran Medis</h2>
        <p class="text-xs text-slate-500 mt-0.5">Kelola riwayat tagihan biaya konsultasi, obat-obatan, laboratorium, dan kamar rawat inap.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if($invoices->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1">Belum Ada Tagihan</h3>
                <p class="text-xs text-slate-500">Tidak ada tagihan atau kuitansi yang tercatat atas nama Anda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Nomor Invoice</th>
                            <th class="px-6 py-4">Tanggal Terbit</th>
                            <th class="px-6 py-4 text-right">Total Tagihan</th>
                            <th class="px-6 py-4 text-right">Sisa Tagihan</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($invoices as $inv)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs text-slate-900 bg-slate-100 px-2.5 py-1 rounded-md">
                                        {{ $inv->invoice_number }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-700">
                                    {{ \Carbon\Carbon::parse($inv->issue_date)->isoFormat('D MMMM Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-bold text-slate-900">
                                    Rp {{ number_format($inv->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-bold">
                                    @php
                                        $unpaid = max(0, $inv->total_amount - $inv->paid_amount);
                                    @endphp
                                    <span class="{{ $unpaid > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                                        Rp {{ number_format($unpaid, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @php
                                        $invBadge = match($inv->status) {
                                            'PAID' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'PARTIALLY_PAID' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'ISSUED' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'CANCELLED' => 'bg-red-50 text-red-700 border-red-200',
                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $invBadge }}">
                                        {{ $inv->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($unpaid > 0)
                                            <a href="{{ route('patient.invoices.pay-simulator', $inv) }}" class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs transition-colors">
                                                Bayar
                                            </a>
                                        @endif
                                        <a href="{{ route('patient.invoices.show', $inv) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                            Rincian
                                        </a>
                                        <a href="{{ route('patient.invoices.pdf', $inv) }}" title="Download Kuitansi PDF" class="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </a>
                                    </div>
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
