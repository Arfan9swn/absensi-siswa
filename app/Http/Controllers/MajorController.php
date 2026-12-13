<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\MajorRequest;
use App\Models\Major;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MajorController extends Controller
{
    use AuthorizesRequests;
    public function index(): Response
    {
        $this->authorize('viewAny', Major::class);

        $majors = Major::withCount('classes')->latest()->paginate(15);

        return Inertia::render('Majors/Index', [
            'majors' => $majors,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Major::class);

        return Inertia::render('Majors/Create');
    }

    public function store(MajorRequest $request): RedirectResponse
    {
        $this->authorize('create', Major::class);

        Major::create($request->validated());

        return redirect()->route('majors.index')->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function edit(Major $major): Response
    {
        $this->authorize('update', $major);

        return Inertia::render('Majors/Edit', [
            'major' => $major,
        ]);
    }

    public function update(MajorRequest $request, Major $major): RedirectResponse
    {
        $this->authorize('update', $major);

        $major->update($request->validated());

        return redirect()->route('majors.index')->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Major $major): RedirectResponse
    {
        $this->authorize('delete', $major);

        $major->delete();

        return redirect()->route('majors.index')->with('success', 'Jurusan berhasil dihapus.');
    }
}
