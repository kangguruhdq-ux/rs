<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kwitansi Pembayaran - {{ $payment->receipt_number ?? $payment->payment_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono { font-family: 'Space Mono', monospace; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .print-container { border: none !important; shadow: none !important; max-width: 100% !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 sm:px-6">

    <div class="max-w-3xl mx-auto space-y-4">
        {{-- Navigation Actions (Hidden on Print) --}}
        <div class="flex items-center justify-between no-print bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <a href="{{ route('staff.cashier.show', $payment->invoice) }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-teal-700">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Detail Invoice
            </a>

            <div class="flex items-center gap-2">
                <button onclick="window.print()" type="button" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak Kwitansi (Print)
                </button>
            </div>
        </div>

        {{-- Printable Official Receipt --}}
        <div class="print-container bg-white p-8 rounded-2xl border border-slate-200 shadow-lg space-y-6">
            {{-- Hospital Header --}}
            <div class="flex items-start justify-between border-b-2 border-slate-900 pb-5">
                <div class="flex items-center gap-3.5">
                    @if($hospital['logo'])
                        <img src="{{ $hospital['logo'] }}" alt="Logo" class="w-14 h-14 object-contain">
                    @else
                        <div class="w-12 h-12 rounded-xl bg-teal-700 text-white flex items-center justify-center font-bold text-xl">
                            +
                        </div>
                    @endif
                    <div>
                        <h1 class="text-lg font-black text-slate-900 tracking-tight">{{ $hospital['name'] }}</h1>
                        <p class="text-xs text-slate-600 max-w-md mt-0.5 leading-snug">{{ $hospital['address'] }}</p>
                        <p class="text-[11px] text-slate-500 font-mono mt-0.5">Telp: {{ $hospital['phone'] }} &bull; Unit Kasir Operasional</p>
                    </div>
                </div>

                <div class="text-right">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Bukti Pembayaran</div>
                    <div class="text-base font-black font-mono text-teal-800 mt-0.5">{{ $payment->receipt_number ?? $payment->payment_number }}</div>
                    <div class="text-[11px] text-slate-500 font-mono">{{ $payment->payment_date ? $payment->payment_date->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }} WIB</div>
                </div>
            </div>

            {{-- Receipt Metadata --}}
            <div class="grid grid-cols-2 gap-4 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200/80">
                <div class="space-y-1">
                    <div><span class="text-slate-400">Nama Pasien:</span> <span class="font-bold text-slate-900">{{ $payment->invoice->patient->full_name }}</span></div>
                    <div><span class="text-slate-400">No. Rekam Medis:</span> <span class="font-mono font-bold text-teal-800">{{ $payment->invoice->patient->patient_number }}</span></div>
                    <div><span class="text-slate-400">NIK:</span> <span class="font-mono text-slate-700">{{ $payment->invoice->patient->nik }}</span></div>
                </div>
                <div class="space-y-1 text-right sm:text-left">
                    <div><span class="text-slate-400">No. Faktur (Invoice):</span> <span class="font-mono font-bold text-slate-800">{{ $payment->invoice->invoice_number }}</span></div>
                    <div><span class="text-slate-400">Metode Bayar:</span> <span class="font-bold text-slate-900">{{ $payment->payment_method }}</span></div>
                    <div><span class="text-slate-400">Petugas Kasir:</span> <span class="text-slate-800 font-medium">{{ $payment->recordedBy?->name ?? 'Kasir Utama' }}</span></div>
                </div>
            </div>

            {{-- Itemized Table --}}
            <div>
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="border-b border-slate-300 font-bold uppercase tracking-wider text-slate-500 text-[10px]">
                        <tr>
                            <th class="py-2">No</th>
                            <th class="py-2">Uraian / Layanan Medis</th>
                            <th class="py-2 text-center">Jumlah</th>
                            <th class="py-2 text-right">Tarif Satuan</th>
                            <th class="py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($payment->invoice->items as $idx => $item)
                            <tr>
                                <td class="py-2 font-mono text-slate-400">{{ $idx + 1 }}</td>
                                <td class="py-2 font-medium text-slate-900">{{ $item->item_name }}</td>
                                <td class="py-2 text-center font-mono">{{ $item->quantity }}</td>
                                <td class="py-2 text-right font-mono">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="py-2 text-right font-mono font-bold text-slate-900">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Totals Breakdown --}}
            <div class="border-t-2 border-slate-900 pt-3 space-y-1.5 text-xs">
                <div class="flex items-center justify-between text-slate-600">
                    <span>Total Tagihan Pelayanan:</span>
                    <span class="font-mono font-bold text-slate-900">Rp {{ number_format($payment->invoice->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-emerald-800 bg-emerald-50 px-3 py-2 rounded-lg font-bold">
                    <span>Jumlah Dibayarkan pada Transaksi Ini:</span>
                    <span class="font-mono text-sm">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                </div>
                @php
                    $remainingAfter = max(0, $payment->invoice->total_amount - $payment->invoice->paid_amount);
                @endphp
                <div class="flex items-center justify-between text-slate-600 pt-1">
                    <span>Sisa Kurang Bayar Setelah Transaksi:</span>
                    <span class="font-mono font-bold {{ $remainingAfter > 0 ? 'text-amber-700' : 'text-slate-400' }}">
                        Rp {{ number_format($remainingAfter, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Signature Blocks --}}
            <div class="pt-8 grid grid-cols-2 text-center text-xs">
                <div>
                    <div class="text-slate-400 mb-16">Pasien / Keluarga Pembayar,</div>
                    <div class="font-bold text-slate-900 border-t border-slate-300 mx-auto w-40 pt-1">
                        {{ $payment->invoice->patient->full_name }}
                    </div>
                </div>

                <div>
                    <div class="text-slate-400 mb-16">Petugas Kasir Rumah Sakit,</div>
                    <div class="font-bold text-slate-900 border-t border-slate-300 mx-auto w-40 pt-1">
                        {{ $payment->recordedBy?->name ?? 'Kasir Loket RS' }}
                    </div>
                </div>
            </div>

            {{-- Legal Footer --}}
            <div class="text-[10px] text-slate-400 border-t border-slate-100 pt-3 text-center leading-relaxed">
                Kwitansi ini adalah bukti pembayaran yang sah yang diterbitkan oleh sistem informasi rumah sakit.
                <br>Simpan lembar bukti ini sebagai referensi resmi penjaminan atau pemeriksaan lebih lanjut.
            </div>
        </div>
    </div>

</body>
</html>
