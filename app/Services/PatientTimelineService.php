<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\DoctorVisit;
use App\Models\InpatientMedication;
use App\Models\LabOrder;
use App\Models\NursingRecord;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\RadiologyOrder;
use App\Models\Surgery;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PatientTimelineService
{
    /**
     * Build unified chronological timeline for a patient
     */
    public function getTimeline(Patient $patient, string $direction = 'desc'): Collection
    {
        $events = collect();

        // 1. Inpatient Admissions & Discharges
        $admissions = Admission::where('patient_id', $patient->id)
            ->with(['doctor.user', 'bed.room.ward'])
            ->get();

        foreach ($admissions as $adm) {
            $events->push([
                'type' => 'ADMISSION',
                'category' => 'Rawat Inap',
                'title' => "Masuk Rawat Inap ({$adm->admission_number})",
                'description' => "Ruang {$adm->bed->room->ward->name}, Kamar {$adm->bed->room->room_number}, Bed {$adm->bed->bed_number}. Diagnosis: {$adm->diagnosis_initial}",
                'timestamp' => Carbon::parse($adm->admission_date),
                'status' => $adm->status,
                'badge_color' => 'indigo',
                'icon' => 'home',
                'metadata' => [
                    'doctor' => $adm->doctor->user->name ?? 'DPJP',
                    'room_class' => $adm->bed->room->room_class,
                    'source' => $adm->admission_source,
                ],
            ]);

            if ($adm->status === Admission::STATUS_DISCHARGED && $adm->discharge_date) {
                $events->push([
                    'type' => 'DISCHARGE',
                    'category' => 'Rawat Inap',
                    'title' => "Pasien Pulang Rawat Inap ({$adm->admission_number})",
                    'description' => "Kondisi: {$adm->discharge_condition}. Instruksi: " . ($adm->home_instructions ?? 'Perawatan lanjutan di rumah.'),
                    'timestamp' => Carbon::parse($adm->discharge_date),
                    'status' => 'DISCHARGED',
                    'badge_color' => 'emerald',
                    'icon' => 'check-circle',
                    'metadata' => [
                        'follow_up_date' => $adm->follow_up_date?->format('d/m/Y'),
                        'discharge_diagnosis' => $adm->diagnosis_discharge,
                    ],
                ]);
            }
        }

        // 2. Doctor Visites (SOAP)
        $visits = DoctorVisit::whereHas('admission', fn($q) => $q->where('patient_id', $patient->id))
            ->with(['doctor.user', 'admission.bed.room'])
            ->get();

        foreach ($visits as $visit) {
            $events->push([
                'type' => 'DOCTOR_VISIT',
                'category' => 'Rawat Inap',
                'title' => 'Visite Dokter: ' . ($visit->doctor->user->name ?? 'Dokter Spesialis'),
                'description' => "S: {$visit->subjective} | O: {$visit->objective} | A: {$visit->assessment} | P: {$visit->plan}",
                'timestamp' => Carbon::parse($visit->visit_datetime),
                'status' => 'COMPLETED',
                'badge_color' => 'blue',
                'icon' => 'user-check',
                'metadata' => [
                    'orders' => $visit->orders,
                    'notes' => $visit->notes,
                ],
            ]);
        }

        // 3. Nursing Records & TTV
        $nursings = NursingRecord::whereHas('admission', fn($q) => $q->where('patient_id', $patient->id))
            ->with(['nurse'])
            ->get();

        foreach ($nursings as $nurseRec) {
            $ttvSummary = "TD: {$nurseRec->systolic}/{$nurseRec->diastolic} mmHg, N: {$nurseRec->heart_rate}x/m, S: {$nurseRec->temperature}°C, RR: {$nurseRec->respiratory_rate}x/m, SpO2: {$nurseRec->oxygen_saturation}%, Nyeri: {$nurseRec->pain_scale}/10";
            $events->push([
                'type' => 'NURSING_CARE',
                'category' => 'Keperawatan',
                'title' => "Observasi TTV & Keperawatan (Shift {$nurseRec->shift})",
                'description' => $ttvSummary . ($nurseRec->nursing_assessment ? " | Asuhan: {$nurseRec->nursing_assessment}" : ''),
                'timestamp' => Carbon::parse($nurseRec->record_datetime),
                'status' => 'LOGGED',
                'badge_color' => 'teal',
                'icon' => 'activity',
                'metadata' => [
                    'nurse' => $nurseRec->nurse->name ?? 'Perawat',
                    'evaluation' => $nurseRec->nursing_evaluation,
                ],
            ]);
        }

        // 4. Surgeries
        $surgeries = Surgery::where('patient_id', $patient->id)
            ->with(['doctor.user', 'operatingRoom', 'record', 'recovery'])
            ->get();

        foreach ($surgeries as $surg) {
            $surgTime = $surg->scheduled_start_time ?? Carbon::parse($surg->proposed_date);
            $roomName = $surg->operatingRoom ? " - Kamar {$surg->operatingRoom->name}" : '';
            $events->push([
                'type' => 'SURGERY',
                'category' => 'Operasi & Bedah',
                'title' => "Tindakan Operasi: {$surg->procedure_name} ({$surg->surgery_number})",
                'description' => "Dokter Operator: " . ($surg->doctor->user->name ?? 'Spesialis Bedah') . "{$roomName}. Diagnosis: {$surg->diagnosis}. Kategori: {$surg->procedure_category}",
                'timestamp' => $surgTime,
                'status' => $surg->status,
                'badge_color' => in_array($surg->status, [Surgery::STATUS_COMPLETED]) ? 'emerald' : (in_array($surg->status, [Surgery::STATUS_IN_PROGRESS, Surgery::STATUS_RECOVERY]) ? 'amber' : 'purple'),
                'icon' => 'scissors',
                'metadata' => [
                    'anesthesia' => $surg->anesthesia_type,
                    'record' => $surg->record ? $surg->record->procedure_performed : null,
                    'recovery_status' => $surg->recovery ? $surg->recovery->recovery_status : null,
                ],
            ]);
        }

        // 5. Outpatient Appointments & Consultations
        $appointments = Appointment::where('patient_id', $patient->id)
            ->with(['doctor.user', 'clinic', 'medicalRecord'])
            ->get();

        foreach ($appointments as $apt) {
            $rec = $apt->medicalRecord;
            $events->push([
                'type' => 'OUTPATIENT',
                'category' => 'Rawat Jalan',
                'title' => "Konsultasi Poli {$apt->clinic->name}",
                'description' => "Dokter: " . ($apt->doctor->user->name ?? 'Dokter') . ($rec ? " | Diagnosis: {$rec->diagnosis}" : " | Keluhan: {$apt->complaint}"),
                'timestamp' => Carbon::parse($apt->appointment_date),
                'status' => $apt->status,
                'badge_color' => 'sky',
                'icon' => 'calendar',
                'metadata' => [
                    'treatment' => $rec?->treatment,
                    'notes' => $rec?->notes,
                ],
            ]);
        }

        // 6. Prescriptions (Farmasi)
        $prescriptions = Prescription::where('patient_id', $patient->id)
            ->with(['doctor.user', 'items.medicine'])
            ->get();

        foreach ($prescriptions as $rx) {
            $itemNames = $rx->items->map(fn($item) => $item->medicine->name . ' (' . $item->dosage . ')')->implode(', ');
            $events->push([
                'type' => 'PRESCRIPTION',
                'category' => 'Farmasi',
                'title' => "Resep Obat ({$rx->prescription_number})",
                'description' => "Obat: {$itemNames}",
                'timestamp' => Carbon::parse($rx->created_at),
                'status' => $rx->status,
                'badge_color' => $rx->status === Prescription::STATUS_DISPENSED ? 'emerald' : 'amber',
                'icon' => 'capsule',
                'metadata' => [
                    'prescribed_by' => $rx->doctor->user->name ?? 'Dokter',
                    'instructions' => $rx->notes,
                ],
            ]);
        }

        // 7. Laboratory Orders
        $labOrders = LabOrder::where('patient_id', $patient->id)
            ->with(['doctor.user', 'items', 'result'])
            ->get();

        foreach ($labOrders as $lab) {
            $testList = $lab->items->pluck('test_name')->implode(', ');
            $events->push([
                'type' => 'LABORATORY',
                'category' => 'Laboratorium',
                'title' => "Pemeriksaan Lab ({$lab->order_number})",
                'description' => "Item Uji: {$testList}" . ($lab->result ? " | Kesimpulan: " . \Illuminate\Support\Str::limit($lab->result->summary ?? '', 100) : ''),
                'timestamp' => Carbon::parse($lab->created_at),
                'status' => $lab->status,
                'badge_color' => $lab->status === LabOrder::STATUS_COMPLETED ? 'emerald' : 'orange',
                'icon' => 'thermometer',
                'metadata' => [
                    'doctor' => $lab->doctor->user->name ?? 'Dokter Pengirim',
                    'result_summary' => $lab->result?->summary,
                ],
            ]);
        }

        // 8. Radiology Orders
        $radiologyOrders = RadiologyOrder::where('patient_id', $patient->id)
            ->with(['doctor.user', 'result'])
            ->get();

        foreach ($radiologyOrders as $rad) {
            $events->push([
                'type' => 'RADIOLOGY',
                'category' => 'Radiologi & Imaging',
                'title' => "Pemeriksaan Radiologi ({$rad->order_number})",
                'description' => "Pemeriksaan: {$rad->exam_type} ({$rad->modality}). Indikasi: {$rad->clinical_indication}" . ($rad->result ? " | Temuan: " . \Illuminate\Support\Str::limit($rad->result->findings ?? '', 100) : ''),
                'timestamp' => Carbon::parse($rad->order_date ?? $rad->created_at),
                'status' => $rad->status,
                'badge_color' => in_array($rad->status, [RadiologyOrder::STATUS_COMPLETED, RadiologyOrder::STATUS_VERIFIED]) ? 'emerald' : 'cyan',
                'icon' => 'eye',
                'metadata' => [
                    'doctor' => $rad->doctor->user->name ?? 'Dokter Pengirim',
                    'impression' => $rad->result?->impression,
                ],
            ]);
        }

        // 9. Inpatient Medication Administrations
        $inpatientMeds = InpatientMedication::whereHas('admission', fn($q) => $q->where('patient_id', $patient->id))
            ->with(['medicine', 'nurse'])
            ->get();

        foreach ($inpatientMeds as $med) {
            $events->push([
                'type' => 'INPATIENT_MED',
                'category' => 'Rawat Inap',
                'title' => "Pemberian Obat: {$med->medicine->name} ({$med->dose_given})",
                'description' => "Rute: {$med->route} | Status: {$med->status} | Petugas: " . ($med->nurse->name ?? 'Perawat'),
                'timestamp' => Carbon::parse($med->administered_at),
                'status' => $med->status,
                'badge_color' => $med->status === InpatientMedication::STATUS_GIVEN ? 'emerald' : 'rose',
                'icon' => 'check-square',
                'metadata' => [
                    'notes' => $med->notes,
                ],
            ]);
        }

        // Sort collection
        return $direction === 'asc' 
            ? $events->sortBy('timestamp')->values()
            : $events->sortByDesc('timestamp')->values();
    }
}
