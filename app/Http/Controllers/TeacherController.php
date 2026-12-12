<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TeacherRequest;
use App\Models\Major;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class TeacherController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', Teacher::class);

        $teachers = Teacher::with(['user', 'major'])
            ->withCount('schedules')
            ->latest()
            ->paginate(15);

        $majors = Major::orderBy('code')->get(['id', 'code', 'name']);

        return Inertia::render('Teachers/Index', [
            'teachers' => $teachers,
            'majors' => $majors,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Teacher::class);

        $majors = Major::orderBy('code')->get(['id', 'code', 'name']);

        return Inertia::render('Teachers/Create', [
            'majors' => $majors,
        ]);
    }

    public function store(TeacherRequest $request): RedirectResponse
    {
        $this->authorize('create', Teacher::class);

        $validated = $request->validated();
        $password = $validated['password'] ?? 'password';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($password),
            'role' => 'guru',
        ]);

        Teacher::create([
            'user_id' => $user->id,
            'major_id' => $validated['major_id'] ?? null,
            'is_homeroom' => $validated['is_homeroom'] ?? false,
            'is_head_of_major' => $validated['is_head_of_major'] ?? false,
        ]);

        return redirect()->route('teachers.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(Teacher $teacher): Response
    {
        $this->authorize('update', $teacher);

        $majors = Major::orderBy('code')->get(['id', 'code', 'name']);

        return Inertia::render('Teachers/Edit', [
            'teacher' => $teacher->load('user', 'major'),
            'majors' => $majors,
        ]);
    }

    public function update(TeacherRequest $request, Teacher $teacher): RedirectResponse
    {
        $this->authorize('update', $teacher);

        $validated = $request->validated();

        $teacher->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'] ? Hash::make($validated['password']) : $teacher->user->password,
        ]);

        $teacher->update([
            'major_id' => $validated['major_id'] ?? null,
            'is_homeroom' => $validated['is_homeroom'] ?? false,
            'is_head_of_major' => $validated['is_head_of_major'] ?? false,
        ]);

        return redirect()->route('teachers.index')->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $this->authorize('delete', $teacher);

        $teacher->user->delete();

        return redirect()->route('teachers.index')->with('success', 'Guru berhasil dihapus.');
    }
}
