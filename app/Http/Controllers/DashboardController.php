<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $user = request()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isGuru()) {
            return $this->guruDashboard();
        } elseif ($user->isSiswa()) {
            return $this->siswaDashboard();
        }

        return Inertia::render('Dashboard');
    }

    private function adminDashboard(): Response
    {
        $user = request()->user();

        $stats = [
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_classes' => ClassModel::count(),
            'total_majors' => Major::count(),
        ];

        $recentSchedules = Schedule::with(['class.major', 'subject', 'teacher.user'])
            ->whereDoesntHave('attendances', fn ($q) => $q->where('date', now()->toDateString()))
            ->orderBy('day')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        return Inertia::render('Dashboard/Index', [
            'stats' => array_merge($stats, [
                'total_schedules' => Schedule::count(),
                'today_attendance' => [
                    'filled' => 0,
                    'pending' => 0,
                ],
                'my_classes' => 0,
                'my_schedules_today' => 0,
                'my_attendance_this_month' => [
                    'total' => 0,
                    'hadir' => 0,
                    'percentage' => 0,
                ],
            ]),
            'user' => [
                'name' => $user->name,
                'role' => $user->role,
            ],
            'recent_schedules' => $recentSchedules,
        ]);
    }

    private function guruDashboard(): Response
    {
        $user = request()->user();

        if (! $user->teacher) {
            return Inertia::render('Dashboard/Guru', [
                'schedules' => [],
                'today' => now()->toDateString(),
                'todayDay' => now()->isoFormat('dddd'),
            ]);
        }

        $today = now()->toDateString();
        $todayDay = now()->isoFormat('dddd');

        $schedules = Schedule::with(['class.major', 'subject', 'teacher.user'])
            ->where('teacher_id', $user->teacher->id)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get()
            ->map(function ($schedule) use ($today) {
                $isWeekend = $schedule->isWeekend();
                $attendanceCount = $schedule->attendances()->where('date', $today)->count();
                $studentCount = $schedule->class->students()->count();
                $isFilled = $attendanceCount >= $studentCount && $studentCount > 0;

                return [
                    'id' => $schedule->id,
                    'class' => $schedule->class->name,
                    'subject' => $schedule->subject->name,
                    'day' => $schedule->getDayLabel(),
                    'start_time' => $schedule->start_time->format('H:i'),
                    'end_time' => $schedule->end_time->format('H:i'),
                    'is_weekend' => $isWeekend,
                    'is_filled' => $isFilled,
                    'attendance_count' => $attendanceCount,
                    'student_count' => $studentCount,
                ];
            });

        return Inertia::render('Dashboard/Guru', [
            'schedules' => $schedules,
            'today' => $today,
            'todayDay' => $todayDay,
        ]);
    }

    private function siswaDashboard(): Response
    {
        $user = request()->user();

        $student = null;
        $summary = [];
        $percentage = 0;

        if ($user->student) {
            $startOfMonth = now()->startOfMonth()->toDateString();
            $endOfMonth = now()->toDateString();

            $attendances = Attendance::where('student_id', $user->student->id)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->get();

            $summary = [
                'masuk' => $attendances->where('status', 'masuk')->count(),
                'izin' => $attendances->where('status', 'izin')->count(),
                'sakit' => $attendances->where('status', 'sakit')->count(),
                'dispen' => $attendances->where('status', 'dispen')->count(),
                'tanpa_keterangan' => $attendances->where('status', 'tanpa_keterangan')->count(),
            ];

            $total = array_sum($summary);
            $percentage = $total > 0
                ? round((($summary['masuk'] + $summary['izin'] + $summary['sakit'] + $summary['dispen']) / $total) * 100, 1)
                : 0;

            $student = [
                'name' => $user->student->user->name,
                'nis' => $user->student->nis,
                'class' => $user->student->class->name ?? '-',
                'major' => $user->student->class->major->name ?? '-',
            ];
        }

        return Inertia::render('Dashboard/Siswa', [
            'summary' => $summary,
            'percentage' => $percentage,
            'student' => $student,
        ]);
    }
}
