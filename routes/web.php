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
Route::get('/ketersediaan-kamar', [PublicController::class, 'bedAvailability'])->name('public.bed-availability');
Route::get('/schedules', [PublicController::class, 'schedules'])->name('public.schedules');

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

    // Invoices & Billing
    Route::get('/invoices', [Patient\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [Patient\InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/pdf', [Patient\InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
    Route::get('/invoices/{invoice}/pay/simulator', [Patient\InvoiceController::class, 'paySimulator'])->name('invoices.pay.simulator');
    Route::post('/invoices/{invoice}/pay/simulator', [Patient\InvoiceController::class, 'processSimulatorPayment'])->name('invoices.pay.simulator.process');

    // Profile
    Route::get('/profile', [Patient\ProfileController::class, 'edit'])->name('profile');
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
        });

    // Pharmacy Staff
    Route::middleware(['role:' . User::ROLE_PHARMACY . ',' . User::ROLE_ADMIN . ',' . User::ROLE_SUPER_ADMIN])
        ->prefix('pharmacy')->name('pharmacy.')->group(function () {
            Route::get('/', [Staff\PharmacyController::class, 'index'])->name('index');
            Route::get('/dashboard', [Staff\PharmacyController::class, 'index'])->name('dashboard');
            Route::get('/prescriptions/{prescription}', [Staff\PharmacyController::class, 'show'])->name('show');
            Route::post('/prescriptions/{prescription}/dispense', [Staff\PharmacyController::class, 'dispense'])->name('dispense');
            Route::delete('/prescriptions/{prescription}', [Staff\PharmacyController::class, 'destroy'])->name('prescriptions.destroy');
            Route::get('/inventory', [Staff\PharmacyController::class, 'inventory'])->name('inventory');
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
            Route::delete('/orders/{labOrder}', [Staff\LaboratoryController::class, 'destroy'])->name('orders.destroy');
        });

    // Nurse Desk
    Route::middleware(['role:' . User::ROLE_NURSE . ',' . User::ROLE_ADMIN . ',' . User::ROLE_SUPER_ADMIN])
        ->prefix('nurse')->name('nurse.')->group(function () {
            Route::get('/', [Staff\NurseController::class, 'index'])->name('index');
            Route::get('/dashboard', [Staff\NurseController::class, 'index'])->name('dashboard');
            Route::post('/inpatient/admit', [Staff\NurseController::class, 'admit'])->name('admit');
            Route::post('/inpatient/admissions/{admission}/discharge', [Staff\NurseController::class, 'discharge'])->name('discharge');
            Route::post('/discharge/{admission}', [Staff\NurseController::class, 'discharge'])->name('discharge.alias');
            Route::delete('/inpatient/admissions/{admission}', [Staff\NurseController::class, 'destroy'])->name('admissions.destroy');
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

    // Schedules Master
    Route::resource('schedules', Admin\ScheduleController::class);

    // Patients Master (Full CRUD)
    Route::resource('patients', Admin\PatientController::class);

    // Appointments Management
    Route::get('/appointments', [Admin\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [Admin\AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [Admin\AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [Admin\AppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/check-in', [Admin\AppointmentController::class, 'checkIn'])->name('appointments.checkin');
    Route::post('/appointments/{appointment}/cancel', [Admin\AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::delete('/appointments/{appointment}', [Admin\AppointmentController::class, 'destroy'])->name('appointments.destroy');
    Route::get('/appointments/{appointment}/pdf', [Admin\AppointmentController::class, 'downloadPdf'])->name('appointments.pdf');

    // Inpatient Bed Management
    Route::get('/inpatient', [Admin\InpatientController::class, 'index'])->name('inpatient.index');
    Route::match(['POST', 'PUT'], '/inpatient/beds/{bed}/status', [Admin\InpatientController::class, 'updateBedStatus'])->name('inpatient.beds.status');
    Route::post('/inpatient/beds', [Admin\InpatientController::class, 'storeBed'])->name('inpatient.beds.store');
    Route::delete('/inpatient/beds/{bed}', [Admin\InpatientController::class, 'destroyBed'])->name('inpatient.beds.destroy');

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

    // Medicines Master (Pharmacy Inventory)
    Route::resource('medicines', Admin\MedicineController::class);
    Route::post('/medicines/{medicine}/adjust', [Admin\MedicineController::class, 'adjustStock'])->name('medicines.adjust');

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

    // Web Settings & Media Management
    Route::get('/web-settings', [Admin\WebSettingController::class, 'index'])->name('web-settings.index');
    Route::post('/web-settings', [Admin\WebSettingController::class, 'update'])->name('web-settings.update');
});

/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:' . User::ROLE_SUPER_ADMIN])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Settings & Branding
    Route::get('/settings', [SuperAdmin\SettingController::class, 'index'])->name('settings');
    Route::post('/settings', [SuperAdmin\SettingController::class, 'update'])->name('settings.update');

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
