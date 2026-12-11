<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AttendanceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $student_id
 * @property int $schedule_id
 * @property \Illuminate\Support\Carbon $date
 * @property string $status
 * @property int|null $marked_by_teacher_id
 * @property string|null $note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Student $student
 * @property-read \App\Models\Schedule $schedule
 * @property-read \App\Models\Teacher|null $markedByTeacher
 */
#[Fillable(['student_id', 'schedule_id', 'date', 'status', 'marked_by_teacher_id', 'note'])]
class Attendance extends Model
{
    /** @use HasFactory<AttendanceFactory> */
    use HasFactory;

    protected $table = 'attendances';

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function markedByTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'marked_by_teacher_id');
    }

    public static function getStatuses(): array
    {
        return [
            'tanpa_keterangan' => 'Tanpa Keterangan',
            'masuk' => 'Masuk',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'dispen' => 'Dispen',
        ];
    }

    public function getStatusLabel(): string
    {
        return self::getStatuses()[$this->status] ?? $this->status;
    }

    public function getStatusColor(): string
    {
        return match ($this->status) {
            'masuk' => 'green',
            'izin' => 'blue',
            'sakit' => 'red',
            'dispen' => 'purple',
            default => 'gray',
        };
    }
}