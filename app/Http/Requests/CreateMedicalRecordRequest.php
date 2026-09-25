<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateMedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isDoctor();
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'appointment_id' => ['nullable', 'exists:appointments,id'],
            'visit_date' => ['required', 'date'],
            'chief_complaint' => ['required', 'string', 'min:3'],
            'vital_signs' => ['nullable', 'array'],
            'physical_examination' => ['nullable', 'string'],
            'diagnosis' => ['required', 'string', 'min:3'],
            'treatment' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'follow_up_date' => ['nullable', 'date', 'after:visit_date'],
        ];
    }
}
