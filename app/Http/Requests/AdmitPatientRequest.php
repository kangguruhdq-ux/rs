<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdmitPatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isDoctor() || $this->user()?->isNurse() || $this->user()?->isRegistration();
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'bed_id' => ['required', 'exists:beds,id'],
            'diagnosis_initial' => ['required', 'string', 'min:5', 'max:1000'],
            'admission_date' => ['nullable', 'date'],
        ];
    }
}
