<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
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
                $classes = ClassModel::where('homeroom_teacher_id', $user->teacher->id)->get(['id', 'name', 'major_id']);
            } elseif ($user->teacher->is_head_of_major && $user->teacher->major_id) {
                $classes = ClassModel::where('major_id', $user->teacher->major_id)->get(['id', 'name', 'major_id']);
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
                $classes = ClassModel::where('homeroom_teacher_id', $user->teacher->id)->get(['id', 'name', 'major_id']);
            } elseif ($user->teacher->is_head_of_major && $user->teacher->major_id) {
                $classes = ClassModel::where('major_id', $user->teacher->major_id)->get(['id', 'name', 'major_id']);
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
        $password = $validated['password'] ?? 'password';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($password),
            'role' => 'siswa',
        ]);

        Student::create([
            'user_id' => $user->id,
            'class_id' => $validated['class_id'],
            'nis' => $validated['nis'],
        ]);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan.');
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

        $student->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'] ? Hash::make($validated['password']) : $student->user->password,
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
