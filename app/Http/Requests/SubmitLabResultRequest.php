<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitLabResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isLaboratory();
    }

    public function rules(): array
    {
        return [
            'conclusion' => ['nullable', 'string', 'max:1000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // 5MB max, validated MIME
            'items' => ['required', 'array', 'min:1'],
            'items.*.parameter' => ['required', 'string', 'max:100'],
            'items.*.result_value' => ['required', 'string', 'max:100'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.reference_range' => ['nullable', 'string', 'max:100'],
            'items.*.abnormal_flag' => ['required', 'in:NORMAL,HIGH,LOW,CRITICAL'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
