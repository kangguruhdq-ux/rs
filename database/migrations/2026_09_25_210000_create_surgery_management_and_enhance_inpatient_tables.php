<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Operating Rooms
        Schema::create('operating_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 50)->unique();
            $table->string('room_type', 50)->default('GENERAL');
            $table->string('location', 150)->nullable();
            $table->text('equipment_notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Surgeries
        Schema::create('surgeries', function (Blueprint $table) {
            $table->id();
            $table->string('surgery_number', 50)->unique()->index();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete(); // Lead Surgeon / Operator
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->foreignId('admission_id')->nullable()->constrained('admissions')->nullOnDelete();
            $table->foreignId('operating_room_id')->nullable()->constrained('operating_rooms')->nullOnDelete();
            $table->string('procedure_name', 200);
            $table->string('procedure_category', 50)->default('MAJOR'); // MINOR, MEDIUM, MAJOR, SPECIAL
            $table->text('indication')->nullable();
            $table->text('diagnosis');
            $table->string('priority', 50)->default('ELECTIVE'); // ELECTIVE, URGENT, EMERGENCY
            $table->string('anesthesia_type', 50)->default('GENERAL'); // GENERAL, REGIONAL, SPINAL, EPIDURAL, LOCAL, SEDATION
            $table->foreignId('anesthesiologist_id')->nullable()->constrained('doctors')->nullOnDelete();
            $table->date('proposed_date');
            $table->dateTime('scheduled_start_time')->nullable()->index();
            $table->dateTime('scheduled_end_time')->nullable()->index();
            $table->integer('estimated_duration_minutes')->default(60);
            $table->string('status', 50)->default('REQUESTED')->index(); // REQUESTED, PRE_OP, SCHEDULED, READY, IN_PROGRESS, RECOVERY, COMPLETED, CANCELLED
            $table->text('cancellation_reason')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 3. Surgery Team Members
        Schema::create('surgery_team_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surgery_id')->constrained('surgeries')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role', 50); // LEAD_SURGEON, ASSISTANT_SURGEON, ANESTHESIOLOGIST, SCRUB_NURSE, CIRCULATING_NURSE, ANESTHESIA_NURSE, STAFF
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        // 4. Pre-operative Assessment & Surgical Safety Checklist
        Schema::create('surgery_preops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surgery_id')->unique()->constrained('surgeries')->cascadeOnDelete();
            $table->text('allergies')->nullable();
            $table->text('current_medication')->nullable();
            $table->text('relevant_examination')->nullable();
            $table->text('lab_results_summary')->nullable();
            $table->text('radiology_results_summary')->nullable();
            $table->text('anesthesia_assessment')->nullable();
            $table->integer('fasting_hours')->nullable();
            $table->boolean('is_fasting_confirmed')->default(false);
            $table->boolean('is_blood_prepared')->default(false);
            $table->string('blood_type_and_crossmatch', 50)->nullable();
            $table->boolean('is_surgical_site_marked')->default(false);
            $table->boolean('is_consent_verified')->default(false);
            $table->text('preop_notes')->nullable();
            $table->string('readiness_status', 50)->default('NOT_READY'); // NOT_READY, PENDING_CLEARANCE, READY, CLEARED
            $table->dateTime('cleared_at')->nullable();
            $table->foreignId('cleared_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 5. Surgical Informed Consent
        Schema::create('surgery_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surgery_id')->unique()->constrained('surgeries')->cascadeOnDelete();
            $table->string('consent_status', 50)->default('PENDING'); // PENDING, ACCEPTED, DECLINED
            $table->dateTime('consent_datetime')->nullable();
            $table->string('consenting_person_name');
            $table->string('consenting_person_relation', 100);
            $table->string('consenting_person_id_number', 50)->nullable();
            $table->string('witness_name')->nullable();
            $table->string('witness_relation', 100)->nullable();
            $table->boolean('risks_explained')->default(true);
            $table->boolean('alternatives_explained')->default(true);
            $table->text('notes')->nullable();
            $table->string('attachment_path')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 6. Operative Report / Laporan Operasi
        Schema::create('surgery_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surgery_id')->unique()->constrained('surgeries')->cascadeOnDelete();
            $table->dateTime('actual_start_time');
            $table->dateTime('actual_end_time');
            $table->text('procedure_performed');
            $table->text('findings')->nullable();
            $table->text('procedure_notes')->nullable();
            $table->text('complications')->nullable();
            $table->integer('estimated_blood_loss_ml')->default(0);
            $table->text('specimen_info')->nullable();
            $table->string('drain_info')->nullable();
            $table->string('implant_info')->nullable();
            $table->text('post_op_instructions')->nullable();
            $table->dateTime('operator_confirmed_at')->nullable();
            $table->foreignId('operator_confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 7. Post-Operative Recovery / PACU Monitoring
        Schema::create('surgery_recoveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surgery_id')->unique()->constrained('surgeries')->cascadeOnDelete();
            $table->string('recovery_status', 50)->default('IN_PACU'); // IN_PACU, STABLE, TRANSFERRED_TO_WARD, TRANSFERRED_TO_ICU, DISCHARGED
            $table->integer('aldrete_score')->nullable();
            $table->json('vital_signs')->nullable();
            $table->string('consciousness_level', 50)->nullable();
            $table->string('respiration_status', 100)->nullable();
            $table->string('circulation_status', 100)->nullable();
            $table->text('post_op_monitoring_notes')->nullable();
            $table->boolean('discharge_criteria_met')->default(false);
            $table->text('follow_up_plan')->nullable();
            $table->foreignId('responsible_nurse_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('transferred_to_admission_id')->nullable()->constrained('admissions')->nullOnDelete();
            $table->dateTime('transferred_at')->nullable();
            $table->timestamps();
        });

        // 8. Enhance Admissions Table
        Schema::table('admissions', function (Blueprint $table) {
            $table->string('admission_source', 50)->default('OUTPATIENT')->after('status');
            $table->string('insurance_type', 50)->default('UMUM')->after('admission_source');
            $table->text('admission_notes')->nullable()->after('insurance_type');
            $table->string('discharge_condition', 50)->nullable()->after('diagnosis_discharge');
            $table->text('home_instructions')->nullable()->after('discharge_condition');
            $table->date('follow_up_date')->nullable()->after('home_instructions');
            $table->foreignId('follow_up_doctor_id')->nullable()->constrained('doctors')->nullOnDelete()->after('follow_up_date');
        });

        // 9. Doctor Visits (Visite SOAP)
        Schema::create('doctor_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->constrained('admissions')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->dateTime('visit_datetime');
            $table->text('subjective');
            $table->text('objective');
            $table->text('assessment');
            $table->text('plan');
            $table->text('orders')->nullable();
            $table->json('vital_signs')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 10. Nursing Records (Asuhan Keperawatan & TTV)
        Schema::create('nursing_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->constrained('admissions')->cascadeOnDelete();
            $table->foreignId('nurse_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('record_datetime');
            $table->string('shift', 30)->default('MORNING');
            $table->text('patient_condition')->nullable();
            $table->integer('systolic')->nullable();
            $table->integer('diastolic')->nullable();
            $table->integer('heart_rate')->nullable();
            $table->integer('respiratory_rate')->nullable();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->decimal('oxygen_saturation', 4, 1)->nullable();
            $table->integer('pain_scale')->nullable();
            $table->string('gcs', 20)->nullable();
            $table->text('nursing_assessment')->nullable();
            $table->text('nursing_intervention')->nullable();
            $table->text('nursing_evaluation')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 11. Inpatient Medication Administration
        Schema::create('inpatient_medications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->constrained('admissions')->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines')->cascadeOnDelete();
            $table->foreignId('prescription_id')->nullable()->constrained('prescriptions')->nullOnDelete();
            $table->foreignId('nurse_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('administered_at');
            $table->string('dose_given', 100);
            $table->string('route', 50)->default('ORAL');
            $table->string('status', 50)->default('GIVEN');
            $table->string('reason_skipped_or_held')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inpatient_medications');
        Schema::dropIfExists('nursing_records');
        Schema::dropIfExists('doctor_visits');

        Schema::table('admissions', function (Blueprint $table) {
            $table->dropForeign(['follow_up_doctor_id']);
            $table->dropColumn([
                'admission_source',
                'insurance_type',
                'admission_notes',
                'discharge_condition',
                'home_instructions',
                'follow_up_date',
                'follow_up_doctor_id',
            ]);
        });

        Schema::dropIfExists('surgery_recoveries');
        Schema::dropIfExists('surgery_records');
        Schema::dropIfExists('surgery_consents');
        Schema::dropIfExists('surgery_preops');
        Schema::dropIfExists('surgery_team_members');
        Schema::dropIfExists('surgeries');
        Schema::dropIfExists('operating_rooms');
    }
};
