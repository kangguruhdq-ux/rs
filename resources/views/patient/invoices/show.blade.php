@extends('layouts.portal')

@section('title', 'Kuitansi #' . $invoice->invoice_number)
@section('page-title', 'Rincian Tagihan Medis')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('patient.invoices.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Tagihan
        </a>
    </div>

    <!-- Main Invoice Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <!-- Invoice Header -->
        <div class="p-6 sm:p-8 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <span class="text-xs font-mono font-bold px-2.5 py-1 rounded bg-teal-500/20 text-teal-300 border border-teal-500/40 inline-block mb-2">
                    NO: {{ $invoice->invoice_number }}
                </span>
                <h2 class="text-2xl font-bold">Faktur & Bukti Pembayaran Resmi</h2>
                <p class="text-xs text-slate-300 mt-1">
                    Tanggal Terbit: {{ \Carbon\Carbon::parse($invoice->issue_date)->isoFormat('D MMMM Y') }}
                </p>
            </div>

            <div class="sm:text-right">
                <span class="text-xs uppercase tracking-wider text-slate-400 block mb-1">Status Pembayaran</span>
                @php
                    $invBadge = match($invoice->status) {
                        'PAID' => 'bg-emerald-500 text-white',
                        'PARTIALLY_PAID' => 'bg-amber-500 text-white',
                        'ISSUED' => 'bg-blue-500 text-white',
                        'CANCELLED' => 'bg-red-500 text-white',
                        default => 'bg-slate-700 text-white',
                    };
                @endphp
                <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $invBadge }}">
                    {{ $invoice->status }}
                </span>
            </div>
        </div>

        <!-- Meta Grid -->
        <div class="p-6 sm:p-8 border-b border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Keterangan Layanan</span>
                @if($invoice->appointment)
                    <p class="text-sm font-bold text-slate-900">{{ $invoice->appointment->clinic->name }}</p>
                    <p class="text-xs text-teal-600 font-medium">Dokter: {{ $invoice->appointment->doctor->full_name }}</p>
                @else
                    <p class="text-sm font-bold text-slate-900">Pelayanan Rumah Sakit</p>
                @endif
            </div>

            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Batas Waktu Pelunasan</span>
                <p class="text-sm font-bold text-slate-900">{{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->isoFormat('D MMMM Y') : 'Hari ini' }}</p>
            </div>

            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Metode Penjaminan</span>
                <p class="text-sm font-bold text-slate-900">{{ $invoice->appointment->payment_type ?? 'MANDIRI' }}</p>
            </div>
        </div>

        <!-- Items Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Deskripsi Item / Layanan</th>
                        <th class="px-6 py-4 text-center">Kategori</th>
                        <th class="px-6 py-4 text-right">Tarif Satuan</th>
                        <th class="px-6 py-4 text-center">Jumlah</th>
                        <th class="px-6 py-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoice->items as $item)
                        <tr>
                            <td class="px-6 py-4 font-semibold text-slate-900">
                                {{ $item->item_name }}
                            </td>
                            <td class="px-6 py-4 text-center text-xs font-mono text-slate-500">
                                {{ $item->item_type }}
                            </td>
                            <td class="px-6 py-4 text-right font-mono text-xs text-slate-700">
                                Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center font-mono text-xs text-slate-700">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-6 py-4 text-right font-mono font-bold text-slate-900">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-slate-400 italic">Tidak ada rincian item.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Summary Totals -->
        <div class="p-6 sm:p-8 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="space-y-1">
                @php
                    $balanceDue = max(0, $invoice->total_amount - $invoice->paid_amount);
                @endphp
                <div class="text-xs text-slate-500">
                    Total Sudah Dibayar: <strong class="font-mono text-emerald-600">Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}</strong>
                </div>
                <div class="text-xs text-slate-500">
                    Sisa Tagihan: <strong class="font-mono text-amber-600">Rp {{ number_format($balanceDue, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Total Akhir</span>
                <span class="text-2xl font-black font-mono text-slate-900">
                    Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <!-- Actions -->
        <div class="p-6 sm:p-8 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('patient.invoices.pdf', $invoice) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Unduh Kuitansi PDF
            </a>

            @if($balanceDue > 0)
                <a href="{{ route('patient.invoices.pay-simulator', $invoice) }}" class="px-6 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs transition-colors shadow-xs">
                    Bayar Sekarang (Rp {{ number_format($balanceDue, 0, ',', '.') }})
                </a>
            @endif
        </div>
    </div>

    <!-- Payments History -->
    @if($invoice->payments->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-4">Riwayat Transaksi Masuk</h3>
            <div class="divide-y divide-slate-100">
                @foreach($invoice->payments as $pay)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-mono font-bold text-slate-800">{{ $pay->transaction_id }}</span>
                            <span class="text-slate-500 block">{{ $pay->payment_method }} &bull; {{ $pay->payment_date ? \Carbon\Carbon::parse($pay->payment_date)->format('d/m/Y H:i') : $pay->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-mono font-bold text-emerald-600 text-sm">
                                Rp {{ number_format($pay->amount, 0, ',', '.') }}
                            </span>
                            <span class="block text-[11px] text-slate-400 uppercase font-semibold">{{ $pay->status }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
