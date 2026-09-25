<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Invoice;
use App\Models\Prescription;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;

class WhatsAppNotificationService
{
    /**
     * Send Appointment Booking Confirmation via WhatsApp
     */
    public static function sendBookingConfirmation(Appointment $appointment): array
    {
        $hospitalName = Setting::get('hospital_name', 'NEOS HOSPITAL');
        $phone = $appointment->patient?->user?->phone ?? '-';
        $patientName = $appointment->patient?->full_name ?? 'Pasien';
        $doctorName = $appointment->doctor?->full_name ?? '-';
        $clinicName = $appointment->clinic?->name ?? '-';
        $date = $appointment->appointment_date ? $appointment->appointment_date->translatedFormat('l, d F Y') : '-';
        $time = substr($appointment->appointment_time ?? '08:00', 0, 5);

        $message = "Halo Bapak/Ibu *{$patientName}*,\n\n"
            . "Pendaftaran janji temu Poliklinik di *{$hospitalName}* telah berhasil dikonfirmasi:\n\n"
            . "• *Kode Booking*: `{$appointment->booking_code}`\n"
            . "• *Poliklinik*: {$clinicName}\n"
            . "• *Dokter Spesialis*: {$doctorName}\n"
            . "• *Jadwal Periksa*: {$date}, pukul {$time} WIB\n\n"
            . "Harap hadir 15 menit lebih awal untuk melakukan Check-In mandiri di loket pendaftaran.\n"
            . "Cek tiket antrean digital Anda: " . route('patient.appointments.show', $appointment->id) . "\n\n"
            . "Salam hangat,\n*Tim Layanan Pelanggan {$hospitalName}*";

        return self::dispatch($phone, $message, 'APPOINTMENT_CONFIRMED', $appointment);
    }

    /**
     * Send Medicine Ready for Pickup Notification
     */
    public static function sendMedicineReady(Prescription $prescription): array
    {
        $hospitalName = Setting::get('hospital_name', 'NEOS HOSPITAL');
        $patient = $prescription->patient;
        $phone = $patient?->user?->phone ?? '-';
        $patientName = $patient?->full_name ?? 'Pasien';
        $prescriptionNumber = $prescription->prescription_number ?? 'RX-' . $prescription->id;

        $message = "Halo Bapak/Ibu *{$patientName}*,\n\n"
            . "Resep obat Anda dari *{$hospitalName}* (*No. {$prescriptionNumber}*) telah selesai diracik dan *SIAP DIAMBIL* di Loket Penyerahan Farmasi.\n\n"
            . "Silakan tunjukkan pesan ini atau sebutkan nomor resep kepada petugas apotek kami.\n\n"
            . "Terima kasih atas kepercayaan Anda,\n*Instalasi Farmasi {$hospitalName}*";

        return self::dispatch($phone, $message, 'MEDICINE_READY', $prescription);
    }

    /**
     * Send Invoice / Billing Summary Notification
     */
    public static function sendInvoiceNotification(Invoice $invoice): array
    {
        $hospitalName = Setting::get('hospital_name', 'NEOS HOSPITAL');
        $patient = $invoice->patient;
        $phone = $patient?->user?->phone ?? '-';
        $patientName = $patient?->full_name ?? 'Pasien';
        $totalFormatted = 'Rp ' . number_format($invoice->total_amount, 0, ',', '.');

        $message = "Halo Bapak/Ibu *{$patientName}*,\n\n"
            . "Tagihan pelayanan medis di *{$hospitalName}* telah diterbitkan:\n\n"
            . "• *Nomor Kwitansi*: `{$invoice->invoice_number}`\n"
            . "• *Total Biaya*: *{$totalFormatted}*\n"
            . "• *Status*: *" . ($invoice->isPaid() ? 'LUNAS' : 'MENUNGGU PEMBAYARAN') . "*\n\n"
            . "Lihat rincian billing dan unduh kwitansi resmi di sini: " . route('patient.invoices.show', $invoice->id) . "\n\n"
            . "Terima kasih,\n*Bagian Kasir & Keuangan {$hospitalName}*";

        return self::dispatch($phone, $message, 'INVOICE_BILLING', $invoice);
    }

    /**
     * Dispatch WhatsApp payload (Simulates live delivery and logs to audit trail)
     */
    private static function dispatch(string $recipientPhone, string $message, string $event, mixed $model = null): array
    {
        Log::info("WhatsApp Simulator dispatched: [{$event}] to {$recipientPhone}");

        AuditLog::record('WHATSAPP_NOTIFICATION_SENT', $model, null, [
            'event' => $event,
            'recipient' => $recipientPhone,
            'message_preview' => substr($message, 0, 100) . '...',
        ]);

        return [
            'success' => true,
            'event' => $event,
            'recipient' => $recipientPhone,
            'message' => $message,
            'timestamp' => now()->toIso8601String(),
        ];
    }
}
