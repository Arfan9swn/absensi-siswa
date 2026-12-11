<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MajorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $code
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ClassModel> $classes
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Teacher> $teachers
 */
#[Fillable(['code', 'name'])]
class Major extends Model
{
    /** @use HasFactory<MajorFactory> */
    use HasFactory;

    protected $table = 'majors';

    public function classes(): HasMany
    {
        return $this->hasMany(ClassModel::class, 'major_id');
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class, 'major_id');
    }
}