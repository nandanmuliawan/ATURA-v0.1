<?php

namespace App\Modules\Identity\Presentation\Http\Controllers;

use App\Modules\Identity\Application\Actions\StartAuthSession;
use App\Modules\Identity\Presentation\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthenticatedSessionController
{
    public function create()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return inertia('Auth/Login');
    }

    public function store(LoginRequest $request, StartAuthSession $startAuthSession): RedirectResponse
    {
        $user = $request->authenticate();

        $request->session()->regenerate();

        $startAuthSession->execute($request, $user);

        RateLimiter::clear(
            mb_strtolower((string) $request->input('email')).'|'.$request->ip(),
        );

        return redirect()->intended(route('home'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
