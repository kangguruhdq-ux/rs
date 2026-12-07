@extends('layouts.portal')

@section('title', 'Proses Kasir - ' . $invoice->invoice_number)
@section('page_title', 'Loket Kasir & Pembayaran Invoice')

@section('content')
@php
    $remaining = max(0, $invoice->total_amount - $invoice->paid_amount);
@endphp

<div class="space-y-6" x-data="{ voidModal: false, refundModal: false, selectedPaymentId: null, selectedPaymentNumber: '', maxRefund: 0 }">
    {{-- Header Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('staff.cashier.index') }}" class="p-1 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h2 class="text-xl font-black text-slate-900 font-mono tracking-tight">{{ $invoice->invoice_number }}</h2>
                @if($invoice->status === 'PAID')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">LUNAS</span>
                @elseif($invoice->status === 'PARTIALLY_PAID')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">SEBAGIAN</span>
                @elseif($invoice->status === 'CANCELLED')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">DIBATALKAN</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">BELUM DIBAYAR</span>
                @endif
            </div>
            <div class="text-xs text-slate-500 mt-1 pl-7">
                Diterbitkan pada {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') }} &bull; Jatuh Tempo: {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.billing.pdf', $invoice) }}" class="inline-flex items-center gap-2 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
                <svg class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Unduh PDF Tagihan
            </a>
        </div>
    </div>

    {{-- Billing Financial Overview --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Tagihan (Bruto)</div>
            <div class="text-2xl font-black text-slate-900 mt-1">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">{{ count($invoice->items) }} rincian tindakan medis/obat</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-2xs">
            <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Sudah Terbayar (Netto)</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}</div>
            <div class="text-[11px] text-emerald-600 mt-0.5">{{ $invoice->payments->where('status', 'PAID')->count() }} transaksi pembayaran</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border {{ $remaining > 0 ? 'border-amber-200 bg-amber-50/20' : 'border-slate-200/80' }} shadow-2xs">
            <div class="text-xs font-bold {{ $remaining > 0 ? 'text-amber-700' : 'text-slate-400' }} uppercase tracking-wider">Sisa Kurang Bayar</div>
            <div class="text-2xl font-black {{ $remaining > 0 ? 'text-amber-700' : 'text-slate-400' }} mt-1">Rp {{ number_format($remaining, 0, ',', '.') }}</div>
            <div class="text-[11px] {{ $remaining > 0 ? 'text-amber-600 font-semibold' : 'text-slate-400' }} mt-0.5">
                {{ $remaining > 0 ? 'Harus dilunasi di loket' : 'Lunas tanpa tunggakan' }}
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Patient & Itemized Details --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Patient Card --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Data Pasien Pembayar</h3>
                    @if($invoice->appointment)
                        <span class="text-[11px] text-teal-700 font-bold bg-teal-50 px-2.5 py-0.5 rounded-full border border-teal-200">
                            Poli: {{ $invoice->appointment->clinic?->name ?? 'Rawat Jalan' }}
                        </span>
                    @elseif($invoice->admission)
                        <span class="text-[11px] text-purple-700 font-bold bg-purple-50 px-2.5 py-0.5 rounded-full border border-purple-200">
                            Rawat Inap: {{ $invoice->admission->bed?->bed_number ?? 'Bed' }}
                        </span>
                    @endif
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <div class="text-base font-bold text-slate-900">{{ $invoice->patient->full_name }}</div>
                        <div class="text-xs font-mono text-teal-700 font-semibold mt-0.5">RM: {{ $invoice->patient->patient_number }} &bull; NIK: {{ $invoice->patient->nik }}</div>
                    </div>
                    <div class="text-xs text-slate-500">
                        Telp / WA: <span class="font-medium text-slate-800">{{ $invoice->patient->phone ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Itemized Table --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
                <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Rincian Item Pelayanan Medis</h3>
                    <span class="text-[11px] text-slate-400 font-mono">{{ count($invoice->items) }} Layanan</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-3">Kategori</th>
                                <th class="px-5 py-3">Uraian / Layanan</th>
                                <th class="px-5 py-3 text-center">Jumlah</th>
                                <th class="px-5 py-3 text-right">Tarif Satuan</th>
                                <th class="px-5 py-3 text-right">Total Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($invoice->items as $it)
                                @php
                                    $catColor = match($it->item_type) {
                                        'CONSULTATION' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'MEDICINE' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'LAB' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                                        'RADIOLOGY' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        'BED' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'PROCEDURE' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $catColor }}">
                                            {{ $it->item_type }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 font-medium text-slate-800">
                                        {{ $it->item_name }}
                                    </td>
                                    <td class="px-5 py-3.5 text-center font-mono font-bold text-slate-700">
                                        {{ $it->quantity }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-mono text-slate-600">
                                        Rp {{ number_format($it->unit_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-mono font-bold text-slate-900">
                                        Rp {{ number_format($it->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 font-bold border-t border-slate-200 text-slate-800">
                            <tr>
                                <td colspan="4" class="px-5 py-3 text-right text-xs">Total Tagihan:</td>
                                <td class="px-5 py-3 text-right font-mono text-sm text-slate-900">
                                    Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Payment History Card --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs space-y-2">
                <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Riwayat Pembayaran & Kwitansi</h3>
                    <span class="text-[11px] text-slate-400 font-mono">{{ $invoice->payments->count() }} Transaksi</span>
                </div>
                @if($invoice->payments->isEmpty())
                    <div class="p-6 text-center text-xs text-slate-400">
                        Belum ada pembayaran yang dicatat untuk invoice ini.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-600">
                            <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                                <tr>
                                    <th class="px-4 py-2.5">No. Kwitansi</th>
                                    <th class="px-4 py-2.5">Waktu</th>
                                    <th class="px-4 py-2.5">Metode</th>
                                    <th class="px-4 py-2.5">Kasir</th>
                                    <th class="px-4 py-2.5 text-right">Jumlah</th>
                                    <th class="px-4 py-2.5">Status</th>
                                    <th class="px-4 py-2.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($invoice->payments as $p)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="px-4 py-3 font-mono font-bold text-teal-800 whitespace-nowrap">
                                            {{ $p->receipt_number ?? $p->payment_number }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-slate-500">
                                            {{ $p->payment_date ? $p->payment_date->format('d/m/Y H:i') : '-' }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap font-bold text-slate-700">
                                            {{ $p->payment_method }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                            {{ $p->recordedBy?->name ?? 'Kasir Utama' }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono font-bold text-slate-900 whitespace-nowrap">
                                            Rp {{ number_format($p->amount, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if($p->status === 'PAID')
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">LUNAS</span>
                                            @elseif($p->status === 'REFUNDED')
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">VOID / BATAL</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">{{ $p->status }}</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <a href="{{ route('staff.cashier.receipt', $p) }}" target="_blank" class="px-2.5 py-1 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-[11px] font-bold transition flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                                    Kwitansi
                                                </a>
                                                @if($p->status === 'PAID' && (auth()->user()->isCashier() || auth()->user()->isAdmin()))
                                                    <button @click="refundModal = true; selectedPaymentId = {{ $p->id }}; selectedPaymentNumber = '{{ $p->payment_number }}'; maxRefund = {{ $p->amount - $p->refund_amount }}" type="button" class="px-2 py-1 text-amber-700 hover:bg-amber-50 border border-amber-300 rounded-lg text-[11px] font-semibold transition cursor-pointer">
                                                        Refund
                                                    </button>
                                                    <button @click="voidModal = true; selectedPaymentId = {{ $p->id }}; selectedPaymentNumber = '{{ $p->payment_number }}'" type="button" class="px-2 py-1 text-rose-600 hover:bg-rose-50 border border-rose-200 rounded-lg text-[11px] font-semibold transition cursor-pointer">
                                                        Void
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right: Payment Acceptance Desk Form --}}
        <div>
            @if($remaining > 0 && $invoice->status !== 'CANCELLED')
                <div class="bg-white p-6 rounded-2xl border border-teal-200 shadow-lg space-y-5 sticky top-20">
                    <div class="flex items-center justify-between pb-3 border-b border-teal-100">
                        <div>
                            <span class="text-[10px] font-bold tracking-wider uppercase text-teal-600">Loket Kasir</span>
                            <h3 class="text-base font-bold text-slate-900 mt-0.5">Terima Pembayaran</h3>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xs">
                            Rp
                        </div>
                    </div>

                    <form method="POST" action="{{ route('staff.cashier.payment', $invoice) }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="idempotency_key" value="{{ uniqid('cashier_', true) }}">

                        {{-- Quick amount buttons --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Pembayaran (Rp) <span class="text-rose-500">*</span></label>
                            <input type="number" id="pay_amount" name="amount" required min="1" max="{{ $remaining }}" value="{{ $remaining }}" class="w-full text-base font-bold font-mono border border-slate-300 rounded-xl px-3 py-2 text-slate-900 focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                            
                            <div class="flex items-center gap-2 mt-2">
                                <button type="button" onclick="document.getElementById('pay_amount').value = {{ $remaining }}" class="flex-1 py-1.5 px-2 bg-teal-50 hover:bg-teal-100 text-teal-800 text-[11px] font-bold rounded-lg transition border border-teal-200">
                                    Bayar Lunas (100%)
                                </button>
                                @if($remaining > 50000)
                                    <button type="button" onclick="document.getElementById('pay_amount').value = {{ round($remaining / 2) }}" class="flex-1 py-1.5 px-2 bg-slate-50 hover:bg-slate-100 text-slate-700 text-[11px] font-semibold rounded-lg transition border border-slate-200">
                                        Bayar 50%
                                    </button>
                                @endif
                            </div>
                        </div>

                        {{-- Payment Method --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Metode Pembayaran <span class="text-rose-500">*</span></label>
                            <select name="payment_method" required class="w-full text-xs font-semibold border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-teal-500">
                                <option value="CASH">Uang Tunai (Cash di Loket)</option>
                                <option value="QRIS">QRIS Dinamis RS</option>
                                <option value="DEBIT">Kartu Debit / EDC</option>
                                <option value="TRANSFER">Transfer Bank Virtual Account</option>
                                <option value="BPJS">Klaim BPJS Kesehatan / SEP</option>
                                <option value="ASURANSI">Asuransi Rekanan Swasta</option>
                            </select>
                        </div>

                        {{-- Reference ID --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">No. Referensi / Transaksi (Opsional)</label>
                            <input type="text" name="transaction_id" placeholder="No. Kartu / Approval Code / No. Ref Transfer" class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-teal-500">
                        </div>

                        {{-- Notes --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan Kasir</label>
                            <input type="text" name="notes" placeholder="Catatan loket / penjamin..." class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-teal-500">
                        </div>

                        <div class="pt-3 border-t border-slate-100">
                            <button type="submit" class="w-full py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition shadow-md flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Terima Pembayaran & Terbitkan Kwitansi
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-2xs text-center space-y-3">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Tagihan Sudah Lunas</h3>
                    <p class="text-xs text-slate-500">Tidak ada sisa pembayaran yang harus ditagihkan pada invoice ini. Semua kwitansi tercatat resmi.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Void Modal --}}
    <div x-show="voidModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="voidModal = false"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-slate-200">
            <h3 class="text-sm font-bold text-rose-700">Batalkan / Void Transaksi Pembayaran</h3>
            <p class="text-xs text-slate-500 mt-1">
                Membatalkan pembayaran <span class="font-bold text-slate-800" x-text="selectedPaymentNumber"></span> akan mengembalikan status invoice menjadi Belum Lunas.
            </p>
            <form :action="'{{ url('/staff/cashier/payments') }}/' + selectedPaymentId + '/void'" method="POST" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Pembatalan / Void <span class="text-rose-500">*</span></label>
                    <textarea name="void_reason" rows="3" required placeholder="Contoh: Kesalahan input nominal kasir / double charging kartu debit" class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-rose-500"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="voidModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 rounded-xl transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition">Konfirmasi Void</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Refund Modal --}}
    <div x-show="refundModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto p-4 flex items-center justify-center">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="refundModal = false"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-slate-200">
            <h3 class="text-sm font-bold text-amber-800">Proses Refund Transaksi Pembayaran</h3>
            <p class="text-xs text-slate-500 mt-1">
                Refund pembayaran <span class="font-bold text-slate-800" x-text="selectedPaymentNumber"></span> akan memotong nominal penerimaan kasir dan menyesuaikan status invoice.
            </p>
            <form :action="'{{ url('/staff/cashier/payments') }}/' + selectedPaymentId + '/refund'" method="POST" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Refund (Rp) <span class="text-amber-600">*</span></label>
                    <input type="number" name="refund_amount" min="1" :max="maxRefund" :value="maxRefund" required class="w-full text-xs font-mono font-bold border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-amber-500">
                    <p class="text-[10px] text-slate-400 mt-1">Maksimum refund: Rp <span x-text="new Intl.NumberFormat('id-ID').format(maxRefund)"></span></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Refund <span class="text-amber-600">*</span></label>
                    <textarea name="refund_reason" rows="3" required placeholder="Contoh: Pasien membatalkan tindakan dokter / kelebihan bayar" class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 focus:ring-1 focus:ring-amber-500"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="refundModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 rounded-xl transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition shadow-xs">Konfirmasi Refund</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
