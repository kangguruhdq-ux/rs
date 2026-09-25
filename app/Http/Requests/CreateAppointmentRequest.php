<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'clinic_id' => ['required', 'exists:clinics,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'doctor_schedule_id' => ['nullable', 'exists:doctor_schedules,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'regex:/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/'],
            'complaint' => ['required', 'string', 'min:5', 'max:1000'],
            'patient_id' => ['nullable', 'exists:patients,id'], // If staff booking for patient
        ];
    }

    public function messages(): array
    {
        return [
            'appointment_date.after_or_equal' => 'Tanggal janji temu tidak boleh di masa lalu.',
            'complaint.min' => 'Mohon jelaskan keluhan medis Anda minimal 5 karakter.',
        ];
    }
}
