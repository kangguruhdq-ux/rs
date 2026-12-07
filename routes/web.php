<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Api\PaymentWebhookController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Doctor;
use App\Http\Controllers\Patient;
use App\Http\Controllers\PublicSite\PublicController;
use App\Http\Controllers\Staff;
use App\Http\Controllers\SuperAdmin;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/clinics', [PublicController::class, 'clinics'])->name('clinics.index');
Route::get('/doctors', [PublicController::class, 'doctors'])->name('doctors.index');
Route::get('/doctors/{doctor}', [PublicController::class, 'doctorDetail'])->name('doctors.show');
Route::get('/services', [PublicController::class, 'services'])->name('services.index');
Route::get('/facilities', [PublicController::class, 'facilities'])->name('facilities.index');
Route::get('/emergency', [PublicController::class, 'emergency'])->name('emergency');
Route::get('/articles', [PublicController::class, 'articles'])->name('articles.index');
Route::get('/articles/{slug}', [PublicController::class, 'articleDetail'])->name('articles.show');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->name('contact.submit')->middleware('throttle:5,1');
Route::get('/verify/{document_code}', [PublicController::class, 'verifyDocument'])->name('document.verify');

// Medical Check Up, Info Kamar & Jadwal Dokter (Bethesda Features)
Route::get('/mcu', [PublicController::class, 'mcu'])->name('public.mcu');
Route::get('/mcu-packages', [PublicController::class, 'mcu'])->name('mcu.index');
Route::get('/bed-availability', [PublicController::class, 'bedAvailability'])->name('public.beds');
Route::get('/ketersediaan-kamar', [PublicController::class, 'bedAvailability'])->name('bed-availability');
Route::get('/info-ketersediaan-kamar', [PublicController::class, 'bedAvailability'])->name('public.bed-availability');
Route::get('/schedules', [PublicController::class, 'schedules'])->name('public.schedules');
Route::get('/jadwal-dokter', [PublicController::class, 'schedules'])->name('doctors.schedules');

// Bethesda Comprehensive Features: Sejarah, Layanan Unggulan, Obat Publik, Agenda, Jam Besuk, Alur Pasien, Rekanan Asuransi
Route::get('/history', [PublicController::class, 'history'])->name('public.history');
Route::get('/sejarah', [PublicController::class, 'history'])->name('history');
Route::get('/center-of-excellence', [PublicController::class, 'excellence'])->name('public.excellence');
Route::get('/layanan-unggulan', [PublicController::class, 'excellence'])->name('center-of-excellence');
Route::get('/medicines', [PublicController::class, 'medicines'])->name('medicines.index');
Route::get('/obat-dan-farmasi', [PublicController::class, 'medicines'])->name('public.medicines');
Route::get('/agendas', [PublicController::class, 'agendas'])->name('agendas.index');
Route::get('/agenda-kegiatan', [PublicController::class, 'agendas'])->name('public.agendas');
Route::get('/agendas/{slug}', [PublicController::class, 'agendaDetail'])->name('agendas.show');
Route::get('/agenda/{slug}', [PublicController::class, 'agendaDetail'])->name('public.agendas.show');
Route::get('/visiting-hours', [PublicController::class, 'visitingHours'])->name('visiting-hours');
Route::get('/jam-besuk', [PublicController::class, 'visitingHours'])->name('public.visiting-hours');
Route::get('/patient-flow', [PublicController::class, 'patientFlow'])->name('patient-flow');
Route::get('/alur-pelayanan', [PublicController::class, 'patientFlow'])->name('public.patient-flow');
Route::get('/partners', [PublicController::class, 'partners'])->name('partners.index');
Route::get('/rekanan-asuransi', [PublicController::class, 'partners'])->name('public.partners');
Route::get('/api/search/global', [PublicController::class, 'globalSearch'])->name('api.search.global');

// Public Payment Webhook
Route::post('/api/payment/webhook', [PaymentWebhookController::class, 'handle'])->name('api.payment.webhook');

// TV Screen Queue Display & Live Status
Route::get('/display/queues', [\App\Http\Controllers\QueueDisplayController::class, 'index'])->name('display.queues');
Route::get('/api/queues/active', [\App\Http\Controllers\QueueDisplayController::class, 'getActiveQueues'])->name('api.queues.active');

