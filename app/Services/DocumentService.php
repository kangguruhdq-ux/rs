<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Document;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use RuntimeException;

class DocumentService
{
    /**
     * Generate Surat Bukti Pendaftaran (Appointment Confirmation PDF)
     */
    public function generateAppointmentConfirmationPdf(Appointment $appointment): Document
    {
        $hospitalName = Setting::get('hospital_name', 'SKAGATA HOSPITAL');
        $hospitalAddress = Setting::get('hospital_address', 'Jl. Merdeka Sehat No. 128, Jakarta');
        $hospitalPhone = Setting::get('hospital_phone', '(021) 555-0199');

        $docCode = Document::generateDocumentCode('APPT');
        $verifyUrl = url("/verify/{$docCode}");

        // Generate local QR Code as base64 svg
        $qrSvg = QrCode::format('svg')->size(120)->generate($verifyUrl);
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);

        $data = [
            'hospitalName' => $hospitalName,
            'hospitalAddress' => $hospitalAddress,
            'hospitalPhone' => $hospitalPhone,
            'appointment' => $appointment,
            'docCode' => $docCode,
            'verifyUrl' => $verifyUrl,
            'qrCode' => $qrBase64,
            'issuedAt' => now()->format('d/m/Y H:i') . ' WIB',
        ];

        $pdf = Pdf::loadView('pdf.appointment-confirmation', $data);
        $pdfOutput = $pdf->output();

        $fileName = "appointment_{$appointment->booking_code}_{$docCode}.pdf";
        $relativePath = "documents/{$fileName}";

        // Save into private storage (local disk is storage/app/private)
        Storage::disk('local')->put($relativePath, $pdfOutput);
        $checksum = hash('sha256', $pdfOutput);

        $document = Document::create([
            'document_code' => $docCode,
            'document_type' => Document::TYPE_APPOINTMENT_CONFIRMATION,
            'patient_id' => $appointment->patient_id,
            'title' => "Surat Bukti Pendaftaran - {$appointment->booking_code}",
            'file_path' => $relativePath,
            'checksum' => $checksum,
            'status' => 'VALID',
            'metadata' => [
                'appointment_id' => $appointment->id,
                'booking_code' => $appointment->booking_code,
                'queue_number' => $appointment->queue_number,
                'clinic' => $appointment->clinic->name,
                'doctor' => $appointment->doctor->full_name,
                'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                'appointment_time' => $appointment->appointment_time,
            ],
        ]);

        return $document;
    }

    /**
     * Generate Invoice Billing PDF
     */
    public function generateInvoicePdf(Invoice $invoice): Document
    {
        $hospitalName = Setting::get('hospital_name', 'SKAGATA HOSPITAL');
        $hospitalAddress = Setting::get('hospital_address', 'Jl. Merdeka Sehat No. 128, Jakarta');
        $hospitalPhone = Setting::get('hospital_phone', '(021) 555-0199');

        $docCode = Document::generateDocumentCode('INV');
        $verifyUrl = url("/verify/{$docCode}");

        $qrSvg = QrCode::format('svg')->size(120)->generate($verifyUrl);
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);

        $data = [
            'hospitalName' => $hospitalName,
            'hospitalAddress' => $hospitalAddress,
            'hospitalPhone' => $hospitalPhone,
            'invoice' => $invoice,
            'docCode' => $docCode,
            'verifyUrl' => $verifyUrl,
            'qrCode' => $qrBase64,
            'issuedAt' => now()->format('d/m/Y H:i') . ' WIB',
        ];

        $pdf = Pdf::loadView('pdf.invoice', $data);
        $pdfOutput = $pdf->output();

        $fileName = "invoice_{$invoice->invoice_number}_{$docCode}.pdf";
        $relativePath = "documents/{$fileName}";

        Storage::disk('local')->put($relativePath, $pdfOutput);
        $checksum = hash('sha256', $pdfOutput);

        $document = Document::create([
            'document_code' => $docCode,
            'document_type' => Document::TYPE_INVOICE,
            'patient_id' => $invoice->patient_id,
            'title' => "Kwitansi Pembayaran / Invoice - {$invoice->invoice_number}",
            'file_path' => $relativePath,
            'checksum' => $checksum,
            'status' => 'VALID',
            'metadata' => [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'total_amount' => $invoice->total_amount,
                'status' => $invoice->status,
            ],
        ]);

        return $document;
    }
}
