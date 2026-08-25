<?php

namespace App\Modules\Identity\Presentation\Http\Controllers;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Identity\Presentation\Http\Requests\NewPasswordRequest;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\SessionGuard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class NewPasswordController
{
    public function create(string $token)
    {
        return inertia('Auth/ResetPassword', ['token' => $token, 'email' => request()->query('email')]);
    }

    public function store(NewPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request): void {
                $user->forceFill([
                    'password' => Hash::make((string) $request->input('password')),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status === Password::PASSWORD_RESET) {
            // Jika pengguna sedang login, paksa masuk ulang dengan sandi baru.
            $guard = Auth::guard('web');

            if ($guard instanceof SessionGuard) {
                $guard->logoutOtherDevices((string) $request->input('password'));
            }

            return redirect()->route('login')->with('status', __('Kata sandi berhasil diperbarui. Silakan masuk kembali.'));
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
