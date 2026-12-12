<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\User;

class AttendancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isGuru() || $user->isSiswa();
    }

    public function view(User $user, Attendance $attendance): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isGuru() && $user->teacher) {
            return $user->teacher->id === $attendance->schedule->teacher_id;
        }

        if ($user->isSiswa() && $user->student) {
            return $user->student->id === $attendance->student_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isGuru();
    }

    public function update(User $user, Attendance $attendance): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isGuru() && $user->teacher) {
            return $user->teacher->id === $attendance->schedule->teacher_id
                && ! $attendance->schedule->isWeekend()
                && $attendance->date <= now()->toDateString();
        }

        return false;
    }

    public function delete(User $user, Attendance $attendance): bool
    {
        return $user->isAdmin();
    }

    public function inputAttendance(User $user, Schedule $schedule): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isGuru() && $user->teacher) {
            return $user->teacher->id === $schedule->teacher_id
                && ! $schedule->isWeekend()
                && now()->toDateString() >= $schedule->class->created_at?->toDateString();
        }

        return false;
    }
}
