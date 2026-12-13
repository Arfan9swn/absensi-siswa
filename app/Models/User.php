<?php

declare(strict_types=1);

namespace App\Models;

use CastsStringAttribute;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string $role
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Teacher|null $teacher
 * @property-read Student|null $student
 */
#[Fillable(['name', 'identifier', 'identifier_type', 'phone', 'password', 'role', 'must_change_password'])]
#[Hidden(['password'])]


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'must_change_password' => 'boolean',
        ];
    }

    public function identifier(): CastsStringAttribute
    {
        return new CastsStringAttribute(function () {
            return $this->getAttribute('identifier');
        });
    }

    public function isUsingNis(): bool
    {
        return $this->identifier_type === 'nis';
    }

    public function isUsingNip(): bool
    {
        return $this->identifier_type === 'nip';
    }

    public function getIdentifierLabelAttribute(): string
    {
        return $this->isUsingNis() ? 'NIS' : 'NIP';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Admin',
            'guru' => 'Guru',
            'siswa' => 'Siswa',
        };
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    public function hasAnyRole(...$roles): bool
    {
        return in_array($this->role, $roles);
    }

    public function isBlocked(): bool
    {
        return $this->must_change_password === true;
    }
}
