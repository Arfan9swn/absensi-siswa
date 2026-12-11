<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Major;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $teacherId = $this->route('teacher')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/',
                Rule::unique('users', 'phone')->ignore($teacherId ? User::find($this->route('teacher')?->user_id)?->id : null),
            ],
            'major_id' => ['nullable', 'integer', Rule::exists('majors', 'id')],
            'is_homeroom' => ['boolean'],
            'is_head_of_major' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama guru wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon Indonesia tidak valid.',
            'phone.unique' => 'Nomor telepon sudah digunakan.',
            'major_id.exists' => 'Jurusan tidak valid.',
        ];
    }
}