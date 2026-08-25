<?php

namespace App\Modules\Identity\Presentation\Http\Controllers;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Identity\Presentation\Http\Requests\PasswordUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class PasswordController
{
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        $request->validateNewPasswordDiffers();

        /** @var User $user */
        $user = $request->user();

        $user->forceFill([
            'password' => Hash::make((string) $request->input('password')),
        ])->save();

        return back()->with('status', 'password-updated');
    }
}
