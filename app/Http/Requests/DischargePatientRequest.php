<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DischargePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isDoctor() || $this->user()?->isNurse();
    }

    public function rules(): array
    {
        return [
            'discharge_date' => ['nullable', 'date'],
            'diagnosis_discharge' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }
}
