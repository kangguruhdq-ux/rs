@extends('layouts.portal')

@section('title', 'Simulator Payment Gateway')
@section('page-title', 'Pembayaran Tagihan Online')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div>
        <a href="{{ route('patient.invoices.show', $invoice) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Batalkan & Kembali ke Tagihan
        </a>
    </div>

    <!-- Simulator Notice Banner -->
    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-start gap-2.5">
        <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <strong>Mode Simulator Pembayaran Rumah Sakit (Sandbox):</strong>
            Halaman ini mensimulasikan integrasi payment gateway perbankan. Saldo riil tidak akan dipotong.
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 bg-slate-900 text-white flex items-center justify-between">
            <div>
                <span class="text-[11px] text-teal-400 font-bold uppercase tracking-wider block">Checkout Kasir Elektronik</span>
                <h2 class="text-xl font-bold font-mono">{{ $invoice->invoice_number }}</h2>
            </div>
            <div class="text-right">
                <span class="text-[11px] text-slate-400 uppercase tracking-wider block">Nominal Tagihan</span>
                <span class="text-xl font-black text-teal-300 font-mono">
                    Rp {{ number_format(max(0, $invoice->total_amount - $invoice->paid_amount), 0, ',', '.') }}
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('patient.invoices.pay-simulator.process', $invoice) }}" class="p-6 sm:p-8 space-y-6">
            @csrf
            <input type="hidden" name="order_id" value="{{ $charge['order_id'] }}">

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">
                    Pilih Kanal Pembayaran
                </label>

                <div class="space-y-3" x-data="{ channel: 'VA_BCA' }">
                    <label class="flex items-center justify-between p-4 rounded-xl border cursor-pointer transition-colors" :class="channel === 'VA_BCA' ? 'border-teal-600 bg-teal-50/40' : 'border-slate-200 hover:bg-slate-50'">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="VA_BCA" x-model="channel" class="text-teal-600 focus:ring-teal-500">
                            <div>
                                <span class="block text-xs font-bold text-slate-900">Virtual Account BCA</span>
                                <span class="block text-[11px] text-slate-500">Konfirmasi otomatis seketika</span>
                            </div>
                        </div>
                        <span class="text-xs font-mono font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded">BCA</span>
                    </label>

                    <label class="flex items-center justify-between p-4 rounded-xl border cursor-pointer transition-colors" :class="channel === 'VA_MANDIRI' ? 'border-teal-600 bg-teal-50/40' : 'border-slate-200 hover:bg-slate-50'">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="VA_MANDIRI" x-model="channel" class="text-teal-600 focus:ring-teal-500">
                            <div>
                                <span class="block text-xs font-bold text-slate-900">Mandiri Bill Payment</span>
                                <span class="block text-[11px] text-slate-500">Bayar via Livin' by Mandiri</span>
                            </div>
                        </div>
                        <span class="text-xs font-mono font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded">MANDIRI</span>
                    </label>

                    <label class="flex items-center justify-between p-4 rounded-xl border cursor-pointer transition-colors" :class="channel === 'QRIS' ? 'border-teal-600 bg-teal-50/40' : 'border-slate-200 hover:bg-slate-50'">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="QRIS" x-model="channel" class="text-teal-600 focus:ring-teal-500">
                            <div>
                                <span class="block text-xs font-bold text-slate-900">QRIS Standar Indonesia</span>
                                <span class="block text-[11px] text-slate-500">Gopay, OVO, ShopeePay, Dana, dll</span>
                            </div>
                        </div>
                        <span class="text-xs font-mono font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded">QRIS</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm transition-colors shadow-xs flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simulasikan Pelunasan Tagihan Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
