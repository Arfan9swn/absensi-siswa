<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StoreLoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function store(StoreLoginRequest $request): RedirectResponse
    {
        $user = User::where('phone', $request->validated('phone'))->first();

        if ($user) {
            if ($user->name !== $request->validated('name')) {
                $user->update(['name' => $request->validated('name')]);
            }
        } else {
            $user = User::create([
                'name' => $request->validated('name'),
                'phone' => $request->validated('phone'),
                'role' => 'siswa',
            ]);
        }

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
