<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'website_hp' => ['nullable', 'size:0'], // Anti-spam honeypot: bots fill this hidden field, humans don't
        ];
    }

    public function messages(): array
    {
        return [
            'website_hp.size' => 'Permintaan Anda terdeteksi sebagai spam.',
            'message.min' => 'Pesan minimal berisi 10 karakter.',
        ];
    }
}
