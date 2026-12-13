<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StoreLoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create(): \Inertia\Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => false,
        ]);
    }

    public function store(StoreLoginRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $identifier = $validated['identifier'];
        $password = $validated['password'];

        $user = User::where('identifier', $identifier)->first();

        if (! $user || ! Auth::attempt([
            'identifier' => $identifier,
            'password' => $password,
        ], $request->filled('remember'))) {

            return back()
                ->withInput()
                ->withErrors([
                    'identifier' => 'NIS/NIP atau password salah.',
                ]);
        }

        $user = Auth::user();

        // Check if user is active (not blocked/inactive)
        if ($user->isBlocked()) {
            return back()
                ->withInput()
                ->withErrors([
                    'identifier' => 'Akun Anda tidak aktif. Hubungi administrator.',
                ]);
        }

        // Check if password change is required
        if ($user->must_change_password) {
            return redirect()->route('password.change.required')
                ->with('must_change_password', true);
        }

        // Regenerate session
        $request->session()->regenerate();

        // Determine dashboard based on role
        $dashboardRoute = match ($user->role) {
            'admin' => 'admin.dashboard',
            'guru' => 'guru.dashboard',
            'siswa' => 'siswa.dashboard',
            default => 'dashboard',
        };

        return redirect()->route($dashboardRoute);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
