<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AmendMedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isDoctor();
    }

    public function rules(): array
    {
        return [
            'amendment_reason' => ['required', 'string', 'min:5', 'max:500'],
            'chief_complaint' => ['required', 'string', 'min:3'],
            'vital_signs' => ['nullable', 'array'],
            'physical_examination' => ['nullable', 'string'],
            'diagnosis' => ['required', 'string', 'min:3'],
            'treatment' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'follow_up_date' => ['nullable', 'date'],
        ];
    }
}
