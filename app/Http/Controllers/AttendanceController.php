<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRequest;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AttendanceController extends Controller
{
    use AuthorizesRequests;

    public function index(): Response
    {
        $this->authorize('viewAny', Attendance::class);

        $user = request()->user();

        $query = Schedule::with(['class.major', 'subject', 'teacher.user'])
            ->whereDoesntHave('attendances', function ($q) {
                $q->where('date', now()->toDateString());
            })
            ->orderBy('day')
            ->orderBy('start_time');

        if ($user->isGuru() && $user->teacher) {
            $query->where('teacher_id', $user->teacher->id);
        }

        $schedules = $query->get();

        $filledSchedules = Schedule::with(['class.major', 'subject', 'teacher.user'])
            ->whereHas('attendances', function ($q) {
                $q->where('date', now()->toDateString());
            })
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        if ($user->isGuru() && $user->teacher) {
            $filledSchedules = $filledSchedules->where('teacher_id', $user->teacher->id);
        }

        return Inertia::render('Attendance/Index', [
            'schedules' => $schedules,
            'filledSchedules' => $filledSchedules,
            'today' => now()->toDateString(),
            'todayDay' => now()->isoFormat('dddd'),
        ]);
    }

    public function create(Schedule $schedule): Response
    {
        $this->authorize('inputAttendance', $schedule);

        if ($schedule->isWeekend()) {
            return Inertia::render('Attendance/Weekend');
        }

        $date = request()->query('date', now()->toDateString());

        if ($date > now()->toDateString()) {
            return redirect()->back()->with('error', 'Tidak bisa mengisi absensi untuk tanggal mendatang.');
        }

        $students = Student::with('user')
            ->where('class_id', $schedule->class_id)
            ->orderBy('user_id')
            ->get()
            ->map(function ($student) use ($schedule, $date) {
                $attendance = Attendance::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'schedule_id' => $schedule->id,
                        'date' => $date,
                    ],
                    [
                        'status' => 'tanpa_keterangan',
                        'marked_by_teacher_id' => auth()->user()?->teacher?->id,
                    ]
                );

                return [
                    'id' => $student->id,
                    'name' => $student->user->name,
                    'nis' => $student->nis,
                    'status' => $attendance->status,
                    'note' => $attendance->note,
                    'attendance_id' => $attendance->id,
                ];
            });

        return Inertia::render('Attendance/Create', [
            'schedule' => $schedule->load('class.major', 'subject', 'teacher.user'),
            'students' => $students,
            'date' => $date,
            'statuses' => Attendance::getStatuses(),
        ]);
    }

    public function store(AttendanceRequest $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validated();
        $date = $validated['date'];
        $teacherId = auth()->user()?->teacher?->id;

        foreach ($validated['attendances'] as $attendanceData) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $attendanceData['student_id'],
                    'schedule_id' => $request->route('schedule')?->id ?? $request->input('schedule_id'),
                    'date' => $date,
                ],
                [
                    'status' => $attendanceData['status'],
                    'note' => $attendanceData['note'] ?? null,
                    'marked_by_teacher_id' => $teacherId,
                ]
            );
        }

        return redirect()->route('attendance.index')->with('success', 'Absensi berhasil disimpan.');
    }

    public function edit(Schedule $schedule): Response
    {
        $this->authorize('inputAttendance', $schedule);

        if ($schedule->isWeekend()) {
            return Inertia::render('Attendance/Weekend');
        }

        $date = request()->query('date', now()->toDateString());

        if ($date > now()->toDateString()) {
            return redirect()->back()->with('error', 'Tidak bisa mengedit absensi untuk tanggal mendatang.');
        }

        $students = Student::with('user')
            ->where('class_id', $schedule->class_id)
            ->orderBy('user_id')
            ->get()
            ->map(function ($student) use ($schedule, $date) {
                $attendance = Attendance::where('student_id', $student->id)
                    ->where('schedule_id', $schedule->id)
                    ->where('date', $date)
                    ->first();

                return [
                    'id' => $student->id,
                    'name' => $student->user->name,
                    'nis' => $student->nis,
                    'status' => $attendance?->status ?? 'tanpa_keterangan',
                    'note' => $attendance?->note,
                    'attendance_id' => $attendance?->id,
                    'is_new' => ! $attendance,
                ];
            });

        return Inertia::render('Attendance/Edit', [
            'schedule' => $schedule->load('class.major', 'subject', 'teacher.user'),
            'students' => $students,
            'date' => $date,
            'statuses' => Attendance::getStatuses(),
        ]);
    }

    public function recap(): Response
    {
        $this->authorize('viewAny', Attendance::class);

        $user = request()->user();

        $query = Student::with(['user', 'class.major'])
            ->withCount(['attendances' => function ($q) {
                $q->whereIn('status', ['masuk', 'izin', 'sakit', 'dispen']);
            }]);

        if ($user->isGuru() && $user->teacher) {
            if ($user->teacher->is_homeroom) {
                $query->whereHas('class', fn ($q) => $q->where('homeroom_teacher_id', $user->teacher->id));
            } elseif ($user->teacher->is_head_of_major && $user->teacher->major_id) {
                $query->whereHas('class', fn ($q) => $q->where('major_id', $user->teacher->major_id));
            }
        } elseif ($user->isSiswa() && $user->student) {
            $query->where('id', $user->student->id);
        }

        $students = $query->get();

        $startDate = request()->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = request()->query('end_date', now()->toDateString());

        $schedules = Schedule::with(['class.major', 'subject', 'teacher.user'])
            ->where('day', '!=', 'sabtu')
            ->where('day', '!=', 'minggu')
            ->get();

        if ($user->isGuru() && $user->teacher) {
            $schedules = $schedules->where('teacher_id', $user->teacher->id);
        } elseif ($user->isSiswa() && $user->student) {
            $schedules = $schedules->where('class_id', $user->student->class_id);
        }

        $attendances = Attendance::with('schedule')
            ->whereBetween('date', [$startDate, $endDate])
            ->whereIn('student_id', $students->pluck('id'))
            ->get();

        $recapData = $students->map(function ($student) use ($attendances, $schedules) {
            $studentAttendances = $attendances->where('student_id', $student->id);

            $totalSessions = $schedules->filter(fn ($s) => $s->class_id === $student->class_id)->count();
            $hadir = $studentAttendances->where('status', 'masuk')->count();
            $izin = $studentAttendances->where('status', 'izin')->count();
            $sakit = $studentAttendances->where('status', 'sakit')->count();
            $dispen = $studentAttendances->where('status', 'dispen')->count();
            $tanpaKeterangan = $studentAttendances->where('status', 'tanpa_keterangan')->count();
            $totalHadir = $hadir + $izin + $sakit + $dispen;
            $percentage = $totalSessions > 0 ? round(($totalHadir / $totalSessions) * 100, 1) : 0;

            return [
                'student' => [
                    'id' => $student->id,
                    'name' => $student->user->name,
                    'nis' => $student->nis,
                    'class' => $student->class->name ?? '-',
                    'major' => $student->class->major->name ?? '-',
                ],
                'total_sessions' => $totalSessions,
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'dispen' => $dispen,
                'tanpa_keterangan' => $tanpaKeterangan,
                'total_hadir' => $totalHadir,
                'percentage' => $percentage,
            ];
        });

        return Inertia::render('Attendance/Recap', [
            'recap' => $recapData,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'schedules' => $schedules,
        ]);
    }

    public function studentHistory(): Response
    {
        $user = request()->user();

        if (! $user->isSiswa() || ! $user->student) {
            abort(403);
        }

        $startDate = request()->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = request()->query('end_date', now()->toDateString());

        $attendances = Attendance::with(['schedule.subject', 'schedule.class.major'])
            ->where('student_id', $user->student->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->orderBy('schedule_id')
            ->get();

        $grouped = $attendances->groupBy('date');

        $summary = [
            'masuk' => $attendances->where('status', 'masuk')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'dispen' => $attendances->where('status', 'dispen')->count(),
            'tanpa_keterangan' => $attendances->where('status', 'tanpa_keterangan')->count(),
        ];
        $total = array_sum($summary);
        $percentage = $total > 0 ? round((($summary['masuk'] + $summary['izin'] + $summary['sakit'] + $summary['dispen']) / $total) * 100, 1) : 0;

        return Inertia::render('Attendance/History', [
            'attendances' => $grouped,
            'summary' => $summary,
            'percentage' => $percentage,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
    }
}
