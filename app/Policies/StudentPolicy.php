<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isGuru();
    }

    public function view(User $user, Student $student): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isGuru() && $user->teacher) {
            return $user->teacher->homeroomClasses()->where('classes.id', $student->class_id)->exists()
                || ($user->teacher->major_id && $user->teacher->major_id === $student->class->major_id && $user->teacher->is_head_of_major);
        }

        if ($user->isSiswa() && $user->student) {
            return $user->student->id === $student->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isGuru();
    }

    public function update(User $user, Student $student): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isGuru() && $user->teacher) {
            return $user->teacher->homeroomClasses()->where('classes.id', $student->class_id)->exists()
                || ($user->teacher->major_id && $user->teacher->major_id === $student->class->major_id && $user->teacher->is_head_of_major);
        }

        return false;
    }

    public function delete(User $user, Student $student): bool
    {
        return $user->isAdmin();
    }
}
