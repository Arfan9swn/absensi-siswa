<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AdminResetPasswordRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class AdminResetPasswordController extends Controller
{
    public function create(): \Inertia\Response
    {
        return Inertia::render('Auth/AdminResetPassword');
    }

    public function store(AdminResetPasswordRequest $request): RedirectResponse
    {
        $user = User::findOrFail($request->validated('user_id'));

        $temporaryPassword = $request->validated('temporary_password');

        $user->password = Hash::make($temporaryPassword);
        $user->must_change_password = true;
        $user->save();

        return redirect()->route('admin.reset.password.form')
            ->with('success', 'Password sementara berhasil dibuat.')
            ->with('must_change_password', true);
    }
}