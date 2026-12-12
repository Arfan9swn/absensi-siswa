<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MajorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $code
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, ClassModel> $classes
 * @property-read Collection<int, Teacher> $teachers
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
