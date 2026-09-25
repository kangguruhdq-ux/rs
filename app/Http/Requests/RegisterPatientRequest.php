<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'nik' => ['required', 'string', 'size:16', 'regex:/^[0-9]{16}$/', 'unique:patients,nik'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:L,P'],
            'blood_type' => ['required', 'in:A,B,AB,O,UNKNOWN'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:25'],
            'whatsapp' => ['nullable', 'string', 'max:25'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:25'],
            'emergency_contact_relation' => ['nullable', 'string', 'max:50'],
            'allergy_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nik.size' => 'NIK harus berjumlah tepat 16 digit angka.',
            'nik.regex' => 'NIK hanya boleh berisi angka.',
            'nik.unique' => 'NIK ini telah terdaftar di sistem rumah sakit.',
            'email.unique' => 'Alamat email ini sudah terdaftar.',
            'username.unique' => 'Username ini telah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'date_of_birth.before' => 'Tanggal lahir harus sebelum hari ini.',
        ];
    }
}
