<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        $scheduleId = $this->route('schedule')?->id ?? $this->input('schedule_id');
        $schedule = Schedule::find($scheduleId);

        if (! $schedule) {
            return false;
        }

        return $this->user()?->can('inputAttendance', $schedule) ?? false;
    }

    public function rules(): array
    {
        return [
            'attendances' => ['required', 'array'],
            'attendances.*.student_id' => ['required', 'integer', 'exists:students,id'],
            'attendances.*.status' => ['required', 'string', Rule::in(array_keys(Attendance::getStatuses()))],
            'attendances.*.note' => ['nullable', 'string', 'max:500'],
            'date' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'attendances.required' => 'Data absensi wajib diisi.',
            'attendances.*.student_id.required' => 'ID siswa wajib diisi.',
            'attendances.*.student_id.exists' => 'Siswa tidak valid.',
            'attendances.*.status.required' => 'Status kehadiran wajib dipilih.',
            'attendances.*.status.in' => 'Status kehadiran tidak valid.',
            'attendances.*.note.max' => 'Catatan maksimal 500 karakter.',
            'date.required' => 'Tanggal wajib diisi.',
            'date.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
        ];
    }
}
