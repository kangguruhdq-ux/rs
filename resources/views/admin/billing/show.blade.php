@extends('layouts.portal')

@section('title', 'Detail Tagihan #' . $invoice->invoice_number)
@section('page-title', 'Rincian Tagihan & Kasir')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ payModal: false }">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.billing.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Tagihan
        </a>

        @php
            $balanceDue = max(0, $invoice->total_amount - $invoice->paid_amount);
        @endphp

        <div class="flex items-center gap-2">
            <a href="{{ route('patient.invoices.pdf', $invoice) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                PDF Kuitansi
            </a>
            @if($balanceDue > 0 && $invoice->status !== 'CANCELLED')
                <button type="button" @click="payModal = true" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs transition-colors shadow-xs">
                    Catat Pembayaran Kasir
                </button>
                <form method="POST" action="{{ route('admin.billing.invoices.cancel', $invoice) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan tagihan {{ $invoice->invoice_number }}?')">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold text-xs transition-colors">
                        Batalkan
                    </button>
                </form>
            @endif
            @if($invoice->status !== 'PAID')
                <form method="POST" action="{{ route('admin.billing.invoices.destroy', $invoice) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus faktur {{ $invoice->invoice_number }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3.5 py-2 rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs transition-colors">
                        Hapus Faktur
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Invoice Main Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-mono font-bold text-teal-300 bg-teal-500/20 border border-teal-500/40 px-2.5 py-1 rounded inline-block mb-1">
                    {{ $invoice->invoice_number }}
                </span>
                <h2 class="text-2xl font-bold">{{ $invoice->patient->full_name }}</h2>
                <div class="text-xs text-slate-300 font-mono mt-1">
                    No. RM: {{ $invoice->patient->medical_record_number }} &bull; Tgl Terbit: {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d/m/Y') }}
                </div>
            </div>

            <div class="text-left sm:text-right">
                <span class="text-xs uppercase text-slate-400 block font-medium">Status Faktur</span>
                <span class="text-sm font-black uppercase px-3 py-1 rounded-full inline-block mt-0.5 {{ $invoice->status === 'PAID' ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }}">
                    {{ $invoice->status }}
                </span>
            </div>
        </div>

        <!-- Items Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Deskripsi Layanan</th>
                        <th class="px-6 py-4 text-center">Tipe</th>
                        <th class="px-6 py-4 text-right">Tarif Satuan</th>
                        <th class="px-6 py-4 text-center">Qty</th>
                        <th class="px-6 py-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($invoice->items as $item)
                        <tr>
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $item->item_name }}</td>
                            <td class="px-6 py-4 text-center font-mono text-xs text-slate-500">{{ $item->item_type }}</td>
                            <td class="px-6 py-4 text-right font-mono text-xs">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center font-mono text-xs">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-right font-mono font-bold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-6 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="text-xs space-y-1">
                <div>Sudah Dibayar: <strong class="font-mono text-emerald-600 font-bold">Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}</strong></div>
                <div>Sisa Piutang: <strong class="font-mono text-amber-600 font-bold">Rp {{ number_format($balanceDue, 0, ',', '.') }}</strong></div>
            </div>
            <div class="text-right">
                <span class="text-xs text-slate-400 font-bold uppercase block">Total Akhir Faktur</span>
                <span class="text-2xl font-black font-mono text-slate-900">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Payments History -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-4">Riwayat Pembayaran Kasir</h3>
        @if($invoice->payments->isNotEmpty())
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($invoice->payments as $p)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <span class="font-mono font-bold text-slate-900">{{ $p->transaction_id }}</span> &bull;
                            <span class="font-semibold text-slate-800">{{ $p->payment_method }}</span>
                            <div class="text-slate-400">{{ \Carbon\Carbon::parse($p->payment_date)->format('d/m/Y H:i') }} &bull; Dicatat: {{ $p->recordedBy->name ?? 'Kasir' }}</div>
                        </div>
                        <div class="text-right">
                            <span class="font-mono font-bold text-emerald-600 text-sm block">Rp {{ number_format($p->amount, 0, ',', '.') }}</span>
                            <span class="text-[10px] font-bold uppercase text-slate-400">{{ $p->status }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Belum ada transaksi pembayaran yang tercatat.</p>
        @endif
    </div>

    <!-- Modal Catat Pembayaran Kasir -->
    <div x-show="payModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
        <div @click.away="payModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <h3 class="text-base font-bold text-slate-900 mb-1">Catat Transaksi Pembayaran Kasir</h3>
            <p class="text-xs text-slate-500 mb-4">Sisa yang harus dibayar: <strong class="font-mono font-bold text-slate-900">Rp {{ number_format($balanceDue, 0, ',', '.') }}</strong></p>

            <form method="POST" action="{{ route('admin.billing.payments.record', $invoice) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nominal Pembayaran <span class="text-red-500">*</span></label>
                    <input type="number" name="amount" value="{{ $balanceDue }}" max="{{ $balanceDue }}" min="1" required class="w-full p-2 border border-slate-300 rounded-lg text-xs font-mono focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Metode Pembayaran <span class="text-red-500">*</span></label>
                    <select name="payment_method" required class="w-full p-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden bg-white">
                        <option value="CASH">Tunai / Cash Kasir</option>
                        <option value="DEBIT">Kartu Debit</option>
                        <option value="TRANSFER">Transfer Bank</option>
                        <option value="BPJS">Klaim BPJS Kesehatan</option>
                        <option value="INSURANCE">Klaim Asuransi Rekanan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nomor Referensi Transaksi (Opsional)</label>
                    <input type="text" name="reference_number" placeholder="Cth: EDC-90123 / Kuitansi Fisik" class="w-full p-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Catatan Tambahan Kasir</label>
                    <input type="text" name="notes" placeholder="Catatan transaksi..." class="w-full p-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-teal-500 outline-hidden">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="payModal = false" class="px-3 py-1.5 border border-slate-300 rounded-lg text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-1.5 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-lg text-xs">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
