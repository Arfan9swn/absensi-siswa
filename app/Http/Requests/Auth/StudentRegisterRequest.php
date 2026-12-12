<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class StudentRegisterRequest extends FormRequest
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
                'unique:students,nis',
                'exists:users,identifier',
            ],
            'class_id' => ['required', 'exists:classes,id'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?\":{}|<>]).{8,}/',
            ],
            'confirm_password' => [
                'required',
                'string',
                'same:password',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'nis.required' => 'NIS wajib diisi.',
            'nis.string' => 'NIS harus berupa teks.',
            'nis.unique' => 'NIS sudah terdaftar atau tidak ditemukan.',
            'nis.exists' => 'NIS harus sudah terdaftar di sistem.',
            'class_id.required' => 'ID kelas wajib diisi.',
            'class_id.exists' => 'Kelas tidak ditemukan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
            'confirm_password.required' => 'Konfirmasi password wajib diisi.',
            'confirm_password.same' => 'Konfirmasi password tidak cocok.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'nis' => 'NIS',
            'class_id' => 'kelas',
            'password' => 'password',
            'confirm_password' => 'konfirmasi password',
        ];
    }
}