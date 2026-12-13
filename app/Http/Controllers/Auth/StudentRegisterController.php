<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StoreStudentRegisterRequest;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class StudentRegisterController extends Controller
{
    public function create(): Response
    {
        $classes = ClassModel::orderBy('name')->get(['id', 'name']);

        return Inertia::render('Auth/StudentRegister', ['classes' => $classes]);
    }

    public function store(StoreStudentRegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => $validated['name'],
                'identifier' => $validated['nis'],
                'identifier_type' => 'nis',
                'password' => Hash::make($validated['password']),
                'role' => 'siswa',
            ]);

            // Attach an existing student record, or create one for a new student.
            $student = Student::where('nis', $validated['nis'])->first();
            if ($student) {
                $student->update(['user_id' => $user->id]);
            } else {
                Student::create([
                    'user_id' => $user->id,
                    'class_id' => $validated['class_id'],
                    'nis' => $validated['nis'],
                ]);
            }

            return $user;
        });

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
