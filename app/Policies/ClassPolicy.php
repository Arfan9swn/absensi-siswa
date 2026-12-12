<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ClassModel;
use App\Models\User;

class ClassPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isGuru();
    }

    public function view(User $user, ClassModel $class): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isGuru() && $user->teacher) {
            return $user->teacher->homeroomClasses()->where('classes.id', $class->id)->exists()
                || $user->teacher->major_id === $class->major_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, ClassModel $class): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, ClassModel $class): bool
    {
        return $user->isAdmin();
    }
}
