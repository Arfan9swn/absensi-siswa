<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StoreLoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\RateLimiting\Limit;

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
        $identifier = $request->filled('identifier') ? $request->input('identifier') : null;
        $password = $request->validated('password');

        // Try to find user by identifier first
        $user = null;
        if ($identifier) {
            $user = User::where('identifier', $identifier)->first();
        }

        // If not found by identifier, try rate-limited login with phone+name fallback
        if (! $user) {
            $user = User::where('phone', $request->validated('phone'))->first();

            if ($user && $user->name !== $request->validated('name')) {
                $user->update(['name' => $request->validated('name')]);
            }
        }

        // Authenticate
        if (! $user || ! Auth::attempt([
            'identifier' => $user?->identifier ?? $request->validated('phone'),
            'password' => $password,
        ], $request->filled('remember'))) {
            RateLimiter::attempt(
                $request->getClientIp(),
                Limits::perMinute(5)->by($request->getClientIp()),
                function () {
                    return false;
                }
            );

            return back()
                ->withInput()
                ->withErrors([
                    'identifier' => 'NIS/NIP atau password salah.',
                ]);
        }

        // Check if user is active (not blocked/inactive)
        if ($user->isBlocked ?? false) {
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
