<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Policies\AttendancePolicy;
use App\Policies\ClassPolicy;
use App\Policies\MajorPolicy;
use App\Policies\SchedulePolicy;
use App\Policies\StudentPolicy;
use App\Policies\SubjectPolicy;
use App\Policies\TeacherPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Major::class => MajorPolicy::class,
        ClassModel::class => ClassPolicy::class,
        Teacher::class => TeacherPolicy::class,
        Student::class => StudentPolicy::class,
        Subject::class => SubjectPolicy::class,
        Schedule::class => SchedulePolicy::class,
        Attendance::class => AttendancePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