// Master ICD-10 Search Autocomplete
Route::get('/api/icd10/search', [\App\Http\Controllers\Api\Icd10Controller::class, 'search'])->name('api.icd10.search');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Patient Portal Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:' . User::ROLE_PATIENT])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [Patient\DashboardController::class, 'index'])->name('dashboard');

    // Appointments
    Route::get('/appointments', [Patient\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [Patient\AppointmentController::class, 'create'])->name('appointments.create');
    Route::get('/appointments/available-slots', [Patient\AppointmentController::class, 'getAvailableSlots'])->name('appointments.available-slots');
    Route::post('/appointments', [Patient\AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [Patient\AppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/cancel', [Patient\AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/check-in', [Patient\AppointmentController::class, 'checkIn'])->name('appointments.checkin');
    Route::delete('/appointments/{appointment}', [Patient\AppointmentController::class, 'destroy'])->name('appointments.destroy');
    Route::get('/appointments/{appointment}/pdf', [Patient\AppointmentController::class, 'downloadPdf'])->name('appointments.pdf');

    // Medical Records
    Route::get('/medical-records', [Patient\MedicalRecordController::class, 'index'])->name('medical-records.index');
    Route::get('/medical-records/{medicalRecord}', [Patient\MedicalRecordController::class, 'show'])->name('medical-records.show');

    // Prescriptions
    Route::get('/prescriptions', [Patient\PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('/prescriptions/{prescription}', [Patient\PrescriptionController::class, 'show'])->name('prescriptions.show');

    // Laboratory
    Route::get('/laboratory', [Patient\LaboratoryController::class, 'index'])->name('laboratory.index');
    Route::get('/laboratory/{labOrder}', [Patient\LaboratoryController::class, 'show'])->name('laboratory.show');
    Route::get('/laboratory/{labOrder}/download', [Patient\LaboratoryController::class, 'download'])->name('laboratory.download');

    // Radiology
    Route::get('/radiology', [Patient\RadiologyController::class, 'index'])->name('radiology.index');
    Route::get('/radiology/{radiologyOrder}', [Patient\RadiologyController::class, 'show'])->name('radiology.show');
    Route::get('/radiology/{radiologyOrder}/download', [Patient\RadiologyController::class, 'download'])->name('radiology.download');

    // Invoices & Billing
    Route::get('/invoices', [Patient\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [Patient\InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/pdf', [Patient\InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
    Route::get('/invoices/{invoice}/pay/simulator', [Patient\InvoiceController::class, 'paySimulator'])->name('invoices.pay.simulator');
    Route::post('/invoices/{invoice}/pay/simulator', [Patient\InvoiceController::class, 'processSimulatorPayment'])->name('invoices.pay.simulator.process');

    // Inpatient / Rawat Inap Portal
    Route::get('/inpatient', [Patient\InpatientController::class, 'index'])->name('inpatient.index');
    Route::get('/inpatient/{admission}', [Patient\InpatientController::class, 'show'])->name('inpatient.show');

    // Surgery / Operative Journey Portal
    Route::get('/surgeries', [Patient\SurgeryController::class, 'index'])->name('surgeries.index');
    Route::get('/surgeries/{surgery}', [Patient\SurgeryController::class, 'show'])->name('surgeries.show');

    // Patient Care Timeline
    Route::get('/timeline', [Patient\TimelineController::class, 'index'])->name('timeline.index');

    // Profile
    Route::get('/profile', [Patient\ProfileController::class, 'edit'])->name('profile');
    Route::get('/profile/edit', [Patient\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Patient\ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Doctor Portal Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:' . User::ROLE_DOCTOR])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [Doctor\DashboardController::class, 'index'])->name('dashboard');

    // Appointments & Clinical Consultations
    Route::get('/appointments', [Doctor\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [Doctor\AppointmentController::class, 'show'])->name('appointments.show');
    Route::get('/appointments/{appointment}/consult', [Doctor\AppointmentController::class, 'consult'])->name('appointments.consult');
    Route::post('/appointments/{appointment}/consult', [Doctor\AppointmentController::class, 'storeConsultation'])->name('appointments.consult.store');
    Route::delete('/appointments/{appointment}', [Doctor\AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // Medical Records & Amendments
    Route::get('/medical-records', [Doctor\MedicalRecordController::class, 'index'])->name('medical-records.index');
    Route::get('/medical-records/{medicalRecord}', [Doctor\MedicalRecordController::class, 'show'])->name('medical-records.show');
    Route::get('/medical-records/{medicalRecord}/edit', [Doctor\MedicalRecordController::class, 'edit'])->name('medical-records.edit');
    Route::put('/medical-records/{medicalRecord}', [Doctor\MedicalRecordController::class, 'update'])->name('medical-records.update');
    Route::delete('/medical-records/{medicalRecord}', [Doctor\MedicalRecordController::class, 'destroy'])->name('medical-records.destroy');

    // Doctor e-Prescriptions (Direct to Pharmacy)
    Route::get('/prescriptions', [Doctor\PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('/prescriptions/create', [Doctor\PrescriptionController::class, 'create'])->name('prescriptions.create');
    Route::post('/prescriptions', [Doctor\PrescriptionController::class, 'store'])->name('prescriptions.store');

    // Doctor Quota Management (ACC Penambahan Kuota)
    Route::post('/schedules/{schedule}/increase-quota', [Doctor\DashboardController::class, 'increaseQuota'])->name('schedules.increase-quota');
    Route::post('/quota-requests/{quotaRequest}/approve', [Doctor\DashboardController::class, 'approveQuotaRequest'])->name('quota-requests.approve');
    Route::post('/quota-requests/{quotaRequest}/reject', [Doctor\DashboardController::class, 'rejectQuotaRequest'])->name('quota-requests.reject');

    // Inpatient / Rawat Inap & Visite
    Route::get('/inpatient', [Doctor\InpatientController::class, 'index'])->name('inpatient.index');
    Route::get('/inpatient/{admission}', [Doctor\InpatientController::class, 'show'])->name('inpatient.show');
    Route::post('/inpatient/{admission}/visit', [Doctor\InpatientController::class, 'storeVisit'])->name('inpatient.visit.store');
    Route::post('/inpatient/{admission}/discharge', [Doctor\InpatientController::class, 'discharge'])->name('inpatient.discharge');

    // Surgeries & Operative Management
    Route::get('/surgeries', [Doctor\SurgeryController::class, 'index'])->name('surgeries.index');
    Route::get('/surgeries/create', [Doctor\SurgeryController::class, 'create'])->name('surgeries.create');
    Route::post('/surgeries', [Doctor\SurgeryController::class, 'store'])->name('surgeries.store');
    Route::get('/surgeries/{surgery}', [Doctor\SurgeryController::class, 'show'])->name('surgeries.show');
    Route::get('/surgeries/{surgery}/preop', [Doctor\SurgeryController::class, 'preop'])->name('surgeries.preop');
    Route::post('/surgeries/{surgery}/preop', [Doctor\SurgeryController::class, 'storePreop'])->name('surgeries.preop.store');
    Route::get('/surgeries/{surgery}/consent', [Doctor\SurgeryController::class, 'consent'])->name('surgeries.consent');
    Route::post('/surgeries/{surgery}/consent', [Doctor\SurgeryController::class, 'storeConsent'])->name('surgeries.consent.store');
    Route::post('/surgeries/{surgery}/start', [Doctor\SurgeryController::class, 'start'])->name('surgeries.start');
    Route::get('/surgeries/{surgery}/record', [Doctor\SurgeryController::class, 'record'])->name('surgeries.record');
    Route::post('/surgeries/{surgery}/record', [Doctor\SurgeryController::class, 'storeRecord'])->name('surgeries.record.store');
    Route::post('/surgeries/{surgery}/cancel', [Doctor\SurgeryController::class, 'cancel'])->name('surgeries.cancel');
});

/*
|--------------------------------------------------------------------------
| Staff Portal Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('staff')->name('staff.')->group(function () {

    // Registration Staff Desk
    Route::middleware(['role:' . User::ROLE_REGISTRATION . ',' . User::ROLE_ADMIN . ',' . User::ROLE_SUPER_ADMIN])
        ->prefix('registration')->name('registration.')->group(function () {
            Route::get('/', [Staff\RegistrationController::class, 'index'])->name('index');
            Route::get('/dashboard', [Staff\RegistrationController::class, 'index'])->name('dashboard');
            Route::post('/appointments/{appointment}/check-in', [Staff\RegistrationController::class, 'checkIn'])->name('checkin');
            Route::post('/check-in/{appointment}', [Staff\RegistrationController::class, 'checkIn'])->name('check-in');
            Route::post('/queues/{queue}/call', [Staff\RegistrationController::class, 'callQueue'])->name('call');
            Route::post('/call/{queue}', [Staff\RegistrationController::class, 'callQueue'])->name('queues.call');
            Route::post('/queues/{queue}/skip', [Staff\RegistrationController::class, 'skipQueue'])->name('skip');
            Route::post('/skip/{queue}', [Staff\RegistrationController::class, 'skipQueue'])->name('queues.skip');
            Route::delete('/queues/{queue}', [Staff\RegistrationController::class, 'destroyQueue'])->name('queues.destroy');
            Route::post('/walkin', [Staff\RegistrationController::class, 'storeWalkin'])->name('walkin');
            Route::post('/schedules/{schedule}/increase-quota', [Staff\RegistrationController::class, 'increaseQuota'])->name('schedules.increase-quota');
            Route::post('/schedules/{schedule}/request-quota', [Staff\RegistrationController::class, 'submitQuotaRequest'])->name('schedules.request-quota');
            Route::post('/queues/{queue}/priority', [Staff\RegistrationController::class, 'markPriority'])->name('queues.priority');
            Route::post('/queues/{queue}/no-show', [Staff\RegistrationController::class, 'markNoShow'])->name('queues.no-show');
        });

    // Pharmacy Staff
    Route::middleware(['role:' . User::ROLE_PHARMACY . ',' . User::ROLE_ADMIN . ',' . User::ROLE_SUPER_ADMIN])
        ->prefix('pharmacy')->name('pharmacy.')->group(function () {
            Route::get('/', [Staff\PharmacyController::class, 'index'])->name('index');
            Route::post('/', [Staff\PharmacyController::class, 'store'])->name('store');
            Route::get('/dashboard', [Staff\PharmacyController::class, 'index'])->name('dashboard');
            Route::get('/prescriptions/{prescription}', [Staff\PharmacyController::class, 'show'])->name('show');
            Route::put('/prescriptions/{prescription}', [Staff\PharmacyController::class, 'update'])->name('update');
            Route::post('/prescriptions/{prescription}/dispense', [Staff\PharmacyController::class, 'dispense'])->name('dispense');
            Route::delete('/prescriptions/{prescription}', [Staff\PharmacyController::class, 'destroy'])->name('prescriptions.destroy');
            Route::get('/inventory', [Staff\PharmacyController::class, 'inventory'])->name('inventory');
            Route::get('/inventory/ledger', [Staff\PharmacyController::class, 'ledger'])->name('inventory.ledger');
            Route::delete('/inventory/ledger/{movement}', [Staff\PharmacyController::class, 'destroyMovement'])->name('inventory.ledger.destroy');
            Route::get('/inventory/{medicine}/card', [Staff\PharmacyController::class, 'stockCard'])->name('inventory.card');
            Route::post('/inventory', [Staff\PharmacyController::class, 'storeMedicine'])->name('inventory.store');
            Route::put('/inventory/{medicine}', [Staff\PharmacyController::class, 'updateMedicine'])->name('inventory.update');
            Route::delete('/inventory/{medicine}', [Staff\PharmacyController::class, 'destroyMedicine'])->name('inventory.destroy');
            Route::post('/inventory/{medicine}/adjust', [Staff\PharmacyController::class, 'adjustStock'])->name('inventory.adjust');
            Route::post('/medicines/{medicine}/adjust', [Staff\PharmacyController::class, 'adjustStock'])->name('medicines.adjust');
        });

    // Laboratory Staff
    Route::middleware(['role:' . User::ROLE_LABORATORY . ',' . User::ROLE_ADMIN . ',' . User::ROLE_SUPER_ADMIN])
        ->prefix('laboratory')->name('laboratory.')->group(function () {
            Route::get('/', [Staff\LaboratoryController::class, 'index'])->name('index');
            Route::get('/dashboard', [Staff\LaboratoryController::class, 'index'])->name('dashboard');
            Route::get('/orders/{labOrder}', [Staff\LaboratoryController::class, 'show'])->name('show');
            Route::post('/orders/{labOrder}/collect-sample', [Staff\LaboratoryController::class, 'collectSample'])->name('collect-sample');
            Route::post('/orders/{labOrder}/submit-result', [Staff\LaboratoryController::class, 'submitResult'])->name('submit-result');
            Route::get('/orders/{labOrder}/download', [Staff\LaboratoryController::class, 'downloadAttachment'])->name('download');
            Route::delete('/orders/{labOrder}', [Staff\LaboratoryController::class, 'destroy'])->name('orders.destroy');
        });

    // Nurse Desk
    Route::middleware(['role:' . User::ROLE_NURSE . ',' . User::ROLE_ADMIN . ',' . User::ROLE_SUPER_ADMIN])
        ->prefix('nurse')->name('nurse.')->group(function () {
            Route::get('/', [Staff\NurseController::class, 'index'])->name('index');
            Route::get('/dashboard', [Staff\NurseController::class, 'index'])->name('dashboard');
            Route::post('/inpatient/admit', [Staff\NurseController::class, 'admit'])->name('admit');
            Route::get('/inpatient/admissions/{admission}', [Staff\NurseController::class, 'showAdmission'])->name('admissions.show');
            Route::post('/inpatient/admissions/{admission}/nursing-record', [Staff\NurseController::class, 'storeNursingRecord'])->name('admissions.nursing-record.store');
            Route::post('/inpatient/admissions/{admission}/medication', [Staff\NurseController::class, 'storeMedication'])->name('admissions.medication.store');
            Route::post('/inpatient/admissions/{admission}/transfer-bed', [Staff\NurseController::class, 'transferBed'])->name('admissions.transfer-bed');
            Route::post('/inpatient/admissions/{admission}/discharge', [Staff\NurseController::class, 'discharge'])->name('discharge');
            Route::post('/discharge/{admission}', [Staff\NurseController::class, 'discharge'])->name('discharge.alias');
            Route::delete('/inpatient/admissions/{admission}', [Staff\NurseController::class, 'destroy'])->name('admissions.destroy');

            // Nurse Surgery & PACU Recovery
            Route::get('/surgeries', [Staff\NurseController::class, 'surgeries'])->name('surgeries.index');
            Route::get('/surgeries/{surgery}', [Staff\NurseController::class, 'showSurgery'])->name('surgeries.show');
            Route::post('/surgeries/{surgery}/recovery', [Staff\NurseController::class, 'storeRecovery'])->name('surgeries.recovery.store');
        });

    // Radiology Staff Desk
    Route::middleware(['role:' . User::ROLE_RADIOLOGY . ',' . User::ROLE_ADMIN . ',' . User::ROLE_SUPER_ADMIN])
        ->prefix('radiology')->name('radiology.')->group(function () {
            Route::get('/', [Staff\RadiologyController::class, 'index'])->name('index');
            Route::get('/dashboard', [Staff\RadiologyController::class, 'index'])->name('dashboard');
            Route::post('/', [Staff\RadiologyController::class, 'store'])->name('store');
            Route::get('/orders/{radiologyOrder}', [Staff\RadiologyController::class, 'show'])->name('show');
            Route::post('/orders/{radiologyOrder}/schedule', [Staff\RadiologyController::class, 'schedule'])->name('schedule');
            Route::post('/orders/{radiologyOrder}/check-in', [Staff\RadiologyController::class, 'checkIn'])->name('check-in');
            Route::post('/orders/{radiologyOrder}/checkin', [Staff\RadiologyController::class, 'checkIn'])->name('checkin');
            Route::post('/orders/{radiologyOrder}/start-exam', [Staff\RadiologyController::class, 'startExam'])->name('start-exam');
            Route::post('/orders/{radiologyOrder}/submit-result', [Staff\RadiologyController::class, 'submitResult'])->name('submit-result');
            Route::post('/orders/{radiologyOrder}/verify', [Staff\RadiologyController::class, 'verify'])->name('verify');
            Route::post('/orders/{radiologyOrder}/amend', [Staff\RadiologyController::class, 'amend'])->name('amend');
            Route::post('/orders/{radiologyOrder}/cancel', [Staff\RadiologyController::class, 'cancel'])->name('cancel');
            Route::get('/orders/{radiologyOrder}/download', [Staff\RadiologyController::class, 'downloadAttachment'])->name('download');
            Route::delete('/orders/{radiologyOrder}', [Staff\RadiologyController::class, 'destroy'])->name('destroy');
        });

    // Cashier Staff Desk
    Route::middleware(['role:' . User::ROLE_CASHIER . ',' . User::ROLE_ADMIN . ',' . User::ROLE_SUPER_ADMIN])
        ->prefix('cashier')->name('cashier.')->group(function () {
            Route::get('/', [Staff\CashierController::class, 'index'])->name('index');
            Route::get('/dashboard', [Staff\CashierController::class, 'index'])->name('dashboard');
            Route::get('/invoices/{invoice}', [Staff\CashierController::class, 'show'])->name('show');
            Route::post('/invoices/{invoice}/payment', [Staff\CashierController::class, 'processPayment'])->name('payment');
            Route::get('/payments/{payment}/receipt', [Staff\CashierController::class, 'receipt'])->name('receipt');
            Route::post('/payments/{payment}/void', [Staff\CashierController::class, 'voidPayment'])->name('void');
            Route::post('/payments/{payment}/refund', [Staff\CashierController::class, 'refundPayment'])->name('refund');
        });
});

/*
|--------------------------------------------------------------------------
| Admin Portal Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:' . User::ROLE_ADMIN . ',' . User::ROLE_SUPER_ADMIN])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Clinics Master
    Route::resource('clinics', Admin\ClinicController::class);

    // Doctors Master
    Route::resource('doctors', Admin\DoctorController::class);

    // Schedules Master & Quota Requests & Mass Reschedule
    Route::post('/schedules/quota-requests/{quotaRequest}/approve', [Admin\ScheduleController::class, 'approveQuotaRequest'])->name('schedules.quota-requests.approve');
    Route::post('/schedules/quota-requests/{quotaRequest}/reject', [Admin\ScheduleController::class, 'rejectQuotaRequest'])->name('schedules.quota-requests.reject');
    Route::post('/schedules/{schedule}/mass-reschedule', [Admin\ScheduleController::class, 'massReschedule'])->name('schedules.mass-reschedule');
    Route::resource('schedules', Admin\ScheduleController::class);

    // Patients Master (Full CRUD)
    Route::resource('patients', Admin\PatientController::class);

    // Appointments Management
    Route::get('/appointments', [Admin\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [Admin\AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [Admin\AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [Admin\AppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/check-in', [Admin\AppointmentController::class, 'checkIn'])->name('appointments.check-in');
    Route::post('/appointments/{appointment}/checkin', [Admin\AppointmentController::class, 'checkIn'])->name('appointments.checkin');
    Route::post('/appointments/{appointment}/cancel', [Admin\AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::delete('/appointments/{appointment}', [Admin\AppointmentController::class, 'destroy'])->name('appointments.destroy');
    Route::get('/appointments/{appointment}/pdf', [Admin\AppointmentController::class, 'downloadPdf'])->name('appointments.pdf');

    // Loket Pendaftaran & Antrean (Admin Direct Access & CRUD)
    Route::get('/registration', [Staff\RegistrationController::class, 'index'])->name('registration.index');
    Route::post('/registration/walkin', [Staff\RegistrationController::class, 'storeWalkin'])->name('registration.walkin');
    Route::post('/registration/queues/{queue}/call', [Staff\RegistrationController::class, 'callQueue'])->name('registration.queues.call');
    Route::post('/registration/queues/{queue}/skip', [Staff\RegistrationController::class, 'skipQueue'])->name('registration.queues.skip');
    Route::put('/registration/queues/{queue}', [Staff\RegistrationController::class, 'updateQueue'])->name('registration.queues.update');
    Route::delete('/registration/queues/{queue}', [Staff\RegistrationController::class, 'destroyQueue'])->name('registration.queues.destroy');

    // Inpatient Bed & Room Management (Full CRUD)
    Route::get('/inpatient', [Admin\InpatientController::class, 'index'])->name('inpatient.index');
    Route::match(['POST', 'PUT'], '/inpatient/beds/{bed}/status', [Admin\InpatientController::class, 'updateBedStatus'])->name('inpatient.beds.status');
    Route::post('/inpatient/beds', [Admin\InpatientController::class, 'storeBed'])->name('inpatient.beds.store');
    Route::put('/inpatient/beds/{bed}', [Admin\InpatientController::class, 'updateBed'])->name('inpatient.beds.update');
    Route::delete('/inpatient/beds/{bed}', [Admin\InpatientController::class, 'destroyBed'])->name('inpatient.beds.destroy');
    Route::post('/inpatient/rooms', [Admin\InpatientController::class, 'storeRoom'])->name('inpatient.rooms.store');
    Route::put('/inpatient/rooms/{room}', [Admin\InpatientController::class, 'updateRoom'])->name('inpatient.rooms.update');
    Route::delete('/inpatient/rooms/{room}', [Admin\InpatientController::class, 'destroyRoom'])->name('inpatient.rooms.destroy');
    Route::post('/inpatient/wards', [Admin\InpatientController::class, 'storeWard'])->name('inpatient.wards.store');

    // Operating Rooms & Surgery Scheduling
    Route::resource('operating-rooms', Admin\OperatingRoomController::class);
    Route::get('/surgeries', [Admin\SurgeryScheduleController::class, 'index'])->name('surgeries.index');
    Route::get('/surgeries/{surgery}', [Admin\SurgeryScheduleController::class, 'show'])->name('surgeries.show');
    Route::post('/surgeries/{surgery}/schedule', [Admin\SurgeryScheduleController::class, 'schedule'])->name('surgeries.schedule');

    // Billing & Invoices
    Route::get('/billing', [Admin\BillingController::class, 'index'])->name('billing.index');
    Route::get('/billing/invoices/{invoice}', [Admin\BillingController::class, 'show'])->name('billing.show');
    Route::post('/billing/invoices/{invoice}/payment', [Admin\BillingController::class, 'recordPayment'])->name('billing.payments.store');
    Route::post('/billing/invoices/{invoice}/cancel', [Admin\BillingController::class, 'cancel'])->name('billing.invoices.cancel');
    Route::delete('/billing/invoices/{invoice}', [Admin\BillingController::class, 'destroy'])->name('billing.invoices.destroy');
    Route::get('/billing/invoices/{invoice}/pdf', [Admin\BillingController::class, 'downloadPdf'])->name('billing.pdf');

    // Reports & Exports
    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/appointments', [Admin\ReportController::class, 'exportAppointments'])->name('reports.export.appointments');

    // Users & Suspension Management (Full CRUD)
    Route::resource('users', Admin\UserController::class);
    Route::post('/users/{user}/toggle-suspension', [Admin\UserController::class, 'toggleSuspension'])->name('users.toggle-suspension');
    Route::match(['POST', 'PATCH'], '/users/{user}/suspend', [Admin\UserController::class, 'toggleSuspension'])->name('users.suspend');

    // Medicines Master (Pharmacy Inventory) & Ledger
    Route::get('/medicines/ledger', [Admin\MedicineController::class, 'ledger'])->name('medicines.ledger');
    Route::delete('/medicines/ledger/{movement}', [Admin\MedicineController::class, 'destroyMovement'])->name('medicines.ledger.destroy');
    Route::get('/medicines/{medicine}/card', [Admin\MedicineController::class, 'stockCard'])->name('medicines.card');
    Route::resource('medicines', Admin\MedicineController::class);
    Route::post('/medicines/{medicine}/adjust', [Admin\MedicineController::class, 'adjustStock'])->name('medicines.adjust');

    // Antrean Penyerahan Obat & Farmasi (Admin Direct Access & CRUD)
    Route::get('/pharmacy', [Staff\PharmacyController::class, 'index'])->name('pharmacy.index');
    Route::post('/pharmacy', [Staff\PharmacyController::class, 'store'])->name('pharmacy.store');
    Route::get('/pharmacy/prescriptions/{prescription}', [Staff\PharmacyController::class, 'show'])->name('pharmacy.show');
    Route::put('/pharmacy/prescriptions/{prescription}', [Staff\PharmacyController::class, 'update'])->name('pharmacy.update');
    Route::delete('/pharmacy/prescriptions/{prescription}', [Staff\PharmacyController::class, 'destroy'])->name('pharmacy.destroy');
    Route::post('/pharmacy/prescriptions/{prescription}/dispense', [Staff\PharmacyController::class, 'dispense'])->name('pharmacy.dispense');

    // Facilities Master (Fasilitas RS & Foto)
    Route::resource('facilities', Admin\HospitalFacilityController::class);

    // Services Master (Layanan & Tarif Medis)
    Route::resource('services', Admin\HospitalServiceController::class);

    // Articles Master (Artikel Kesehatan & Thumbnail)
    Route::resource('articles', Admin\ArticleController::class);

    // MCU Packages Master (Full CRUD)
    Route::resource('mcu-packages', Admin\McuPackageController::class);

    // Visitor Contact Messages & Inquiries
    Route::get('/contact-messages', [Admin\ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('/contact-messages/{contactMessage}', [Admin\ContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::post('/contact-messages/{contactMessage}/reply', [Admin\ContactMessageController::class, 'reply'])->name('contact-messages.reply');
    Route::delete('/contact-messages/{contactMessage}', [Admin\ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

    // Hospital Agendas & Events (Full CRUD)
    Route::resource('agendas', Admin\HospitalAgendaController::class);

    // Insurance Partners & BPJS (Full CRUD)
    Route::resource('partners', Admin\InsurancePartnerController::class);

    // Web Settings & Media Management
    Route::get('/web-settings', [Admin\WebSettingController::class, 'index'])->name('web-settings.index');
    Route::match(['post', 'put'], '/web-settings', [Admin\WebSettingController::class, 'update'])->name('web-settings.update');

    // Hero Slider Management (Full CRUD)
    Route::post('/hero-slides', [Admin\HeroSlideController::class, 'store'])->name('hero-slides.store');
    Route::put('/hero-slides/{heroSlide}', [Admin\HeroSlideController::class, 'update'])->name('hero-slides.update');
    Route::delete('/hero-slides/{heroSlide}', [Admin\HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');
    Route::post('/hero-slides/{heroSlide}/toggle', [Admin\HeroSlideController::class, 'toggle'])->name('hero-slides.toggle');

    // BPJS Kesehatan Bridging & V-Claim
    Route::get('/bpjs', [Admin\BpjsBridgingController::class, 'index'])->name('bpjs.index');
    Route::post('/bpjs/sep', [Admin\BpjsBridgingController::class, 'createSep'])->name('bpjs.sep');
    Route::post('/bpjs/sync-mobile-jkn', [Admin\BpjsBridgingController::class, 'syncMobileJkn'])->name('bpjs.sync');

    // Audit Trail & Web Activity Monitoring (Admin & Super Admin)
    Route::get('/audit', [SuperAdmin\AuditController::class, 'index'])->name('audit.index');
    Route::post('/audit/clear', [SuperAdmin\AuditController::class, 'clear'])->name('audit.clear');
    Route::get('/audit/export', [SuperAdmin\AuditController::class, 'export'])->name('audit.export');
});

/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:' . User::ROLE_SUPER_ADMIN])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Settings & Branding
    Route::get('/settings', [SuperAdmin\SettingController::class, 'index'])->name('settings');
    Route::match(['post', 'put'], '/settings', [SuperAdmin\SettingController::class, 'update'])->name('settings.update');

    // Audit Logs
    Route::get('/audit', [SuperAdmin\AuditController::class, 'index'])->name('audit.index');
    Route::get('/audit/view', [SuperAdmin\AuditController::class, 'index'])->name('audit');
    Route::post('/audit/clear', [SuperAdmin\AuditController::class, 'clear'])->name('audit.clear');
    Route::get('/audit/export', [SuperAdmin\AuditController::class, 'export'])->name('audit.export');

    // Database Backups
    Route::get('/backup', [SuperAdmin\BackupController::class, 'index'])->name('backup.index');
    Route::get('/backup/list', [SuperAdmin\BackupController::class, 'index'])->name('backup');
    Route::post('/backup', [SuperAdmin\BackupController::class, 'store'])->name('backup.store');
    Route::post('/backup/{backup}/verify', [SuperAdmin\BackupController::class, 'verify'])->name('backup.verify');
    Route::get('/backup/{backup}/download', [SuperAdmin\BackupController::class, 'download'])->name('backup.download');
    Route::delete('/backup/{backup}', [SuperAdmin\BackupController::class, 'destroy'])->name('backup.destroy');

    // System Health Diagnostics
    Route::get('/health', [SuperAdmin\HealthController::class, 'index'])->name('health.index');
    Route::get('/health/status', [SuperAdmin\HealthController::class, 'index'])->name('health');
});
