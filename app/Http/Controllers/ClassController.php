<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ClassRequest;
use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Teacher;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ClassController extends Controller
{
    use AuthorizesRequests;
    public function index(): Response
    {
        $this->authorize('viewAny', ClassModel::class);

        $classes = ClassModel::with(['major', 'homeroomTeacher.user'])
            ->withCount('students')
            ->latest()
            ->paginate(15);

        $majors = Major::orderBy('code')->get(['id', 'code', 'name']);
        $teachers = Teacher::with('user')->get(['id', 'user_id', 'is_homeroom'])
            ->map(fn ($t) => ['id' => $t->id, 'name' => $t->user->name]);

        return Inertia::render('Classes/Index', [
            'classes' => $classes,
            'majors' => $majors,
            'teachers' => $teachers,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', ClassModel::class);

        $majors = Major::orderBy('code')->get(['id', 'code', 'name']);
        $teachers = Teacher::with('user')->get(['id', 'user_id', 'is_homeroom'])
            ->map(fn ($t) => ['id' => $t->id, 'name' => $t->user->name]);

        return Inertia::render('Classes/Create', [
            'majors' => $majors,
            'teachers' => $teachers,
        ]);
    }

    public function store(ClassRequest $request): RedirectResponse
    {
        $this->authorize('create', ClassModel::class);

        ClassModel::create($request->validated());

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(ClassModel $class): Response
    {
        $this->authorize('update', $class);

        $majors = Major::orderBy('code')->get(['id', 'code', 'name']);
        $teachers = Teacher::with('user')->get(['id', 'user_id', 'is_homeroom'])
            ->map(fn ($t) => ['id' => $t->id, 'name' => $t->user->name]);

        return Inertia::render('Classes/Edit', [
            'class' => $class->load('major', 'homeroomTeacher'),
            'majors' => $majors,
            'teachers' => $teachers,
        ]);
    }

    public function update(ClassRequest $request, ClassModel $class): RedirectResponse
    {
        $this->authorize('update', $class);

        $class->update($request->validated());

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(ClassModel $class): RedirectResponse
    {
        $this->authorize('delete', $class);

        $class->delete();

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
