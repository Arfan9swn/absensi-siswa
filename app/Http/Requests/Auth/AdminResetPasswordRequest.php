<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class AdminResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'temporary_password' => [
                'required',
                'string',
                'min:8',
                'regex:/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'ID pengguna wajib diisi.',
            'user_id.exists' => 'Pengguna tidak ditemukan.',
            'temporary_password.required' => 'Password sementara wajib diisi.',
            'temporary_password.min' => 'Password minimal 8 karakter.',
            'temporary_password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'ID pengguna',
            'temporary_password' => 'password sementara',
        ];
    }
}