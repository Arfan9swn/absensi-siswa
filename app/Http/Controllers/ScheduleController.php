<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleRequest;
use App\Models\ClassModel;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ScheduleController extends Controller
{
    use AuthorizesRequests;
    public function index(): Response
    {
        $this->authorize('viewAny', Schedule::class);

        $user = request()->user();

        $query = Schedule::with(['class.major', 'subject', 'teacher.user'])
            ->orderBy('day')
            ->orderBy('start_time');

        if ($user->isGuru() && $user->teacher) {
            $query->where('teacher_id', $user->teacher->id);
        } elseif ($user->isSiswa() && $user->student) {
            $query->where('class_id', $user->student->class_id);
        }

        $schedules = $query->paginate(15);

        $classes = ClassModel::with('major')->orderBy('name')->get(['id', 'name', 'major_id']);
        $subjects = Subject::orderBy('name')->get(['id', 'code', 'name']);
        $teachers = Teacher::with('user')->orderBy('user_id')->get(['id', 'user_id'])
            ->map(fn ($t) => ['id' => $t->id, 'name' => $t->user->name]);

        return Inertia::render('Schedules/Index', [
            'schedules' => $schedules,
            'classes' => $classes,
            'subjects' => $subjects,
            'teachers' => $teachers,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Schedule::class);

        $classes = ClassModel::with('major')->orderBy('name')->get(['id', 'name', 'major_id']);
        $subjects = Subject::orderBy('name')->get(['id', 'code', 'name']);
        $teachers = Teacher::with('user')->orderBy('user_id')->get(['id', 'user_id'])
            ->map(fn ($t) => ['id' => $t->id, 'name' => $t->user->name]);

        return Inertia::render('Schedules/Create', [
            'classes' => $classes,
            'subjects' => $subjects,
            'teachers' => $teachers,
            'days' => [
                ['value' => 'senin', 'label' => 'Senin'],
                ['value' => 'selasa', 'label' => 'Selasa'],
                ['value' => 'rabu', 'label' => 'Rabu'],
                ['value' => 'kamis', 'label' => 'Kamis'],
                ['value' => 'jumat', 'label' => 'Jumat'],
                ['value' => 'sabtu', 'label' => 'Sabtu'],
            ],
        ]);
    }

    public function store(ScheduleRequest $request): RedirectResponse
    {
        $this->authorize('create', Schedule::class);

        Schedule::create($request->validated());

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule): Response
    {
        $this->authorize('update', $schedule);

        $classes = ClassModel::with('major')->orderBy('name')->get(['id', 'name', 'major_id']);
        $subjects = Subject::orderBy('name')->get(['id', 'code', 'name']);
        $teachers = Teacher::with('user')->orderBy('user_id')->get(['id', 'user_id'])
            ->map(fn ($t) => ['id' => $t->id, 'name' => $t->user->name]);

        return Inertia::render('Schedules/Edit', [
            'schedule' => $schedule->load('class.major', 'subject', 'teacher.user'),
            'classes' => $classes,
            'subjects' => $subjects,
            'teachers' => $teachers,
            'days' => [
                ['value' => 'senin', 'label' => 'Senin'],
                ['value' => 'selasa', 'label' => 'Selasa'],
                ['value' => 'rabu', 'label' => 'Rabu'],
                ['value' => 'kamis', 'label' => 'Kamis'],
                ['value' => 'jumat', 'label' => 'Jumat'],
                ['value' => 'sabtu', 'label' => 'Sabtu'],
            ],
        ]);
    }

    public function update(ScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $this->authorize('update', $schedule);

        $schedule->update($request->validated());

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $this->authorize('delete', $schedule);

        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
