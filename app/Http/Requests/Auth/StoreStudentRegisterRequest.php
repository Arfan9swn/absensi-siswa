<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'nis' => [
                'required',
                'string',
                'max:20',
                Rule::unique('students', 'nis'),
                Rule::unique('users', 'identifier'),
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^(\\+62|62|0)8[1-9][0-9]{6,11}$/',
                Rule::unique('users', 'phone'),
            ],
            'class_id' => ['required', 'integer', Rule::exists('classes', 'id')],
            'password' => ['required', 'string', 'min:8'],
            'confirm_password' => ['required', 'string', 'same:password'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah digunakan.',
            'nis.max' => 'NIS terlalu panjang.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon Indonesia tidak valid.',
            'phone.unique' => 'Nomor telepon sudah digunakan.',
            'class_id.required' => 'Kelas wajib dipilih.',
            'class_id.exists' => 'Kelas tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'confirm_password.required' => 'Konfirmasi password wajib diisi.',
            'confirm_password.same' => 'Konfirmasi password tidak cocok.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama lengkap',
            'nis' => 'NIS',
            'phone' => 'Nomor telepon',
            'class_id' => 'Kelas',
            'password' => 'Password',
            'confirm_password' => 'Konfirmasi password',
        ];
    }
}
