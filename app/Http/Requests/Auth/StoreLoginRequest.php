<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'remember' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'identifier.required' => 'NIS/NIP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'identifier.max' => 'NIS/NIP terlalu panjang.',
            'password.min' => 'Password minimal 8 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'identifier' => 'NIS/NIP',
            'password' => 'password',
        ];
    }
}