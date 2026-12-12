<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ClassFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property int $major_id
 * @property int|null $homeroom_teacher_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Major $major
 * @property-read Teacher|null $homeroomTeacher
 * @property-read Collection<int, Student> $students
 * @property-read Collection<int, Schedule> $schedules
 */
#[Fillable(['name', 'major_id', 'homeroom_teacher_id'])]
class ClassModel extends Model
{
    /** @use HasFactory<ClassFactory> */
    use HasFactory;

    protected $table = 'classes';

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class, 'major_id');
    }

    public function homeroomTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'homeroom_teacher_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }
}
