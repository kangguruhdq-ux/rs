<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Bukti Pendaftaran - {{ $appointment->booking_code }}</title>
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
            letter-spacing: 0.5px;
        }
        .hospital-sub {
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
        }
        .doc-title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 15px 0 20px 0;
            color: #0f172a;
        }
        .card {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 16px;
            margin-bottom: 16px;
            background-color: #f8fafc;
        }
        .queue-badge {
            text-align: center;
            padding: 14px;
            background: #f0fdfa;
            border: 2px dashed #0d9488;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .queue-badge .num {
            font-size: 32px;
            font-weight: bold;
            color: #0f766e;
            letter-spacing: 1px;
        }
        .queue-badge .label {
            font-size: 11px;
            color: #0f766e;
            text-transform: uppercase;
            font-weight: bold;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.data-table td {
            padding: 6px 4px;
            vertical-align: top;
        }
        table.data-table td.label {
            width: 35%;
            color: #475569;
            font-weight: 500;
        }
        table.data-table td.colon {
            width: 3%;
            color: #94a3b8;
        }
        table.data-table td.val {
            width: 62%;
            font-weight: 600;
            color: #0f172a;
        }
        .footer {
            margin-top: 30px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            font-size: 10px;
            color: #64748b;
            display: table;
            width: 100%;
        }
        .footer-left {
            display: table-cell;
            width: 75%;
            vertical-align: middle;
        }
        .footer-right {
            display: table-cell;
            width: 25%;
            text-align: right;
            vertical-align: middle;
        }
        .qr-box {
            text-align: right;
        }
        .qr-box img {
            width: 90px;
            height: 90px;
        }
        .notice {
            font-size: 11px;
            background-color: #fffbeb;
            border-left: 4px solid #f59e0b;
            padding: 8px 12px;
            color: #92400e;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="hospital-title">{{ $hospitalName }}</div>
        <div class="hospital-sub">{{ $hospitalAddress }} | Telp: {{ $hospitalPhone }}</div>
    </div>

    <div class="doc-title">Surat Bukti Pendaftaran Poliklinik Rawat Jalan</div>

    <div class="queue-badge">
        <div class="label">Nomor Antrean Poliklinik</div>
        <div class="num">{{ $appointment->queue_number }}</div>
        <div style="font-size: 11px; color: #475569; margin-top: 4px;">Kode Booking: <strong>{{ $appointment->booking_code }}</strong></div>
    </div>

    <div class="card">
        <table class="data-table">
            <tr>
                <td class="label">Nama Pasien</td>
                <td class="colon">:</td>
                <td class="val">{{ $appointment->patient->full_name }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Rekam Medis (RM)</td>
                <td class="colon">:</td>
                <td class="val">{{ $appointment->patient->patient_number }}</td>
            </tr>
            <tr>
                <td class="label">NIK / Identitas</td>
                <td class="colon">:</td>
                <td class="val">{{ $appointment->patient->nik }}</td>
            </tr>
            <tr>
                <td class="label">Poliklinik Tujuan</td>
                <td class="colon">:</td>
                <td class="val">{{ $appointment->clinic->name }}</td>
            </tr>
            <tr>
                <td class="label">Dokter Pemeriksa</td>
                <td class="colon">:</td>
                <td class="val">{{ $appointment->doctor->full_name }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Kunjungan</td>
                <td class="colon">:</td>
                <td class="val">{{ $appointment->appointment_date->translatedFormat('l, d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Waktu Praktek / Slot</td>
                <td class="colon">:</td>
                <td class="val">{{ substr($appointment->appointment_time, 0, 5) }} WIB</td>
            </tr>
            <tr>
                <td class="label">Keluhan Utama</td>
                <td class="colon">:</td>
                <td class="val">{{ $appointment->complaint }}</td>
            </tr>
        </table>
    </div>

    <div class="notice">
        <strong>Ketentuan Pasien:</strong><br>
        1. Harap hadir 15 menit sebelum waktu konsultasi untuk verifikasi atau check-in.<br>
        2. Tunjukkan QR Code pada lembar ini kepada petugas pendaftaran atau mesin antrean.<br>
        3. Apabila berhalangan hadir, harap melakukan pembatalan melalui portal pasien minimal 2 jam sebelumnya.
    </div>

    <table class="footer" style="margin-top: 25px;">
        <tr>
            <td style="width: 70%; vertical-align: top;">
                <div>Kode Dokumen: <strong>{{ $docCode }}</strong></div>
                <div>Waktu Cetak: {{ $issuedAt }}</div>
                <div style="margin-top: 6px; font-size: 9px; color: #94a3b8;">
                    Dokumen ini sah dan diterbitkan secara digital oleh sistem informasi manajemen rumah sakit. Keaslian dokumen dapat diverifikasi dengan memindai kode QR.
                </div>
            </td>
            <td style="width: 30%; text-align: right; vertical-align: top;">
                <div class="qr-box">
                    <img src="{{ $qrCode }}" alt="QR Code Verifikasi">
                    <div style="font-size: 9px; color: #64748b; margin-top: 2px;">Scan untuk verifikasi</div>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
