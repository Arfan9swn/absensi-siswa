<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Major;
use App\Models\Teacher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $classId = $this->route('class')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'major_id' => ['required', 'integer', Rule::exists('majors', 'id')],
            'homeroom_teacher_id' => ['nullable', 'integer', Rule::exists('teachers', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kelas wajib diisi.',
            'major_id.required' => 'Jurusan wajib dipilih.',
            'major_id.exists' => 'Jurusan tidak valid.',
            'homeroom_teacher_id.exists' => 'Guru wali kelas tidak valid.',
        ];
    }
}