<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi Tagihan - {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 24px;
            font-size: 13px;
            line-height: 1.5;
        }
        .header {
            border-bottom: 2px solid #0f766e;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .hospital-title {
            font-size: 20px;
            font-weight: bold;
            color: #0f766e;
            text-transform: uppercase;
        }
        .hospital-sub {
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
        }
        .invoice-title {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 5px;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-paid {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
        }
        .badge-unpaid {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .table-items {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table-items th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 11px;
            text-transform: uppercase;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        .table-items td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            font-size: 12px;
        }
        .summary-table {
            width: 45%;
            margin-left: auto;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 5px 8px;
        }
        .total-row {
            font-weight: bold;
            font-size: 14px;
            color: #0f766e;
            border-top: 2px solid #0f766e;
        }
        .footer {
            margin-top: 30px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            font-size: 10px;
            color: #64748b;
            width: 100%;
        }
        .qr-box img {
            width: 80px;
            height: 80px;
        }
    </style>
</head>
<body>

    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 60%; vertical-align: top;">
                <div class="hospital-title">{{ $hospitalName }}</div>
                <div class="hospital-sub">{{ $hospitalAddress }}<br>Telp: {{ $hospitalPhone }}</div>
            </td>
            <td style="width: 40%; text-align: right; vertical-align: top;">
                <div class="invoice-title">KWITANSI / INVOICE</div>
                <div style="font-size: 12px; color: #64748b;">No: <strong>{{ $invoice->invoice_number }}</strong></div>
                <div style="font-size: 12px; color: #64748b;">Tanggal: {{ $invoice->issue_date->format('d/m/Y') }}</div>
                <div style="margin-top: 6px;">
                    <span class="badge {{ $invoice->status === 'PAID' ? 'badge-paid' : 'badge-unpaid' }}">
                        {{ $invoice->status === 'PAID' ? 'LUNAS (PAID)' : 'MENUNGGU PEMBAYARAN' }}
                    </span>
                </div>
            </td>
        </tr>
    </table>

    <table style="width: 100%; margin-bottom: 15px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 4px; padding: 10px;">
        <tr>
            <td style="width: 20%; color: #475569;">Nama Pasien</td>
            <td style="width: 2%;">:</td>
            <td style="width: 78%; font-weight: bold;">{{ $invoice->patient->full_name }} ({{ $invoice->patient->patient_number }})</td>
        </tr>
        <tr>
            <td style="color: #475569;">NIK</td>
            <td>:</td>
            <td>{{ $invoice->patient->nik }}</td>
        </tr>
        @if($invoice->appointment)
        <tr>
            <td style="color: #475569;">Poli / Dokter</td>
            <td>:</td>
            <td>{{ $invoice->appointment->clinic->name }} / {{ $invoice->appointment->doctor->full_name }}</td>
        </tr>
        @endif
        @if($invoice->notes)
        <tr>
            <td style="color: #475569;">Keterangan</td>
            <td>:</td>
            <td>{{ $invoice->notes }}</td>
        </tr>
        @endif
    </table>

    <table class="table-items">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">No</th>
                <th style="width: 55%;">Uraian Layanan / Tindakan / Obat</th>
                <th style="width: 10%; text-align: center;">Qty</th>
                <th style="width: 15%; text-align: right;">Tarif Satuan (Rp)</th>
                <th style="width: 15%; text-align: right;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $idx => $item)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td>{{ $item->item_name }}</td>
                <td style="text-align: center;">{{ $item->quantity }}</td>
                <td style="text-align: right;">{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($item->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary-table">
        <tr>
            <td style="color: #64748b;">Subtotal</td>
            <td style="text-align: right;">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($invoice->discount > 0)
        <tr>
            <td style="color: #64748b;">Diskon</td>
            <td style="text-align: right;">- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr class="total-row">
            <td>Total Tagihan</td>
            <td style="text-align: right;">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="color: #64748b;">Jumlah Dibayar</td>
            <td style="text-align: right; font-weight: bold;">Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="color: #64748b;">Sisa Tagihan</td>
            <td style="text-align: right; color: {{ ($invoice->total_amount - $invoice->paid_amount) > 0 ? '#b91c1c' : '#15803d' }}; font-weight: bold;">
                Rp {{ number_format(max(0, $invoice->total_amount - $invoice->paid_amount), 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <table class="footer">
        <tr>
            <td style="width: 75%; vertical-align: top;">
                <div>Kode Dokumen: <strong>{{ $docCode }}</strong></div>
                <div>Waktu Cetak: {{ $issuedAt }}</div>
                <div style="font-size: 9px; color: #94a3b8; margin-top: 6px;">
                    Bukti pembayaran digital ini diterbitkan secara sah oleh bagian administrasi keuangan dan penagihan {{ $hospitalName }}.
                </div>
            </td>
            <td style="width: 25%; text-align: right; vertical-align: top;">
                <div class="qr-box">
                    <img src="{{ $qrCode }}" alt="QR Code Verifikasi">
                    <div style="font-size: 9px; color: #64748b;">Scan verifikasi</div>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
