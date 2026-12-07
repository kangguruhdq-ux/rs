<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Bed;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorVisit;
use App\Models\InpatientMedication;
use App\Models\Medicine;
use App\Models\NursingRecord;
use App\Models\OperatingRoom;
use App\Models\Patient;
use App\Models\Room;
use App\Models\Surgery;
use App\Models\SurgeryConsent;
use App\Models\SurgeryPreop;
use App\Models\SurgeryRecord;
use App\Models\SurgeryRecovery;
use App\Models\User;
use App\Models\Ward;
use App\Services\PatientTimelineService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SurgeryAndInpatientWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $doctorUser;
    protected Doctor $doctor;
    protected User $nurseUser;
    protected User $patientUserA;
    protected Patient $patientA;
    protected User $patientUserB;
    protected Patient $patientB;

    protected Ward $ward;
    protected Room $room;
    protected Bed $bed1;
    protected Bed $bed2;
    protected OperatingRoom $operatingRoom;
    protected Medicine $medicine;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Admin
        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'name' => 'Admin Sistem SIMRS',
            'email' => 'admin@simrs.test',
        ]);

        // 2. Doctor
        $this->doctorUser = User::factory()->create([
            'role' => User::ROLE_DOCTOR,
            'name' => 'dr. Bedah Sp.B',
            'email' => 'dr.bedah@simrs.test',
        ]);
        $clinic = Clinic::create([
            'name' => 'Poli Bedah Umum',
            'slug' => 'poli-bedah-umum',
            'code' => 'PBU-01',
            'queue_prefix' => 'B',
            'description' => 'Pelayanan bedah umum dan digestif',
            'status' => 'ACTIVE',
            'is_active' => true,
        ]);
        $this->doctor = Doctor::create([
            'user_id' => $this->doctorUser->id,
            'clinic_id' => $clinic->id,
            'doctor_number' => 'DOC-SPB-001',
            'full_name' => 'dr. Bedah Sp.B',
            'license_number' => 'SIP/2026/SPB/001',
            'specialization' => 'Bedah Umum',
            'status' => 'ACTIVE',
        ]);

        // 3. Nurse
        $this->nurseUser = User::factory()->create([
            'role' => User::ROLE_NURSE,
            'name' => 'Ns. Ratna S.Kep',
            'email' => 'nurse.ratna@simrs.test',
        ]);

        // 4. Patients
        $this->patientUserA = User::factory()->create([
            'role' => User::ROLE_PATIENT,
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@test.com',
        ]);
        $this->patientA = Patient::create([
            'user_id' => $this->patientUserA->id,
            'patient_number' => 'RM-2026-0001',
            'medical_record_number' => 'RM-2026-0001',
            'full_name' => 'Budi Santoso',
            'nik' => '3201010101900001',
            'gender' => 'L',
            'date_of_birth' => '1990-01-01',
            'blood_type' => 'O',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 10 Jakarta',
        ]);

        $this->patientUserB = User::factory()->create([
            'role' => User::ROLE_PATIENT,
            'name' => 'Siti Rahmawati',
            'email' => 'siti.rahma@test.com',
        ]);
        $this->patientB = Patient::create([
            'user_id' => $this->patientUserB->id,
            'patient_number' => 'RM-2026-0002',
            'medical_record_number' => 'RM-2026-0002',
            'full_name' => 'Siti Rahmawati',
            'nik' => '3201010101920002',
            'gender' => 'P',
            'date_of_birth' => '1992-05-15',
            'blood_type' => 'A',
            'phone' => '081298765432',
            'address' => 'Jl. Sudirman No. 25 Bandung',
        ]);

        // 5. Inpatient Setup (Ward, Room, Beds)
        $this->ward = Ward::create([
            'name' => 'Bangsal Bedah Terpadu',
            'gender_policy' => 'ALL',
            'description' => 'Gedung Bedah Lantai 3',
        ]);
        $this->room = Room::create([
            'ward_id' => $this->ward->id,
            'room_number' => '301',
            'room_class' => 'KELAS_1',
            'price_per_day' => 450000,
        ]);
        $this->bed1 = Bed::create([
            'room_id' => $this->room->id,
            'bed_number' => 'Bed 301-A',
            'status' => Bed::STATUS_AVAILABLE,
        ]);
        $this->bed2 = Bed::create([
            'room_id' => $this->room->id,
            'bed_number' => 'Bed 301-B',
            'status' => Bed::STATUS_AVAILABLE,
        ]);

        // 6. Operating Room Setup
        $this->operatingRoom = OperatingRoom::create([
            'code' => 'OK-01',
            'name' => 'Kamar Bedah Sentral 1',
            'room_type' => 'MAJOR',
            'location' => 'Gedung Bedah Lt. 2',
            'equipment_notes' => 'Lampu ganda LED, Mesin Anestesi GE, Meja Operasi Elektrik',
            'is_active' => true,
        ]);

        // 7. Medicine Setup
        $this->medicine = Medicine::create([
            'sku' => 'MED-CEF-001',
            'name' => 'Ceftriaxone 1g Injeksi',
            'category' => 'Antibiotik Injeksi',
            'unit' => 'Vial',
            'price' => 75000,
            'stock' => 100,
            'minimum_stock' => 10,
            'batch_number' => 'BATCH-CEF-01',
            'expiry_date' => Carbon::now()->addYear(),
            'is_active' => true,
        ]);
    }

    /**
     * Workflow C: Operating Room CRUD & validation check
     */
    public function test_admin_operating_room_crud_and_validation(): void
    {
        // 1. View listing
        $response = $this->actingAs($this->admin)->get(route('admin.operating-rooms.index'));
        $response->assertStatus(200);
        $response->assertSee('Kamar Bedah Sentral 1');

        // 2. Create new OR
        $createResponse = $this->actingAs($this->admin)->post(route('admin.operating-rooms.store'), [
            'code' => 'OK-02',
            'name' => 'Kamar Bedah Cito Emergency',
            'room_type' => 'EMERGENCY',
            'location' => 'Gedung Bedah Lt. 1 IGD',
            'equipment_notes' => 'Peralatan Cito Laparotomi Lengkap',
            'is_active' => 1,
        ]);
        $createResponse->assertRedirect();
        $this->assertDatabaseHas('operating_rooms', [
            'code' => 'OK-02',
            'room_type' => 'EMERGENCY',
        ]);

        $createdRoom = OperatingRoom::where('code', 'OK-02')->first();

        // 3. Update OR
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.operating-rooms.update', $createdRoom), [
            'code' => 'OK-02',
            'name' => 'Kamar Bedah Cito Emergency Updated',
            'room_type' => 'EMERGENCY',
            'location' => 'Gedung Bedah Lt. 1 Sayap Barat',
            'equipment_notes' => 'Peralatan Cito Updated',
            'is_active' => 1,
        ]);
        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('operating_rooms', [
            'id' => $createdRoom->id,
            'name' => 'Kamar Bedah Cito Emergency Updated',
        ]);

        // 4. Delete OR
        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.operating-rooms.destroy', $createdRoom));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('operating_rooms', [
            'id' => $createdRoom->id,
        ]);
    }

    /**
     * Workflow B: Complete Operative Lifecycle & Conflict Detection
     */
    public function test_complete_operative_management_workflow(): void
    {
        // Step 1: Doctor requests surgery
        $requestSurgery = $this->actingAs($this->doctorUser)->post(route('doctor.surgeries.store'), [
            'patient_id' => $this->patientA->id,
            'procedure_name' => 'Apendektomi Laparoskopi',
            'procedure_category' => Surgery::CATEGORY_MAJOR,
            'priority' => Surgery::PRIORITY_ELECTIVE,
            'proposed_date' => Carbon::tomorrow()->toDateString(),
            'diagnosis' => 'Appendicitis Acute Perforasi',
            'anesthesia_type' => 'GENERAL',
            'estimated_duration_minutes' => 120,
            'indication' => 'Apendisitis Akut Perforasi',
            'notes' => 'Puasa 6 jam sebelum operasi dimulai',
        ]);
        $requestSurgery->assertRedirect();

        $surgery = Surgery::where('patient_id', $this->patientA->id)->first();
        $this->assertNotNull($surgery);
        $this->assertEquals(Surgery::STATUS_REQUESTED, $surgery->status);

        // Step 2: Doctor fills WHO Pre-Op Checklist
        $preopResponse = $this->actingAs($this->doctorUser)->post(route('doctor.surgeries.preop.store', $surgery), [
            'readiness_status' => 'READY',
            'is_surgical_site_marked' => 1,
            'is_fasting_confirmed' => 1,
            'fasting_hours' => 8,
            'is_blood_prepared' => 1,
            'blood_type_and_crossmatch' => 'O Rhesus (+)',
            'is_consent_verified' => 1,
            'allergies' => 'Tidak ada riwayat alergi obat',
            'preop_notes' => 'Pasien tenang dan siap di ruang persiapan bedah',
        ]);
        $preopResponse->assertRedirect();
        $surgery->refresh();
        $this->assertEquals(Surgery::STATUS_PRE_OP, $surgery->status);
        $this->assertNotNull($surgery->preop);

        // Step 3: Record Surgical Consent
        $consentResponse = $this->actingAs($this->doctorUser)->post(route('doctor.surgeries.consent.store', $surgery), [
            'consent_status' => 'ACCEPTED',
            'consent_datetime' => Carbon::now()->toDateTimeString(),
            'consenting_person_name' => 'Budi Santoso',
            'consenting_person_relation' => 'Diri Sendiri',
            'consenting_person_id_number' => '3201010101900001',
            'risks_explained' => 1,
            'alternatives_explained' => 1,
            'notes' => 'Pasien telah menyetujui seluruh tindakan pembedahan dan anestesi.',
        ]);
        $consentResponse->assertRedirect();
        $surgery->refresh();
        $this->assertNotNull($surgery->consent);

        // Step 4: Admin schedules the surgery in Operating Room OK-01
        $startTime = Carbon::tomorrow()->setTime(8, 0, 0);
        $endTime = Carbon::tomorrow()->setTime(10, 30, 0);

        $scheduleResponse = $this->actingAs($this->admin)->post(route('admin.surgeries.schedule', $surgery), [
            'operating_room_id' => $this->operatingRoom->id,
            'scheduled_start_time' => $startTime->toDateTimeString(),
            'scheduled_end_time' => $endTime->toDateTimeString(),
            'estimated_duration_minutes' => 150,
            'anesthesiologist_id' => $this->doctor->id,
            'team_members' => [
                [
                    'user_id' => $this->nurseUser->id,
                    'role' => 'SCRUB_NURSE',
                ],
            ],
        ]);
        $scheduleResponse->assertRedirect();
        $surgery->refresh();
        $this->assertEquals(Surgery::STATUS_SCHEDULED, $surgery->status);
        $this->assertEquals($this->operatingRoom->id, $surgery->operating_room_id);
        $this->assertCount(2, $surgery->teamMembers);

        // Step 5: Conflict check - Schedule another surgery in the same room with overlapping time window
        $surgery2 = Surgery::create([
            'surgery_number' => 'OP-2026-TEST2',
            'patient_id' => $this->patientB->id,
            'doctor_id' => $this->doctor->id,
            'procedure_name' => 'Hernioraphy',
            'procedure_category' => Surgery::CATEGORY_MEDIUM,
            'priority' => Surgery::PRIORITY_ELECTIVE,
            'proposed_date' => Carbon::tomorrow()->toDateString(),
            'status' => Surgery::STATUS_READY,
            'diagnosis' => 'Hernia Inguinalis Lateralis',
            'anesthesia_type' => 'SPINAL',
            'estimated_duration_minutes' => 60,
        ]);

        $overlappingSchedule = $this->actingAs($this->admin)->post(route('admin.surgeries.schedule', $surgery2), [
            'operating_room_id' => $this->operatingRoom->id,
            'scheduled_start_time' => Carbon::tomorrow()->setTime(9, 0, 0)->toDateTimeString(), // overlaps 08:00 - 10:30!
            'scheduled_end_time' => Carbon::tomorrow()->setTime(11, 0, 0)->toDateTimeString(),
        ]);
        $overlappingSchedule->assertSessionHasErrors('schedule');

        // Step 6: Doctor marks surgery IN_PROGRESS
        $startResponse = $this->actingAs($this->doctorUser)->post(route('doctor.surgeries.start', $surgery));
        $startResponse->assertRedirect();
        $surgery->refresh();
        $this->assertEquals(Surgery::STATUS_IN_PROGRESS, $surgery->status);

        // Step 7: Doctor submits Operative Report
        $recordResponse = $this->actingAs($this->doctorUser)->post(route('doctor.surgeries.record.store', $surgery), [
            'actual_start_time' => Carbon::tomorrow()->setTime(8, 5, 0)->toDateTimeString(),
            'actual_end_time' => Carbon::tomorrow()->setTime(10, 15, 0)->toDateTimeString(),
            'procedure_performed' => 'Laparoscopic Appendectomy 3-trocar technique',
            'findings' => 'Appendix retrocecal gangrenous tanpa perforasi bebas',
            'procedure_notes' => 'Ligasi mesoappendix, pemotongan appendix dengan endoloop, toilet peritoneal',
            'complications' => 'Tidak ada komplikasi intraoperatif',
            'estimated_blood_loss_ml' => 30,
            'specimen_info' => 'Jaringan appendix untuk PA',
            'post_op_instructions' => 'Awasi tanda perdarahan, analgetik IV, bertahap minum setelah bising usus (+)',
        ]);
        $recordResponse->assertRedirect();
        $surgery->refresh();
        $this->assertEquals(Surgery::STATUS_RECOVERY, $surgery->status);
        $this->assertNotNull($surgery->record);

        // Step 8: Nurse monitors PACU recovery and enters Aldrete Score
        $recoveryResponse = $this->actingAs($this->nurseUser)->post(route('staff.nurse.surgeries.recovery.store', $surgery), [
            'recovery_status' => 'TRANSFERRED_TO_WARD',
            'aldrete_score' => 10,
            'consciousness_level' => 'Sadar Penuh',
            'respiration_status' => 'Spontan, Jalan Nafas Bebas',
            'circulation_status' => 'Hemodinamik Stabil',
            'post_op_monitoring_notes' => 'Pasien sadar penuh, tanda vital stabil, infus lancar',
            'discharge_criteria_met' => 1,
        ]);
        $recoveryResponse->assertRedirect();
        $surgery->refresh();
        $this->assertEquals(Surgery::STATUS_COMPLETED, $surgery->status);
        $this->assertEquals(10, $surgery->recovery->aldrete_score);
    }

    /**
     * Workflow A: Inpatient Care, Anti-Collision Bed Lock, Visite SOAP, Vital Signs, MAR, Bed Transfer & Discharge
     */
    public function test_inpatient_rawat_inap_comprehensive_care(): void
    {
        // Step 1: Nurse admits patient into Bed 301-A
        $admitResponse = $this->actingAs($this->nurseUser)->post(route('staff.nurse.admit'), [
            'patient_id' => $this->patientA->id,
            'doctor_id' => $this->doctor->id,
            'bed_id' => $this->bed1->id,
            'admission_date' => Carbon::now()->toDateTimeString(),
            'diagnosis_initial' => 'Post Laparotomi Cito H-1',
        ]);
        $admitResponse->assertRedirect();

        $admission = Admission::where('patient_id', $this->patientA->id)->where('status', 'ACTIVE')->first();
        $this->assertNotNull($admission);
        $this->bed1->refresh();
        $this->assertEquals(Bed::STATUS_OCCUPIED, $this->bed1->status);
        $this->assertEquals("BED_{$this->bed1->id}", $admission->active_bed_lock);

        // Anti-collision verification: Cannot admit another patient to the same bed
        $duplicateAdmit = $this->actingAs($this->nurseUser)->post(route('staff.nurse.admit'), [
            'patient_id' => $this->patientB->id,
            'doctor_id' => $this->doctor->id,
            'bed_id' => $this->bed1->id,
            'admission_date' => Carbon::now()->toDateTimeString(),
            'diagnosis_initial' => 'Gastritis Kronis',
        ]);
        $duplicateAdmit->assertSessionHasErrors('admit');

        // Step 2: Doctor conducts Visite & records SOAP CPPT
        $visiteResponse = $this->actingAs($this->doctorUser)->post(route('doctor.inpatient.visit.store', $admission), [
            'subjective' => 'Nyeri luka operasi berkurang, bising usus sudah positif, mual (-)',
            'objective' => 'KU sedang, CM, TD: 118/76 mmHg, N: 80x/m, RR: 18x/m, Suhu: 36.6 C, luka operasi bersih tanpa rembesan',
            'assessment' => 'Post Apendektomi H+1 kondisi stabil menuju perbaikan',
            'plan' => 'Mobilisasi bertahap, diet bubur saring, lanjutkan analgetik dan antibiotik',
            'vital_signs' => [
                'blood_pressure' => '118/76',
                'heart_rate' => 80,
                'respiratory_rate' => 18,
                'temperature' => 36.6,
                'oxygen_saturation' => 99,
            ],
            'notes' => 'Ganti perban jika rembes, pantau urin output',
        ]);
        $visiteResponse->assertRedirect();
        $this->assertDatabaseHas('doctor_visits', [
            'admission_id' => $admission->id,
            'doctor_id' => $this->doctor->id,
            'assessment' => 'Post Apendektomi H+1 kondisi stabil menuju perbaikan',
        ]);

        // Step 3: Nurse records Vital Signs (TTV) and Nursing Care
        $nursingResponse = $this->actingAs($this->nurseUser)->post(route('staff.nurse.admissions.nursing-record.store', $admission), [
            'record_datetime' => Carbon::now()->toDateTimeString(),
            'shift' => 'MORNING',
            'patient_condition' => 'Pasien tenang di tempat tidur',
            'systolic' => 120,
            'diastolic' => 80,
            'heart_rate' => 82,
            'respiratory_rate' => 19,
            'temperature' => 36.7,
            'oxygen_saturation' => 99,
            'pain_scale' => 2,
            'nursing_assessment' => 'Kesiapan peningkatan nutrisi',
            'nursing_intervention' => 'Membantu mobilisasi duduk di tempat tidur',
            'nursing_evaluation' => 'Pasien dapat duduk mandiri tanpa pusing',
        ]);
        $nursingResponse->assertRedirect();
        $this->assertDatabaseHas('nursing_records', [
            'admission_id' => $admission->id,
            'temperature' => 36.7,
            'oxygen_saturation' => 99,
        ]);

        // Step 4: Nurse records Inpatient Medication Administration (MAR)
        $medicationResponse = $this->actingAs($this->nurseUser)->post(route('staff.nurse.admissions.medication.store', $admission), [
            'medicine_id' => $this->medicine->id,
            'dose_given' => '1 vial (1g)',
            'route' => 'IV',
            'administered_at' => Carbon::now()->toDateTimeString(),
            'status' => 'GIVEN',
            'notes' => 'Skin test negatif, tidak ada tanda alergi',
        ]);
        $medicationResponse->assertRedirect();
        $this->assertDatabaseHas('inpatient_medications', [
            'admission_id' => $admission->id,
            'medicine_id' => $this->medicine->id,
            'status' => 'GIVEN',
        ]);

        // Step 5: Transfer Patient Bed to Bed 301-B
        $transferResponse = $this->actingAs($this->nurseUser)->post(route('staff.nurse.admissions.transfer-bed', $admission), [
            'bed_id' => $this->bed2->id,
        ]);
        $transferResponse->assertRedirect();
        $admission->refresh();
        $this->bed1->refresh();
        $this->bed2->refresh();

        $this->assertEquals($this->bed2->id, $admission->bed_id);
        $this->assertEquals("BED_{$this->bed2->id}", $admission->active_bed_lock);
        $this->assertEquals(Bed::STATUS_AVAILABLE, $this->bed1->status);
        $this->assertEquals(Bed::STATUS_OCCUPIED, $this->bed2->status);

        // Step 6: Discharge Patient with structured discharge resume & billing
        $dischargeResponse = $this->actingAs($this->doctorUser)->post(route('doctor.inpatient.discharge', $admission), [
            'discharge_date' => Carbon::now()->toDateTimeString(),
            'diagnosis_discharge' => 'Post Apendektomi Laparoskopi Pemulihan Baik',
            'discharge_condition' => 'HEALED',
            'home_instructions' => 'Kontrol jahitan 5 hari lagi, luka dijaga tetap kering, obat oral diminum teratur.',
            'follow_up_date' => Carbon::now()->addDays(5)->toDateString(),
            'follow_up_doctor_id' => $this->doctor->id,
        ]);
        $dischargeResponse->assertRedirect();

        $admission->refresh();
        $this->bed2->refresh();
        $this->assertEquals('DISCHARGED', $admission->status);
        $this->assertNull($admission->active_bed_lock);
        $this->assertEquals(Bed::STATUS_AVAILABLE, $this->bed2->status);
        $this->assertEquals('HEALED', $admission->discharge_condition);
        $this->assertNotNull($admission->invoice);
    }

    /**
     * Patient Care Timeline Integration Test
     */
    public function test_patient_care_timeline_aggregation(): void
    {
        // Create an admission and a surgery for patient A
        $admission = Admission::create([
            'patient_id' => $this->patientA->id,
            'doctor_id' => $this->doctor->id,
            'bed_id' => $this->bed1->id,
            'admission_number' => 'ADM-2026-TEST',
            'admission_date' => Carbon::now()->subDays(2),
            'status' => 'ACTIVE',
            'diagnosis_initial' => 'Akut Abdomen',
            'active_bed_lock' => "BED_{$this->bed1->id}",
        ]);

        $surgery = Surgery::create([
            'surgery_number' => 'OP-2026-TEST',
            'patient_id' => $this->patientA->id,
            'doctor_id' => $this->doctor->id,
            'admission_id' => $admission->id,
            'procedure_name' => 'Apendektomi Cito',
            'procedure_category' => Surgery::CATEGORY_MAJOR,
            'priority' => Surgery::PRIORITY_EMERGENCY,
            'proposed_date' => Carbon::now()->subDay()->toDateString(),
            'status' => Surgery::STATUS_COMPLETED,
            'diagnosis' => 'Appendicitis Akut',
            'anesthesia_type' => 'GENERAL',
            'estimated_duration_minutes' => 90,
        ]);

        DoctorVisit::create([
            'admission_id' => $admission->id,
            'doctor_id' => $this->doctor->id,
            'visit_datetime' => Carbon::now()->subHours(6),
            'subjective' => 'Keluhan membaik',
            'objective' => 'Luka kering',
            'assessment' => 'Perbaikan klinis',
            'plan' => 'Lanjutkan perawatan',
        ]);

        $service = app(PatientTimelineService::class);
        $timeline = $service->getTimeline($this->patientA);

        $this->assertNotEmpty($timeline);
        $types = collect($timeline)->pluck('type')->all();
        $this->assertContains('ADMISSION', $types);
        $this->assertContains('SURGERY', $types);
        $this->assertContains('DOCTOR_VISIT', $types);

        $categories = collect($timeline)->pluck('category')->all();
        $this->assertContains('Rawat Inap', $categories);
        $this->assertContains('Operasi & Bedah', $categories);

        // View timeline from Patient Portal
        $response = $this->actingAs($this->patientUserA)->get(route('patient.timeline.index'));
        $response->assertStatus(200);
        $response->assertSee('Apendektomi Cito');
    }

    /**
     * Patient Portal Views & Strict IDOR Isolation Test
     */
    public function test_patient_portal_views_and_idor_isolation(): void
    {
        $admissionA = Admission::create([
            'patient_id' => $this->patientA->id,
            'doctor_id' => $this->doctor->id,
            'bed_id' => $this->bed1->id,
            'admission_number' => 'ADM-A-001',
            'admission_date' => Carbon::now()->subDay(),
            'status' => 'ACTIVE',
            'diagnosis_initial' => 'Diagnosa Pasien A',
            'active_bed_lock' => "BED_{$this->bed1->id}",
        ]);

        $surgeryA = Surgery::create([
            'surgery_number' => 'OP-A-001',
            'patient_id' => $this->patientA->id,
            'doctor_id' => $this->doctor->id,
            'procedure_name' => 'Operasi Pasien A',
            'procedure_category' => Surgery::CATEGORY_MEDIUM,
            'priority' => Surgery::PRIORITY_ELECTIVE,
            'proposed_date' => Carbon::now()->toDateString(),
            'status' => Surgery::STATUS_SCHEDULED,
            'diagnosis' => 'Diagnosa Preop A',
            'anesthesia_type' => 'GENERAL',
            'estimated_duration_minutes' => 60,
        ]);

        // 1. Patient A can view own records
        $responseInpatientA = $this->actingAs($this->patientUserA)->get(route('patient.inpatient.show', $admissionA));
        $responseInpatientA->assertStatus(200);
        $responseInpatientA->assertSee('ADM-A-001');

        $responseSurgeryA = $this->actingAs($this->patientUserA)->get(route('patient.surgeries.show', $surgeryA));
        $responseSurgeryA->assertStatus(200);
        $responseSurgeryA->assertSee('OP-A-001');

        // 2. Patient B CANNOT view Patient A's records (Strict IDOR Protection)
        $responseForbiddenInpatient = $this->actingAs($this->patientUserB)->get(route('patient.inpatient.show', $admissionA));
        $responseForbiddenInpatient->assertStatus(403);

        $responseForbiddenSurgery = $this->actingAs($this->patientUserB)->get(route('patient.surgeries.show', $surgeryA));
        $responseForbiddenSurgery->assertStatus(403);
    }

    /**
     * Admin Dashboard Upgrade (#35) Operational Metrics & Section A-K
     */
    public function test_admin_dashboard_upgrade_section_35(): void
    {
        // Populate sample admissions and surgeries
        Admission::create([
            'patient_id' => $this->patientA->id,
            'doctor_id' => $this->doctor->id,
            'bed_id' => $this->bed1->id,
            'admission_number' => 'ADM-TODAY-01',
            'admission_date' => Carbon::today()->setTime(7, 0, 0),
            'status' => 'ACTIVE',
            'diagnosis_initial' => 'Observasi Rawat Inap',
            'active_bed_lock' => "BED_{$this->bed1->id}",
        ]);

        Surgery::create([
            'surgery_number' => 'OP-TODAY-01',
            'patient_id' => $this->patientA->id,
            'doctor_id' => $this->doctor->id,
            'operating_room_id' => $this->operatingRoom->id,
            'procedure_name' => 'Operasi Sentral Hari Ini',
            'procedure_category' => Surgery::CATEGORY_MAJOR,
            'priority' => Surgery::PRIORITY_ELECTIVE,
            'proposed_date' => Carbon::today()->toDateString(),
            'scheduled_start_time' => Carbon::today()->setTime(10, 0, 0),
            'scheduled_end_time' => Carbon::today()->setTime(12, 0, 0),
            'status' => Surgery::STATUS_IN_PROGRESS,
            'diagnosis' => 'Kasus Bedah Aktif',
            'anesthesia_type' => 'GENERAL',
            'estimated_duration_minutes' => 120,
        ]);

        AuditLog::record('SURGERY_IN_PROGRESS', null, null, ['status' => 'IN_PROGRESS'], $this->admin->id);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);

        // Verify key operational components render properly
        $response->assertSee('Dashboard Operasional & Manajemen Sistem', false);
        $response->assertSee('Pasien Hari Ini');
        $response->assertSee('Operasi Sentral Hari Ini');
        $response->assertSee('Kamar Bedah Sentral 1');
        $response->assertSee('Status Kamar Operasi (Operating Rooms)');
        $response->assertSee('Monitoring Kapasitas Bangsal (Wards)');
    }
}
