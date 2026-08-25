<?php

namespace App\Modules\Identity\Presentation\Http\Controllers;

use App\Modules\Identity\Presentation\Http\Requests\PasswordResetLinkRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;

class PasswordResetLinkController
{
    public function store(PasswordResetLinkRequest $request): RedirectResponse
    {
        // Selalu kembalikan status sama agar tidak membocorkan keberadaan akun.
        $status = Password::sendResetLink($request->validated());

        if ($status === Password::RESET_LINK_SENT || $status === Password::INVALID_USER) {
            return back()->with('status', 'reset-link-sent');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
