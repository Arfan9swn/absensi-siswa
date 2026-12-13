<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    use AuthorizesRequests;
    public function index(): Response
    {
        $this->authorize('viewAny', Student::class);

        $user = request()->user();

        $query = Student::with(['user', 'class.major'])
            ->withCount('attendances');

        if ($user->isGuru() && $user->teacher) {
            if ($user->teacher->is_homeroom) {
                $query->whereHas('class', fn ($q) => $q->where('homeroom_teacher_id', $user->teacher->id));
            } elseif ($user->teacher->is_head_of_major && $user->teacher->major_id) {
                $query->whereHas('class', fn ($q) => $q->where('major_id', $user->teacher->major_id));
            }
        }

        $students = $query->latest()->paginate(15);

        $classes = collect();
        if ($user->isAdmin()) {
            $classes = ClassModel::with('major')->orderBy('name')->get(['id', 'name', 'major_id']);
        } elseif ($user->isGuru() && $user->teacher) {
            if ($user->teacher->is_homeroom) {
                $classes = ClassModel::with('major')->where('homeroom_teacher_id', $user->teacher->id)->get(['id', 'name', 'major_id']);
            } elseif ($user->teacher->is_head_of_major && $user->teacher->major_id) {
                $classes = ClassModel::with('major')->where('major_id', $user->teacher->major_id)->get(['id', 'name', 'major_id']);
            }
        }

        return Inertia::render('Students/Index', [
            'students' => $students,
            'classes' => $classes,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Student::class);

        $user = request()->user();
        $classes = collect();

        if ($user->isAdmin()) {
            $classes = ClassModel::with('major')->orderBy('name')->get(['id', 'name', 'major_id']);
        } elseif ($user->isGuru() && $user->teacher) {
            if ($user->teacher->is_homeroom) {
                $classes = ClassModel::with('major')->where('homeroom_teacher_id', $user->teacher->id)->get(['id', 'name', 'major_id']);
            } elseif ($user->teacher->is_head_of_major && $user->teacher->major_id) {
                $classes = ClassModel::with('major')->where('major_id', $user->teacher->major_id)->get(['id', 'name', 'major_id']);
            }
        }

        return Inertia::render('Students/Create', [
            'classes' => $classes,
        ]);
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        $this->authorize('create', Student::class);

        $validated = $request->validated();
        $authUser = request()->user();

        // Guru scope: homeroom → own class; head of major → own major; otherwise forbidden
        if ($authUser->isGuru()) {
            $teacher = Teacher::where('user_id', $authUser->id)->first();
            if ($teacher) {
                $allowed = false;
                if ($teacher->is_homeroom) {
                    $allowed = ClassModel::where('id', $validated['class_id'])
                        ->where('homeroom_teacher_id', $teacher->id)->exists();
                } elseif ($teacher->is_head_of_major && $teacher->major_id) {
                    $allowed = ClassModel::where('id', $validated['class_id'])
                        ->where('major_id', $teacher->major_id)->exists();
                }
                if (! $allowed) {
                    abort(403, 'Anda tidak dapat menambahkan siswa ke kelas ini.');
                }
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'identifier' => $validated['nis'],
            'identifier_type' => 'nis',
            'password' => bcrypt('password'), // temporary password; must be changed on first login
            'role' => 'siswa',
            'must_change_password' => true,
        ]);

        Student::create([
            'user_id' => $user->id,
            'class_id' => $validated['class_id'],
            'nis' => $validated['nis'],
        ]);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show(Student $student): Response
    {
        $this->authorize('view', $student);

        $authUser = request()->user();

        // Guru scope on view
        if ($authUser->isGuru()) {
            $teacher = Teacher::where('user_id', $authUser->id)->first();
            if ($teacher) {
                $allowed = false;
                if ($teacher->is_homeroom) {
                    $allowed = $student->class_id === $teacher->homeroomClasses->first()?->id;
                } elseif ($teacher->is_head_of_major && $teacher->major_id) {
                    $allowed = $student->class->major_id === $teacher->major_id;
                }
                if (! $allowed) {
                    abort(403, 'Anda tidak dapat melihat siswa ini.');
                }
            }
        }

        return Inertia::render('Students/Show', [
            'student' => $student->load('user', 'class.major'),
        ]);
    }

    public function edit(Student $student): Response
    {
        $this->authorize('update', $student);

        $user = request()->user();
        $classes = collect();

        if ($user->isAdmin()) {
            $classes = ClassModel::with('major')->orderBy('name')->get(['id', 'name', 'major_id']);
        } elseif ($user->isGuru() && $user->teacher) {
            if ($user->teacher->is_homeroom) {
                $classes = ClassModel::where('homeroom_teacher_id', $user->teacher->id)->get(['id', 'name', 'major_id']);
            } elseif ($user->teacher->is_head_of_major && $user->teacher->major_id) {
                $classes = ClassModel::where('major_id', $user->teacher->major_id)->get(['id', 'name', 'major_id']);
            }
        }

        return Inertia::render('Students/Edit', [
            'student' => $student->load('user', 'class.major'),
            'classes' => $classes,
        ]);
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        $this->authorize('update', $student);

        $validated = $request->validated();
        $authUser = request()->user();

        // Guru scope on update
        if ($authUser->isGuru()) {
            $teacher = Teacher::where('user_id', $authUser->id)->first();
            if ($teacher) {
                $allowed = false;
                if ($teacher->is_homeroom) {
                    $allowed = $student->class_id === $teacher->homeroomClasses->first()?->id;
                } elseif ($teacher->is_head_of_major && $teacher->major_id) {
                    $allowed = $student->class->major_id === $teacher->major_id;
                }
                if (! $allowed) {
                    abort(403, 'Anda tidak dapat mengedit siswa ini.');
                }
            }
        }

        $student->user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'identifier' => $validated['nis'],
        ]);

        $student->update([
            'class_id' => $validated['class_id'],
            'nis' => $validated['nis'],
        ]);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->authorize('delete', $student);

        $student->user->delete();

        return redirect()->route('students.index')->with('success', 'Siswa berhasil dihapus.');
    }
}
